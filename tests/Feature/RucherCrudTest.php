<?php

namespace Tests\Feature;

use App\Models\Exploitation;
use App\Models\Ruche;
use App\Models\Rucher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RucherCrudTest extends TestCase
{
    use RefreshDatabase;

    private Exploitation $a;

    private Exploitation $b;

    private User $responsableA;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->a = Exploitation::factory()->create(['capacite_ruches' => 100]);
        $this->b = Exploitation::factory()->create(['capacite_ruches' => 100]);
        $this->responsableA = User::factory()->responsable($this->a)->create();
    }

    private function rucher(Exploitation $exploitation, array $attributs = []): Rucher
    {
        return Rucher::factory()->create($attributs + ['exploitation_id' => $exploitation->id]);
    }

    private function donnees(array $surcharge = []): array
    {
        return $surcharge + [
            'code' => 'RCH-100',
            'nom' => 'Rucher des eucalyptus',
            'localisation' => 'Antsirabe',
            'capacite_max' => 20,
            'etat' => 'actif',
            'date_installation' => '2025-01-15',
        ];
    }

    public function test_la_liste_ne_montre_que_les_ruchers_de_l_exploitation_et_se_filtre(): void
    {
        $this->rucher($this->a, ['nom' => 'Rucher Alpha', 'code' => 'A-1']);
        $this->rucher($this->a, ['nom' => 'Rucher Beta', 'code' => 'A-2']);
        $this->rucher($this->b, ['nom' => 'Rucher Intrus', 'code' => 'B-1']);

        $this->actingAs($this->responsableA)
            ->get('/ruchers')
            ->assertOk()
            ->assertSee('Rucher Alpha')
            ->assertSee('Rucher Beta')
            ->assertDontSee('Rucher Intrus');

        $this->get('/ruchers?q=Alpha')
            ->assertSee('Rucher Alpha')
            ->assertDontSee('Rucher Beta');
    }

    public function test_un_responsable_cree_un_rucher_dans_son_exploitation(): void
    {
        $this->actingAs($this->responsableA)
            ->post('/ruchers', $this->donnees())
            ->assertRedirect();

        $this->assertDatabaseHas('ruchers', [
            'code' => 'RCH-100',
            'exploitation_id' => $this->a->id,
        ]);
    }

    public function test_les_donnees_invalides_sont_refusees(): void
    {
        $this->actingAs($this->responsableA)
            ->post('/ruchers', $this->donnees(['nom' => '', 'capacite_max' => 0, 'etat' => 'inconnu']))
            ->assertSessionHasErrors(['nom', 'capacite_max', 'etat']);

        $this->assertDatabaseCount('ruchers', 0);
    }

    public function test_le_code_est_unique_par_exploitation_seulement(): void
    {
        $this->rucher($this->a, ['code' => 'RCH-100']);

        $this->actingAs($this->responsableA)
            ->post('/ruchers', $this->donnees(['code' => 'RCH-100']))
            ->assertSessionHasErrors('code');

        // Le même code est autorisé dans une autre exploitation.
        $responsableB = User::factory()->responsable($this->b)->create();
        $this->actingAs($responsableB)
            ->post('/ruchers', $this->donnees(['code' => 'RCH-100']))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('ruchers', ['code' => 'RCH-100', 'exploitation_id' => $this->b->id]);
    }

    public function test_un_agent_consulte_mais_ne_peut_ni_creer_ni_modifier(): void
    {
        $rucher = $this->rucher($this->a);
        $agent = User::factory()->agent($this->a)->create();

        $this->actingAs($agent)->get('/ruchers')->assertOk();
        $this->get("/ruchers/{$rucher->id}")->assertOk();
        $this->get('/ruchers/create')->assertForbidden();
        $this->post('/ruchers', $this->donnees())->assertForbidden();
        $this->put("/ruchers/{$rucher->id}", $this->donnees())->assertForbidden();
        $this->delete("/ruchers/{$rucher->id}")->assertForbidden();
    }

    public function test_l_administrateur_n_a_pas_acces_aux_ruchers(): void
    {
        $this->actingAs(User::factory()->administrateur()->create())
            ->get('/ruchers')
            ->assertForbidden();
    }

    public function test_un_rucher_d_une_autre_exploitation_renvoie_404(): void
    {
        $rucherB = $this->rucher($this->b);

        $this->actingAs($this->responsableA);

        $this->get("/ruchers/{$rucherB->id}")->assertNotFound();
        $this->get("/ruchers/{$rucherB->id}/edit")->assertNotFound();
        $this->put("/ruchers/{$rucherB->id}", $this->donnees())->assertNotFound();
        $this->delete("/ruchers/{$rucherB->id}")->assertNotFound();

        $this->assertDatabaseHas('ruchers', ['id' => $rucherB->id, 'deleted_at' => null]);
    }

    public function test_mise_a_jour_d_un_rucher(): void
    {
        $rucher = $this->rucher($this->a, ['code' => 'RCH-001']);

        $this->actingAs($this->responsableA)
            ->put("/ruchers/{$rucher->id}", $this->donnees(['code' => 'RCH-001', 'nom' => 'Nouveau nom']))
            ->assertRedirect("/ruchers/{$rucher->id}");

        $this->assertSame('Nouveau nom', $rucher->fresh()->nom);
    }

    public function test_la_capacite_ne_peut_pas_descendre_sous_le_nombre_de_ruches(): void
    {
        $rucher = $this->rucher($this->a, ['code' => 'RCH-001', 'capacite_max' => 10]);
        Ruche::factory()->count(3)->create([
            'rucher_id' => $rucher->id,
            'exploitation_id' => $this->a->id,
        ]);

        $this->actingAs($this->responsableA)
            ->put("/ruchers/{$rucher->id}", $this->donnees(['code' => 'RCH-001', 'capacite_max' => 2]))
            ->assertSessionHasErrors('capacite_max');

        $this->assertSame(10, $rucher->fresh()->capacite_max);
    }

    public function test_un_rucher_contenant_des_ruches_ne_peut_pas_etre_supprime(): void
    {
        $rucher = $this->rucher($this->a);
        Ruche::factory()->create(['rucher_id' => $rucher->id, 'exploitation_id' => $this->a->id]);

        $this->actingAs($this->responsableA)
            ->delete("/ruchers/{$rucher->id}")
            ->assertSessionHas('erreur');

        $this->assertDatabaseHas('ruchers', ['id' => $rucher->id, 'deleted_at' => null]);
    }

    public function test_un_rucher_vide_peut_etre_supprime(): void
    {
        $rucher = $this->rucher($this->a);

        $this->actingAs($this->responsableA)
            ->delete("/ruchers/{$rucher->id}")
            ->assertRedirect('/ruchers');

        $this->assertSoftDeleted('ruchers', ['id' => $rucher->id]);
    }
}
