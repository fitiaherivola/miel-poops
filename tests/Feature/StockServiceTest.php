<?php

namespace Tests\Feature;

use App\Enums\CategorieProduit;
use App\Enums\OrigineMouvement;
use App\Enums\TypeMouvement;
use App\Enums\UniteProduit;
use App\Events\StockCritical;
use App\Exceptions\ProduitArchiveException;
use App\Exceptions\StockInsuffisantException;
use App\Models\Activite;
use App\Models\Campagne;
use App\Models\Exploitation;
use App\Models\MouvementStock;
use App\Models\OperationFinanciere;
use App\Models\Produit;
use App\Models\Rucher;
use App\Models\User;
use App\Services\FinanceService;
use App\Services\StockService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use InvalidArgumentException;
use LogicException;
use RuntimeException;
use Tests\TestCase;

class StockServiceTest extends TestCase
{
    use RefreshDatabase;

    private Exploitation $exploitation;

    private User $responsable;

    private StockService $stock;

    private Produit $sirop;

    protected function setUp(): void
    {
        parent::setUp();

        $this->exploitation = Exploitation::factory()->create();
        $this->responsable = User::factory()->responsable($this->exploitation)->create();
        $this->actingAs($this->responsable);

        $this->stock = app(StockService::class);
        $this->sirop = $this->stock->creerProduit([
            'code' => 'SIROP',
            'nom' => 'Sirop de sucre',
            'categorie' => CategorieProduit::Nourrissement,
            'unite' => UniteProduit::Kg,
            'seuil_minimum' => '2',
            'prix_reference' => '4500',
        ], '10', $this->responsable);
    }

    private function activite(array $attributs = []): Activite
    {
        $rucher = Rucher::factory()->create(['exploitation_id' => $this->exploitation->id]);
        $campagne = Campagne::factory()->create(['rucher_id' => $rucher->id, 'exploitation_id' => $this->exploitation->id]);

        return Activite::factory()->create($attributs + [
            'exploitation_id' => $this->exploitation->id,
            'user_id' => $this->responsable->id,
            'campagne_id' => $campagne->id,
            'rucher_id' => $rucher->id,
        ]);
    }

    private function quantite(): string
    {
        return Produit::findOrFail($this->sirop->id)->quantite_disponible;
    }

    public function test_la_creation_d_un_produit_cree_son_mouvement_de_stock_initial(): void
    {
        $this->assertSame('10.000', $this->quantite());

        $mouvement = MouvementStock::where('produit_id', $this->sirop->id)->sole();
        $this->assertSame(TypeMouvement::StockInitial, $mouvement->type);
        $this->assertSame('0.000', $mouvement->quantite_avant);
        $this->assertSame('10.000', $mouvement->quantite_apres);
        $this->assertSame($this->exploitation->id, $mouvement->exploitation_id);
    }

    public function test_une_entree_augmente_le_stock_et_enregistre_avant_et_apres(): void
    {
        $mouvement = $this->stock->entrer($this->sirop, '2.5', OrigineMouvement::Achat, $this->responsable);

        $this->assertSame('12.500', $this->quantite());
        $this->assertSame('10.000', $mouvement->quantite_avant);
        $this->assertSame('12.500', $mouvement->quantite_apres);
        $this->assertSame(OrigineMouvement::Achat, $mouvement->origine);
        $this->assertSame('12.500', $this->sirop->quantite_disponible, 'L\'objet passé est resynchronisé.');
    }

    public function test_une_sortie_superieure_au_stock_est_refusee_sans_aucun_mouvement(): void
    {
        $avant = MouvementStock::count();

        try {
            $this->stock->sortir($this->sirop, '10.001', OrigineMouvement::Vente, $this->responsable);
            $this->fail('La sortie aurait dû être refusée.');
        } catch (StockInsuffisantException $e) {
            $this->assertStringContainsString('Stock insuffisant', $e->getMessage());
        }

        $this->assertSame('10.000', $this->quantite());
        $this->assertSame($avant, MouvementStock::count());
    }

    public function test_une_sortie_valide_diminue_le_stock(): void
    {
        $this->stock->sortir($this->sirop, '4', OrigineMouvement::Don, $this->responsable);

        $this->assertSame('6.000', $this->quantite());
    }

    public function test_les_origines_incompatibles_sont_refusees(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->stock->entrer($this->sirop, '1', OrigineMouvement::Vente);
    }

    public function test_la_consommation_est_rattachee_a_l_activite_et_a_la_campagne(): void
    {
        $activite = $this->activite();

        $mouvement = $this->stock->consommer($this->sirop, '3', $activite, $this->responsable);

        $this->assertSame('7.000', $this->quantite());
        $this->assertSame(TypeMouvement::Consommation, $mouvement->type);
        $this->assertSame(OrigineMouvement::Activite, $mouvement->origine);
        $this->assertSame($activite->id, $mouvement->activite_id);
        $this->assertSame($activite->campagne_id, $mouvement->campagne_id);
        $this->assertSame($this->responsable->id, $mouvement->user_id);
    }

    public function test_une_consommation_avec_cout_cree_la_depense_associee(): void
    {
        $activite = $this->activite();

        $this->stock->consommer($this->sirop, '3', $activite, $this->responsable, '13500');

        $depense = OperationFinanciere::where('activite_id', $activite->id)->sole();
        $this->assertSame('13500.00', $depense->montant);
        $this->assertSame($activite->campagne_id, $depense->campagne_id);
    }

    public function test_une_consommation_superieure_au_stock_est_refusee(): void
    {
        $activite = $this->activite();

        $this->expectException(StockInsuffisantException::class);

        try {
            $this->stock->consommer($this->sirop, '11', $activite, $this->responsable);
        } finally {
            $this->assertSame('10.000', $this->quantite());
            $this->assertSame(0, MouvementStock::where('type', 'consommation')->count());
        }
    }

    public function test_la_quantite_est_relue_sous_verrou_et_non_prise_sur_un_objet_perime(): void
    {
        $activite = $this->activite();

        // Un autre utilisateur a déjà consommé presque tout le stock : notre objet croit encore qu'il reste 10.
        $perime = Produit::findOrFail($this->sirop->id);
        DB::table('produits')->where('id', $this->sirop->id)->update(['quantite_disponible' => '1.000']);

        $this->assertSame('10.000', $perime->quantite_disponible);

        $this->expectException(StockInsuffisantException::class);
        $this->stock->consommer($perime, '3', $activite, $this->responsable);
    }

    public function test_une_erreur_en_cours_d_operation_annule_tout_la_transaction(): void
    {
        $activite = $this->activite();

        $this->mock(FinanceService::class, function ($mock) {
            $mock->shouldReceive('enregistrerDepense')->andThrow(new RuntimeException('panne simulée'));
        });
        $service = app(StockService::class);

        try {
            $service->consommer($this->sirop, '3', $activite, $this->responsable, '13500');
            $this->fail('L\'erreur simulée aurait dû remonter.');
        } catch (RuntimeException $e) {
            $this->assertSame('panne simulée', $e->getMessage());
        }

        // Rollback complet : ni baisse de stock, ni mouvement, ni dépense.
        $this->assertSame('10.000', $this->quantite());
        $this->assertSame(0, MouvementStock::where('type', 'consommation')->count());
        $this->assertSame(0, OperationFinanciere::count());
    }

    public function test_l_evenement_stock_critical_n_est_emis_qu_au_franchissement_du_seuil(): void
    {
        Event::fake([StockCritical::class]);
        $activite = $this->activite();

        $this->stock->consommer($this->sirop, '7', $activite, $this->responsable); // 3 : au-dessus du seuil (2)
        Event::assertNotDispatched(StockCritical::class);

        $this->stock->consommer($this->sirop, '2', $activite, $this->responsable); // 1 : seuil franchi
        Event::assertDispatchedTimes(StockCritical::class, 1);

        $this->stock->consommer($this->sirop, '1', $activite, $this->responsable); // 0 : déjà sous le seuil
        Event::assertDispatchedTimes(StockCritical::class, 1);
    }

    public function test_l_evenement_n_est_pas_emis_si_l_operation_est_annulee(): void
    {
        Event::fake([StockCritical::class]);
        $activite = $this->activite();

        $this->mock(FinanceService::class, function ($mock) {
            $mock->shouldReceive('enregistrerDepense')->andThrow(new RuntimeException('panne simulée'));
        });

        try {
            app(StockService::class)->consommer($this->sirop, '9', $activite, $this->responsable, '1000');
        } catch (RuntimeException) {
        }

        Event::assertNotDispatched(StockCritical::class);
    }

    public function test_les_quantites_invalides_sont_refusees(): void
    {
        foreach (['0', '-1', 'abc', '1.2345'] as $invalide) {
            try {
                $this->stock->entrer($this->sirop, $invalide, OrigineMouvement::Achat);
                $this->fail("La quantité « {$invalide} » aurait dû être refusée.");
            } catch (InvalidArgumentException) {
                $this->assertSame('10.000', $this->quantite());
            }
        }
    }

    public function test_un_ajustement_exige_un_motif_et_corrige_le_stock(): void
    {
        $mouvement = $this->stock->ajuster($this->sirop, '8.5', 'Inventaire du 3 décembre', $this->responsable);

        $this->assertSame('8.500', $this->quantite());
        $this->assertSame(TypeMouvement::Ajustement, $mouvement->type);
        $this->assertSame('1.500', $mouvement->quantite);
        $this->assertSame('Inventaire du 3 décembre', $mouvement->motif);

        $this->expectException(InvalidArgumentException::class);
        $this->stock->ajuster($this->sirop, '9', '   ', $this->responsable);
    }

    public function test_un_ajustement_est_reserve_au_responsable(): void
    {
        $agent = User::factory()->agent($this->exploitation)->create();

        $this->expectException(AuthorizationException::class);
        $this->stock->ajuster($this->sirop, '5', 'Correction', $agent);
    }

    public function test_les_mouvements_sont_immuables(): void
    {
        $mouvement = MouvementStock::firstOrFail();

        try {
            $mouvement->update(['motif' => 'falsifié']);
            $this->fail('La modification aurait dû être refusée.');
        } catch (LogicException) {
        }

        $this->expectException(LogicException::class);
        $mouvement->delete();
    }

    public function test_un_produit_archive_n_accepte_aucun_mouvement(): void
    {
        $this->sirop->forceFill(['actif' => false])->save();

        $this->expectException(ProduitArchiveException::class);
        $this->stock->entrer($this->sirop, '1', OrigineMouvement::Achat);
    }

    public function test_le_produit_d_une_autre_exploitation_est_introuvable(): void
    {
        $autre = Produit::factory()->create();

        $this->expectException(ModelNotFoundException::class);
        $this->stock->entrer($autre, '1', OrigineMouvement::Achat);
    }

    public function test_la_base_refuse_un_stock_negatif_via_la_contrainte_check(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            $this->markTestSkipped('SQLite ne gère pas la contrainte CHECK ajoutée par la migration (MySQL/MariaDB/PostgreSQL uniquement).');
        }

        $this->expectException(QueryException::class);
        DB::table('produits')->where('id', $this->sirop->id)->update(['quantite_disponible' => '-1.000']);
    }
}
