<?php

namespace Tests\Feature;

use App\Enums\StatutCampagne;
use App\Models\Campagne;
use App\Models\Exploitation;
use App\Models\Rucher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CampagneHttpTest extends TestCase
{
    use RefreshDatabase;

    private Exploitation $a;

    private User $responsable;

    private Rucher $rucher;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->a = Exploitation::factory()->create();
        $this->responsable = User::factory()->responsable($this->a)->create();
        $this->rucher = Rucher::factory()->create(['exploitation_id' => $this->a->id]);
    }

    private function donnees(array $surcharge = []): array
    {
        return $surcharge + [
            'rucher_id' => $this->rucher->id,
            'code' => 'CAMP-1',
            'nom' => 'Miel de litchi',
            'type_production' => 'miel',
            'statut' => 'prevue',
            'date_debut' => '2026-10-01',
            'date_fin_prevue' => '2026-12-31',
        ];
    }

    public function test_le_responsable_cree_consulte_et_fait_evoluer_une_campagne(): void
    {
        $this->actingAs($this->responsable)->get('/campagnes/create')->assertOk();
        $this->post('/campagnes', $this->donnees())->assertSessionHasNoErrors()->assertRedirect();

        $campagne = Campagne::firstOrFail();
        $this->get('/campagnes')->assertOk()->assertSee('Miel de litchi');
        $this->get("/campagnes/{$campagne->id}")->assertOk()->assertSee('Marge simplifiée');
        $this->get("/campagnes/{$campagne->id}/edit")->assertOk();

        $this->patch("/campagnes/{$campagne->id}/demarrer")->assertSessionHas('status');
        $this->assertSame(StatutCampagne::EnCours, $campagne->fresh()->statut);

        $this->patch("/campagnes/{$campagne->id}/terminer")->assertSessionHas('status');
        $this->assertSame(StatutCampagne::Terminee, $campagne->fresh()->statut);

        $this->patch("/campagnes/{$campagne->id}/annuler")->assertSessionHas('erreur');
        $this->assertSame(StatutCampagne::Terminee, $campagne->fresh()->statut);
    }

    public function test_une_seconde_campagne_en_cours_pour_la_meme_production_affiche_une_erreur(): void
    {
        $this->actingAs($this->responsable)->post('/campagnes', $this->donnees(['statut' => 'en_cours']));

        $this->post('/campagnes', $this->donnees(['code' => 'CAMP-2', 'statut' => 'en_cours']))
            ->assertSessionHas('erreur');

        $this->assertDatabaseCount('campagnes', 1);
    }

    public function test_les_donnees_invalides_sont_refusees(): void
    {
        $autre = Rucher::factory()->create();

        $this->actingAs($this->responsable)
            ->post('/campagnes', $this->donnees(['rucher_id' => $autre->id, 'date_fin_prevue' => '2026-09-01', 'statut' => 'terminee']))
            ->assertSessionHasErrors(['rucher_id', 'date_fin_prevue', 'statut']);
    }

    public function test_un_agent_consulte_sans_bilan_et_ne_peut_rien_modifier(): void
    {
        $campagne = Campagne::factory()->create(['rucher_id' => $this->rucher->id]);
        $this->actingAs(User::factory()->agent($this->a)->create());

        $this->get("/campagnes/{$campagne->id}")->assertOk()->assertDontSee('Marge simplifiée');
        $this->post('/campagnes', $this->donnees())->assertForbidden();
        $this->patch("/campagnes/{$campagne->id}/terminer")->assertForbidden();
    }

    public function test_la_campagne_d_une_autre_exploitation_est_introuvable(): void
    {
        $campagne = Campagne::factory()->create();

        $this->actingAs($this->responsable)->get("/campagnes/{$campagne->id}")->assertNotFound();
        $this->patch("/campagnes/{$campagne->id}/terminer")->assertNotFound();
    }
}
