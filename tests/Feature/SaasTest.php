<?php

namespace Tests\Feature;

use App\Models\Exploitation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_le_responsable_gere_uniquement_les_agents_de_son_exploitation(): void
    {
        $a = Exploitation::factory()->create();
        $etranger = User::factory()->agent(Exploitation::factory()->create())->create();
        $this->actingAs(User::factory()->responsable($a)->create());

        $this->post('/equipe', ['name' => 'Rabe', 'email' => 'rabe@test.mg', 'password' => 'motdepasse123', 'role' => 'administrateur'])
            ->assertSessionHasNoErrors();
        $agent = User::where('email', 'rabe@test.mg')->firstOrFail();
        $this->assertTrue($agent->isAgent());
        $this->assertSame($a->id, $agent->exploitation_id);

        $this->get('/equipe')->assertSee('rabe@test.mg')->assertDontSee($etranger->email);
        $this->patch("/equipe/{$etranger->id}/etat")->assertNotFound();
        $this->patch("/equipe/{$agent->id}/etat");
        $this->assertFalse($agent->fresh()->actif);

        $this->actingAs(User::factory()->agent($a)->create())->get('/equipe')->assertForbidden();
    }

    public function test_une_exploitation_suspendue_perd_l_acces_web_et_api(): void
    {
        $a = Exploitation::factory()->create();
        $responsable = User::factory()->responsable($a)->create();
        $admin = User::factory()->administrateur()->create();

        $this->actingAs($admin)->get('/admin/exploitations')->assertOk();
        $this->post('/admin/exploitations', ['nom' => 'Nouvelle', 'localisation' => 'Betafo', 'type' => 'familiale', 'capacite_ruches' => 0])
            ->assertSessionHasNoErrors();
        $this->patch("/admin/exploitations/{$a->id}/etat")->assertSessionHas('status');

        $this->actingAs($responsable->fresh())->get('/dashboard')->assertRedirect('/login');
        $this->assertGuest();

        $jeton = $responsable->createToken('test')->plainTextToken;
        $this->withToken($jeton)->getJson('/api/me')->assertForbidden();

        $this->actingAs($responsable->fresh())->get('/admin/exploitations')->assertRedirect('/login');
    }
}
