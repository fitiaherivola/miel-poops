<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_les_donnees_de_demonstration_alimentent_les_ecrans(): void
    {
        $this->withoutVite();
        $this->seed(DemoSeeder::class);
        $this->seed(DemoSeeder::class); // relançable sans doublon
        $this->assertDatabaseCount('ruchers', 3);

        $this->actingAs(User::where('email', 'responsable@mielpoops.test')->firstOrFail());
        $this->get('/dashboard')->assertOk()->assertSee('Marge simplifiée')->assertSee('Miel de litchi');

        foreach (['/ruchers', '/ruches', '/campagnes', '/activites', '/activites/create', '/produits', '/mouvements'] as $page) {
            $this->get($page)->assertOk();
        }

        $this->actingAs(User::where('email', 'agent@mielpoops.test')->firstOrFail())
            ->get('/dashboard')->assertOk()->assertDontSee('Marge simplifiée');
    }

    public function test_un_compte_sans_exploitation_voit_un_message(): void
    {
        $this->withoutVite();

        $this->actingAs(User::factory()->create())
            ->get('/dashboard')->assertOk()->assertSee('Aucune donnée');
    }

    public function test_chaque_role_a_son_tableau_de_bord_et_l_administrateur_gere_les_comptes(): void
    {
        $this->withoutVite();
        $this->seed(DemoSeeder::class);
        $this->assertDatabaseCount('recoltes', 4);

        $agent = User::where('email', 'agent@mielpoops.test')->firstOrFail();
        $this->actingAs($agent)->get('/dashboard')->assertSee('Mon travail de terrain');
        $this->get('/admin/utilisateurs')->assertForbidden();
        $this->actingAs(User::where('email', 'responsable@mielpoops.test')->firstOrFail())
            ->get('/dashboard')->assertSee('Recettes et dépenses par mois');

        $admin = User::where('email', 'admin@mielpoops.test')->firstOrFail();
        $this->actingAs($admin)->get('/dashboard')->assertSee('Comptes par rôle')->assertDontSee('Stocks critiques');
        $this->get('/admin/utilisateurs')->assertOk()->assertSee('agent@mielpoops.test');

        $nouveau = ['name' => 'Nouvel agent', 'email' => 'nouveau@mielpoops.test', 'password' => 'motdepasse123', 'role' => 'agent'];
        $this->post('/admin/utilisateurs', $nouveau)->assertSessionHasErrors('exploitation_id');
        $this->post('/admin/utilisateurs', $nouveau + ['exploitation_id' => $agent->exploitation_id])->assertSessionHasNoErrors();

        $this->patch("/admin/utilisateurs/{$agent->id}/etat");
        $this->assertFalse($agent->fresh()->actif);
        $this->patch("/admin/utilisateurs/{$admin->id}/etat")->assertSessionHas('erreur');
    }
}
