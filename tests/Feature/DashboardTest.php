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
}
