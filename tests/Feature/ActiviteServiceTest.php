<?php

namespace Tests\Feature;

use App\Enums\CategorieProduit;
use App\Enums\CategorieOperation;
use App\Enums\StatutCampagne;
use App\Enums\TypeActivite;
use App\Enums\UniteProduit;
use App\Exceptions\RegleMetierException;
use App\Exceptions\StockInsuffisantException;
use App\Models\Activite;
use App\Models\Campagne;
use App\Models\Colonie;
use App\Models\Exploitation;
use App\Models\MouvementStock;
use App\Models\OperationFinanciere;
use App\Models\Produit;
use App\Models\Ruche;
use App\Models\Rucher;
use App\Models\User;
use App\Services\ActiviteService;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActiviteServiceTest extends TestCase
{
    use RefreshDatabase;

    private Exploitation $exploitation;

    private User $agent;

    private Rucher $rucher;

    private Ruche $ruche;

    private Campagne $campagne;

    private ActiviteService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->exploitation = Exploitation::factory()->create();
        $this->agent = User::factory()->agent($this->exploitation)->create();
        $this->actingAs($this->agent);

        $this->rucher = Rucher::factory()->create(['exploitation_id' => $this->exploitation->id]);
        $this->ruche = Ruche::factory()->create(['rucher_id' => $this->rucher->id, 'exploitation_id' => $this->exploitation->id]);
        $this->campagne = Campagne::factory()->create([
            'rucher_id' => $this->rucher->id,
            'exploitation_id' => $this->exploitation->id,
            'date_debut' => now()->subMonth()->toDateString(),
        ]);

        $this->service = app(ActiviteService::class);
    }

    private function donnees(array $surcharge = []): array
    {
        return $surcharge + [
            'type' => TypeActivite::InspectionRuche,
            'date_activite' => now()->toDateString(),
            'description' => 'Visite de routine',
            'ruche_id' => $this->ruche->id,
        ];
    }

    private function produit(string $code, string $quantite): Produit
    {
        $responsable = User::factory()->responsable($this->exploitation)->create();

        return app(StockService::class)->creerProduit([
            'code' => $code,
            'nom' => "Produit {$code}",
            'categorie' => CategorieProduit::Nourrissement,
            'unite' => UniteProduit::Kg,
            'seuil_minimum' => '1',
        ], $quantite, $responsable);
    }

    public function test_une_inspection_est_enregistree_avec_ses_rattachements_deduits(): void
    {
        $activite = $this->service->enregistrer($this->agent, $this->donnees());

        $this->assertSame($this->agent->id, $activite->user_id);
        $this->assertSame($this->exploitation->id, $activite->exploitation_id);
        $this->assertSame($this->ruche->id, $activite->ruche_id);
        $this->assertSame($this->rucher->id, $activite->rucher_id, 'Le rucher est déduit de la ruche.');
    }

    public function test_une_activite_de_production_exige_une_campagne(): void
    {
        $this->expectException(RegleMetierException::class);
        $this->service->enregistrer($this->agent, $this->donnees(['type' => TypeActivite::Nourrissement]));
    }

    public function test_la_campagne_doit_etre_en_cours_pour_une_activite_de_production(): void
    {
        $this->campagne->forceFill(['statut' => StatutCampagne::Terminee])->save();

        $this->expectException(RegleMetierException::class);
        $this->service->enregistrer($this->agent, $this->donnees([
            'type' => TypeActivite::Nourrissement,
            'campagne_id' => $this->campagne->id,
        ]));
    }

    public function test_la_ruche_doit_appartenir_au_rucher_indique(): void
    {
        $autreRucher = Rucher::factory()->create(['exploitation_id' => $this->exploitation->id]);

        $this->expectException(RegleMetierException::class);
        $this->service->enregistrer($this->agent, $this->donnees(['rucher_id' => $autreRucher->id]));
    }

    public function test_la_campagne_doit_correspondre_au_rucher_de_la_ruche(): void
    {
        $autreRucher = Rucher::factory()->create(['exploitation_id' => $this->exploitation->id]);
        $autreCampagne = Campagne::factory()->create(['rucher_id' => $autreRucher->id, 'exploitation_id' => $this->exploitation->id]);

        $this->expectException(RegleMetierException::class);
        $this->service->enregistrer($this->agent, $this->donnees(['campagne_id' => $autreCampagne->id]));
    }

    public function test_la_colonie_doit_appartenir_a_la_ruche(): void
    {
        $autreRuche = Ruche::factory()->create(['rucher_id' => $this->rucher->id, 'exploitation_id' => $this->exploitation->id]);
        $colonie = Colonie::factory()->create(['ruche_id' => $autreRuche->id, 'exploitation_id' => $this->exploitation->id]);

        $this->expectException(RegleMetierException::class);
        $this->service->enregistrer($this->agent, $this->donnees(['colonie_id' => $colonie->id]));
    }

    public function test_la_date_ne_peut_pas_preceder_le_debut_de_la_campagne(): void
    {
        $this->expectException(RegleMetierException::class);
        $this->service->enregistrer($this->agent, $this->donnees([
            'campagne_id' => $this->campagne->id,
            'date_activite' => now()->subMonths(3)->toDateString(),
        ]));
    }

    public function test_un_cout_cree_automatiquement_la_depense_associee(): void
    {
        $activite = $this->service->enregistrer($this->agent, $this->donnees([
            'type' => TypeActivite::ReparationMateriel,
            'cout' => '25000',
            'campagne_id' => $this->campagne->id,
        ]));

        $depense = OperationFinanciere::where('activite_id', $activite->id)->sole();
        $this->assertSame('25000.00', $depense->montant);
        $this->assertSame(CategorieOperation::Entretien, $depense->categorie);
        $this->assertSame($this->campagne->id, $depense->campagne_id);
    }

    public function test_sans_cout_aucune_depense_n_est_creee(): void
    {
        $this->service->enregistrer($this->agent, $this->donnees());

        $this->assertSame(0, OperationFinanciere::count());
    }

    public function test_les_intrants_sont_consommes_et_rattaches_a_l_activite(): void
    {
        $sirop = $this->produit('SIROP', '10');

        $activite = $this->service->enregistrer($this->agent, $this->donnees([
            'type' => TypeActivite::Nourrissement,
            'campagne_id' => $this->campagne->id,
        ]), [['produit_id' => $sirop->id, 'quantite' => '3']]);

        $this->assertSame('7.000', $sirop->fresh()->quantite_disponible);

        $mouvement = MouvementStock::where('activite_id', $activite->id)->sole();
        $this->assertSame($this->campagne->id, $mouvement->campagne_id);
        $this->assertSame($this->agent->id, $mouvement->user_id);
    }

    public function test_un_stock_insuffisant_annule_toute_l_activite(): void
    {
        $sirop = $this->produit('SIROP', '10');
        $candi = $this->produit('CANDI', '1');

        try {
            $this->service->enregistrer($this->agent, $this->donnees([
                'type' => TypeActivite::Nourrissement,
                'campagne_id' => $this->campagne->id,
                'cout' => '5000',
            ]), [
                ['produit_id' => $sirop->id, 'quantite' => '3'],
                ['produit_id' => $candi->id, 'quantite' => '5'], // dépasse le stock : tout doit être annulé
            ]);
            $this->fail('Le stock insuffisant aurait dû annuler l\'activité.');
        } catch (StockInsuffisantException) {
        }

        $this->assertSame(0, Activite::count());
        $this->assertSame('10.000', $sirop->fresh()->quantite_disponible, 'La première consommation est annulée.');
        $this->assertSame('1.000', $candi->fresh()->quantite_disponible);
        $this->assertSame(0, OperationFinanciere::count());
        $this->assertSame(0, MouvementStock::where('type', 'consommation')->count());
    }

    public function test_une_campagne_d_une_autre_exploitation_est_introuvable(): void
    {
        $autre = Campagne::factory()->create();

        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);
        $this->service->enregistrer($this->agent, $this->donnees(['campagne_id' => $autre->id]));
    }
}
