<?php

namespace Tests\Feature;

use App\Enums\StatutCampagne;
use App\Enums\TypeProduction;
use App\Events\CampaignCompleted;
use App\Exceptions\RegleMetierException;
use App\Models\Campagne;
use App\Models\Exploitation;
use App\Models\Rucher;
use App\Models\User;
use App\Services\CampagneService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class CampagneServiceTest extends TestCase
{
    use RefreshDatabase;

    private Exploitation $exploitation;

    private Rucher $rucher;

    private CampagneService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->exploitation = Exploitation::factory()->create();
        $this->actingAs(User::factory()->responsable($this->exploitation)->create());
        $this->rucher = Rucher::factory()->create(['exploitation_id' => $this->exploitation->id]);
        $this->service = app(CampagneService::class);
    }

    private function donnees(array $surcharge = []): array
    {
        return $surcharge + [
            'code' => 'CAMP-'.fake()->unique()->numerify('####'),
            'nom' => 'Campagne miel litchi 2026',
            'type_production' => TypeProduction::Miel,
            'date_debut' => '2026-10-01',
            'date_fin_prevue' => '2026-12-31',
        ];
    }

    public function test_une_campagne_est_creee_prevue_dans_l_exploitation_du_rucher(): void
    {
        $campagne = $this->service->creer($this->rucher, $this->donnees());

        $this->assertSame(StatutCampagne::Prevue, $campagne->fresh()->statut);
        $this->assertSame($this->exploitation->id, $campagne->exploitation_id);
        $this->assertSame($this->rucher->id, $campagne->rucher_id);
    }

    public function test_la_date_de_fin_prevue_doit_etre_posterieure_au_debut(): void
    {
        foreach (['2026-10-01', '2026-09-01'] as $fin) {
            try {
                $this->service->creer($this->rucher, $this->donnees(['date_fin_prevue' => $fin]));
                $this->fail('La date de fin aurait dû être refusée.');
            } catch (RegleMetierException) {
                $this->assertSame(0, Campagne::count());
            }
        }
    }

    public function test_deux_campagnes_en_cours_pour_la_meme_production_sont_refusees(): void
    {
        $this->service->creer($this->rucher, $this->donnees(), StatutCampagne::EnCours);

        $this->expectException(RegleMetierException::class);
        $this->service->creer($this->rucher, $this->donnees(), StatutCampagne::EnCours);
    }

    public function test_une_autre_production_ou_un_autre_rucher_est_autorise(): void
    {
        $this->service->creer($this->rucher, $this->donnees(), StatutCampagne::EnCours);

        $cire = $this->service->creer($this->rucher, $this->donnees(['type_production' => TypeProduction::Cire]), StatutCampagne::EnCours);
        $autreRucher = Rucher::factory()->create(['exploitation_id' => $this->exploitation->id]);
        $miel = $this->service->creer($autreRucher, $this->donnees(), StatutCampagne::EnCours);

        $this->assertSame(StatutCampagne::EnCours, $cire->statut);
        $this->assertSame(StatutCampagne::EnCours, $miel->statut);
    }

    public function test_le_demarrage_respecte_aussi_l_unicite(): void
    {
        $this->service->creer($this->rucher, $this->donnees(), StatutCampagne::EnCours);
        $prevue = $this->service->creer($this->rucher, $this->donnees());

        $this->expectException(RegleMetierException::class);
        $this->service->demarrer($prevue);
    }

    public function test_demarrer_une_campagne_prevue_la_passe_en_cours(): void
    {
        $campagne = $this->service->creer($this->rucher, $this->donnees());

        $this->service->demarrer($campagne);

        $this->assertSame(StatutCampagne::EnCours, $campagne->fresh()->statut);
    }

    public function test_terminer_une_campagne_declenche_campaign_completed(): void
    {
        Event::fake([CampaignCompleted::class]);
        $campagne = $this->service->creer($this->rucher, $this->donnees(), StatutCampagne::EnCours);

        $terminee = $this->service->terminer($campagne, now()->setDate(2026, 11, 20));

        $this->assertSame(StatutCampagne::Terminee, $terminee->fresh()->statut);
        $this->assertSame('2026-11-20', $terminee->fresh()->date_fin_reelle->toDateString());
        Event::assertDispatchedTimes(CampaignCompleted::class, 1);
    }

    public function test_la_date_de_fin_reelle_ne_peut_pas_preceder_le_debut(): void
    {
        $campagne = $this->service->creer($this->rucher, $this->donnees(), StatutCampagne::EnCours);

        $this->expectException(RegleMetierException::class);
        $this->service->terminer($campagne, now()->setDate(2026, 9, 1));
    }

    public function test_les_transitions_invalides_sont_refusees(): void
    {
        Event::fake([CampaignCompleted::class]);
        $prevue = $this->service->creer($this->rucher, $this->donnees());

        // Une campagne « prévue » ne peut pas être terminée directement.
        try {
            $this->service->terminer($prevue);
            $this->fail('La clôture d\'une campagne prévue aurait dû être refusée.');
        } catch (RegleMetierException) {
        }

        // Une campagne terminée ne peut ni être annulée ni redémarrée.
        $enCours = $this->service->creer($this->rucher, $this->donnees(['type_production' => TypeProduction::Cire]), StatutCampagne::EnCours);
        $this->service->terminer($enCours);

        try {
            $this->service->annuler($enCours);
            $this->fail('L\'annulation d\'une campagne terminée aurait dû être refusée.');
        } catch (RegleMetierException) {
        }

        $this->expectException(RegleMetierException::class);
        $this->service->demarrer($enCours);
    }

    public function test_annuler_une_campagne_ne_declenche_pas_campaign_completed(): void
    {
        Event::fake([CampaignCompleted::class]);
        $campagne = $this->service->creer($this->rucher, $this->donnees(), StatutCampagne::EnCours);

        $this->service->annuler($campagne);

        $this->assertSame(StatutCampagne::Annulee, $campagne->fresh()->statut);
        Event::assertNotDispatched(CampaignCompleted::class);
    }
}
