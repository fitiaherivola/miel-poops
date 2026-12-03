<?php

namespace Tests\Feature;

use App\Enums\StatutRuche;
use App\Models\Colonie;
use App\Models\Exploitation;
use App\Models\Ruche;
use App\Models\Rucher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RucheCrudTest extends TestCase
{
    use RefreshDatabase;

    private Exploitation $a;

    private Exploitation $b;

    private User $responsableA;

    private Rucher $rucherA;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->a = Exploitation::factory()->create(['capacite_ruches' => 50]);
        $this->b = Exploitation::factory()->create(['capacite_ruches' => 50]);
        $this->responsableA = User::factory()->responsable($this->a)->create();
        $this->rucherA = Rucher::factory()->create([
            'exploitation_id' => $this->a->id,
            'capacite_max' => 5,
        ]);
    }

    private function ruche(Rucher $rucher, array $attributs = []): Ruche
    {
        return Ruche::factory()->create($attributs + [
            'rucher_id' => $rucher->id,
            'exploitation_id' => $rucher->exploitation_id,
        ]);
    }

    private function donnees(array $surcharge = []): array
    {
        return $surcharge + [
            'rucher_id' => $this->rucherA->id,
            'code' => 'RU-500',
            'nom' => 'Ruche test',
            'type' => 'langstroth',
            'statut' => 'active',
            'date_installation' => '2025-02-01',
        ];
    }

    public function test_la_liste_est_isolee_et_filtrable(): void
    {
        $this->ruche($this->rucherA, ['code' => 'A-ACTIVE', 'statut' => StatutRuche::Active]);
        $this->ruche($this->rucherA, ['code' => 'A-HS', 'statut' => StatutRuche::HorsService]);
        $rucherB = Rucher::factory()->create(['exploitation_id' => $this->b->id]);
        $this->ruche($rucherB, ['code' => 'B-INTRUS']);

        $this->actingAs($this->responsableA)
            ->get('/ruches')
            ->assertOk()
            ->assertSee('A-ACTIVE')
            ->assertSee('A-HS')
            ->assertDontSee('B-INTRUS');

        $this->get('/ruches?statut=hors_service')
            ->assertSee('A-HS')
            ->assertDontSee('A-ACTIVE');
    }

    public function test_un_responsable_cree_une_ruche(): void
    {
        $this->actingAs($this->responsableA)
            ->post('/ruches', $this->donnees())
            ->assertRedirect();

        $this->assertDatabaseHas('ruches', [
            'code' => 'RU-500',
            'rucher_id' => $this->rucherA->id,
            'exploitation_id' => $this->a->id,
        ]);
    }

    public function test_on_ne_peut_pas_rattacher_une_ruche_au_rucher_d_une_autre_exploitation(): void
    {
        $rucherB = Rucher::factory()->create(['exploitation_id' => $this->b->id]);

        $this->actingAs($this->responsableA)
            ->post('/ruches', $this->donnees(['rucher_id' => $rucherB->id]))
            ->assertSessionHasErrors('rucher_id');

        $this->assertDatabaseCount('ruches', 0);
    }

    public function test_la_capacite_du_rucher_bloque_la_creation(): void
    {
        $rucher = Rucher::factory()->create(['exploitation_id' => $this->a->id, 'capacite_max' => 1]);
        $this->ruche($rucher);

        $this->actingAs($this->responsableA)
            ->post('/ruches', $this->donnees(['rucher_id' => $rucher->id]))
            ->assertSessionHasErrors('rucher_id');

        $this->assertSame(1, Ruche::where('rucher_id', $rucher->id)->count());
    }

    public function test_le_code_de_ruche_est_unique_dans_l_exploitation(): void
    {
        $this->ruche($this->rucherA, ['code' => 'RU-500']);

        $this->actingAs($this->responsableA)
            ->post('/ruches', $this->donnees())
            ->assertSessionHasErrors('code');
    }

    public function test_un_agent_consulte_mais_ne_cree_pas(): void
    {
        $ruche = $this->ruche($this->rucherA);
        $agent = User::factory()->agent($this->a)->create();

        $this->actingAs($agent)->get('/ruches')->assertOk();
        $this->get("/ruches/{$ruche->id}")->assertOk();
        $this->get('/ruches/create')->assertForbidden();
        $this->post('/ruches', $this->donnees())->assertForbidden();
        $this->put("/ruches/{$ruche->id}", $this->donnees())->assertForbidden();
        $this->delete("/ruches/{$ruche->id}")->assertForbidden();
    }

    public function test_une_ruche_d_une_autre_exploitation_renvoie_404(): void
    {
        $rucherB = Rucher::factory()->create(['exploitation_id' => $this->b->id]);
        $rucheB = $this->ruche($rucherB);

        $this->actingAs($this->responsableA);

        $this->get("/ruches/{$rucheB->id}")->assertNotFound();
        $this->put("/ruches/{$rucheB->id}", $this->donnees())->assertNotFound();
        $this->delete("/ruches/{$rucheB->id}")->assertNotFound();
    }

    public function test_mise_a_jour_d_une_ruche(): void
    {
        $ruche = $this->ruche($this->rucherA, ['code' => 'RU-001']);

        $this->actingAs($this->responsableA)
            ->put("/ruches/{$ruche->id}", $this->donnees(['code' => 'RU-001', 'nom' => 'Renommée']))
            ->assertRedirect("/ruches/{$ruche->id}");

        $this->assertSame('Renommée', $ruche->fresh()->nom);
    }

    public function test_une_ruche_avec_colonie_active_ne_peut_pas_etre_mise_hors_service(): void
    {
        $ruche = $this->ruche($this->rucherA, ['code' => 'RU-001']);
        Colonie::factory()->create(['ruche_id' => $ruche->id, 'exploitation_id' => $this->a->id]);

        $this->actingAs($this->responsableA)
            ->put("/ruches/{$ruche->id}", $this->donnees(['code' => 'RU-001', 'statut' => 'hors_service']))
            ->assertSessionHasErrors('statut');

        $this->assertSame(StatutRuche::Active, $ruche->fresh()->statut);
    }

    public function test_suppression_refusee_avec_historique_et_acceptee_sans(): void
    {
        $avecColonie = $this->ruche($this->rucherA);
        Colonie::factory()->create(['ruche_id' => $avecColonie->id, 'exploitation_id' => $this->a->id]);
        $vide = $this->ruche($this->rucherA);

        $this->actingAs($this->responsableA)
            ->delete("/ruches/{$avecColonie->id}")
            ->assertSessionHas('erreur');
        $this->assertDatabaseHas('ruches', ['id' => $avecColonie->id, 'deleted_at' => null]);

        $this->delete("/ruches/{$vide->id}")->assertRedirect('/ruches');
        $this->assertSoftDeleted('ruches', ['id' => $vide->id]);
    }
}
