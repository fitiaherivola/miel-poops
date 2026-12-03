<?php

namespace Tests\Feature;

use App\Enums\StatutColonie;
use App\Models\Colonie;
use App\Models\Exploitation;
use App\Models\Ruche;
use App\Models\Rucher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ColonieHttpTest extends TestCase
{
    use RefreshDatabase;

    private Exploitation $a;

    private Exploitation $b;

    private User $responsableA;

    private Ruche $rucheA;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->a = Exploitation::factory()->create(['capacite_ruches' => 50]);
        $this->b = Exploitation::factory()->create(['capacite_ruches' => 50]);
        $this->responsableA = User::factory()->responsable($this->a)->create();

        $rucher = Rucher::factory()->create(['exploitation_id' => $this->a->id, 'capacite_max' => 5]);
        $this->rucheA = Ruche::factory()->create([
            'rucher_id' => $rucher->id,
            'exploitation_id' => $this->a->id,
        ]);
    }

    private function donnees(array $surcharge = []): array
    {
        return $surcharge + [
            'identifiant' => 'COL-900',
            'date_installation' => now()->subDay()->format('Y-m-d'),
            'etat' => 'forte',
            'niveau_developpement' => 4,
            'reine_annee' => 2025,
            'reine_origine' => 'élevage local',
        ];
    }

    public function test_la_fiche_de_la_ruche_s_affiche_avec_le_formulaire_d_installation(): void
    {
        $this->actingAs($this->responsableA)
            ->get("/ruches/{$this->rucheA->id}")
            ->assertOk()
            ->assertSee('Installer la colonie');
    }

    public function test_un_responsable_installe_une_colonie(): void
    {
        $this->actingAs($this->responsableA)
            ->post("/ruches/{$this->rucheA->id}/colonies", $this->donnees())
            ->assertRedirect("/ruches/{$this->rucheA->id}");

        $this->assertDatabaseHas('colonies', [
            'identifiant' => 'COL-900',
            'ruche_id' => $this->rucheA->id,
            'exploitation_id' => $this->a->id,
            'statut' => 'active',
        ]);
    }

    public function test_une_deuxieme_colonie_active_est_refusee(): void
    {
        Colonie::factory()->create(['ruche_id' => $this->rucheA->id, 'exploitation_id' => $this->a->id]);

        $this->actingAs($this->responsableA)
            ->post("/ruches/{$this->rucheA->id}/colonies", $this->donnees())
            ->assertSessionHas('erreur');

        $this->assertSame(1, Colonie::where('ruche_id', $this->rucheA->id)->count());
    }

    public function test_les_donnees_invalides_sont_refusees(): void
    {
        $this->actingAs($this->responsableA)
            ->post("/ruches/{$this->rucheA->id}/colonies", $this->donnees([
                'identifiant' => '',
                'date_installation' => now()->addDays(3)->format('Y-m-d'),
                'niveau_developpement' => 9,
            ]))
            ->assertSessionHasErrors(['identifiant', 'date_installation', 'niveau_developpement']);
    }

    public function test_un_agent_ne_peut_ni_installer_ni_cloturer(): void
    {
        $agent = User::factory()->agent($this->a)->create();
        $colonie = Colonie::factory()->create(['ruche_id' => $this->rucheA->id, 'exploitation_id' => $this->a->id]);

        $this->actingAs($agent)
            ->post("/ruches/{$this->rucheA->id}/colonies", $this->donnees())
            ->assertForbidden();

        $this->patch("/colonies/{$colonie->id}/terminer", ['statut' => 'morte'])->assertForbidden();
        $this->assertSame(StatutColonie::Active, $colonie->fresh()->statut);
    }

    public function test_cloturer_une_colonie_permet_d_en_installer_une_nouvelle(): void
    {
        $colonie = Colonie::factory()->create(['ruche_id' => $this->rucheA->id, 'exploitation_id' => $this->a->id]);

        $this->actingAs($this->responsableA)
            ->patch("/colonies/{$colonie->id}/terminer", ['statut' => 'morte'])
            ->assertRedirect("/ruches/{$this->rucheA->id}");

        $this->assertSame(StatutColonie::Morte, $colonie->fresh()->statut);

        $this->post("/ruches/{$this->rucheA->id}/colonies", $this->donnees(['identifiant' => 'COL-901']))
            ->assertSessionHasNoErrors();

        $this->assertSame(2, Colonie::where('ruche_id', $this->rucheA->id)->count());
    }

    public function test_le_statut_de_fin_doit_etre_valide(): void
    {
        $colonie = Colonie::factory()->create(['ruche_id' => $this->rucheA->id, 'exploitation_id' => $this->a->id]);

        $this->actingAs($this->responsableA)
            ->patch("/colonies/{$colonie->id}/terminer", ['statut' => 'active'])
            ->assertSessionHasErrors('statut');
    }

    public function test_les_ressources_d_une_autre_exploitation_renvoient_404(): void
    {
        $rucherB = Rucher::factory()->create(['exploitation_id' => $this->b->id]);
        $rucheB = Ruche::factory()->create(['rucher_id' => $rucherB->id, 'exploitation_id' => $this->b->id]);
        $colonieB = Colonie::factory()->create(['ruche_id' => $rucheB->id, 'exploitation_id' => $this->b->id]);

        $this->actingAs($this->responsableA)
            ->post("/ruches/{$rucheB->id}/colonies", $this->donnees())
            ->assertNotFound();

        $this->patch("/colonies/{$colonieB->id}/terminer", ['statut' => 'morte'])->assertNotFound();
        $this->assertSame(StatutColonie::Active, $colonieB->fresh()->statut);
    }
}
