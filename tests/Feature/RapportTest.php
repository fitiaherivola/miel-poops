<?php

namespace Tests\Feature;

use App\Enums\CategorieOperation;
use App\Enums\CategorieProduit;
use App\Enums\OrigineMouvement;
use App\Enums\UniteProduit;
use App\Models\Campagne;
use App\Models\Client;
use App\Models\Exploitation;
use App\Models\Produit;
use App\Models\Rucher;
use App\Models\User;
use App\Services\FinanceService;
use App\Services\RapportService;
use App\Services\RecolteService;
use App\Services\StockService;
use App\Services\VenteService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RapportTest extends TestCase
{
    use RefreshDatabase;

    private Exploitation $a;

    private User $responsable;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Carbon::setTestNow('2026-04-10 12:00:00'); // 100e jour de l'année

        $this->a = Exploitation::factory()->create();
        $this->responsable = User::factory()->responsable($this->a)->create();
        $this->actingAs($this->responsable);
    }

    private function recette(int $montant, string $date, CategorieOperation $categorie = CategorieOperation::VenteMiel, ?User $par = null): void
    {
        app(FinanceService::class)->enregistrerRecette($par ?? $this->responsable, $montant, $categorie, 'test', [], Carbon::parse($date));
    }

    public function test_chiffre_d_affaires_evolution_projection_et_marge(): void
    {
        $this->recette(600000, '2026-02-15');
        $this->recette(400000, '2026-04-01', CategorieOperation::VenteAutresProduits);
        $this->recette(250000, '2026-03-01', CategorieOperation::AutreRevenu); // hors CA
        app(FinanceService::class)->enregistrerDepense($this->responsable, 500000, CategorieOperation::Transport, 'test', [], Carbon::parse('2026-03-05'));
        $this->recette(800000, '2025-03-01');
        $this->recette(999999, '2025-09-01'); // après la même date : hors comparaison
        $this->recette(777000, '2026-02-01', par: User::factory()->responsable(Exploitation::factory()->create())->create());

        $bilan = app(RapportService::class)->annuel($this->a->id, 2026);

        $this->assertSame(1000000.0, $bilan['ca']);
        $this->assertSame(800000.0, $bilan['ca_precedent']);
        $this->assertSame(25.0, $bilan['evolution']);
        $this->assertSame(3650000.0, $bilan['projection']);
        $this->assertSame(750000.0, $bilan['resultat']);
        $this->assertSame(60.0, $bilan['taux_marge']);
        $this->assertSame(600000.0, $bilan['ca_mensuel'][1]);
        $this->assertSame(999999.0, $bilan['ca_mensuel_precedent'][8]);
    }

    public function test_campagne_rendement_classements_et_autonomie(): void
    {
        $rucher = Rucher::factory()->create(['exploitation_id' => $this->a->id]);
        $campagne = Campagne::factory()->create(['rucher_id' => $rucher->id, 'date_debut' => '2026-01-01', 'date_fin_prevue' => '2026-06-30']);
        $miel = Produit::factory()->create(['exploitation_id' => $this->a->id, 'categorie' => CategorieProduit::ProduitFini, 'unite' => UniteProduit::Kg, 'prix_reference' => 10000]);
        $miel->forceFill(['quantite_disponible' => 0])->save();

        app(RecolteService::class)->enregistrer($this->responsable, ['campagne_id' => $campagne->id, 'produit_id' => $miel->id, 'date_recolte' => '2026-03-01', 'quantite' => 100]);
        app(FinanceService::class)->enregistrerDepense($this->responsable, 200000, CategorieOperation::Transport, 'test', ['campagne_id' => $campagne->id], Carbon::parse('2026-03-02'));
        $client = Client::create(['nom' => '=Client test']);
        app(VenteService::class)->enregistrer($this->responsable, ['client_id' => $client->id, 'date_vente' => '2026-04-01', 'categorie' => 'vente_miel'],
            [['produit_id' => $miel->id, 'quantite' => 45, 'prix_unitaire' => 12000]]);

        $service = app(RapportService::class);
        $ligne = $service->campagnes($this->a->id, 2026)->first();
        $this->assertSame([100.0, 200000.0, 1000000.0, 800000.0, 2000.0], [$ligne['kilos'], $ligne['depenses'], $ligne['valeur'], $ligne['marge'], $ligne['cout_au_kilo']]);
        $this->assertSame(100.0, $service->rendements($this->a->id, 2026)->first()['kilos']);
        $this->assertSame(540000.0, $service->classements($this->a->id, 2026)['panier_moyen']);

        // 45 kg sortis en 90 jours = 0,5 kg/jour ; 55 kg restants = 110 jours.
        $this->assertSame(110, $service->autonomie($this->a->id)->first()['jours']);
    }

    public function test_page_export_et_droits(): void
    {
        $this->recette(123000, '2026-02-15');

        $this->get('/rapports')->assertOk()->assertSee('123 000 Ar');
        $this->get('/rapports?annee=1')->assertOk();
        $this->assertStringContainsString('02;123000;0', $this->get('/rapports/export?annee=2026')->assertOk()->streamedContent());

        $this->actingAs(User::factory()->agent($this->a)->create())->get('/rapports')->assertForbidden();
        $this->get('/rapports/export')->assertForbidden();
    }
}
