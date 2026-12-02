<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompteDesactiveTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_compte_desactive_est_deconnecte_et_redirige(): void
    {
        $this->withoutVite();
        $user = User::factory()->responsable()->inactif()->create();

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_un_compte_actif_accede_normalement_au_tableau_de_bord(): void
    {
        $this->withoutVite();
        $user = User::factory()->responsable()->create();

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk();
    }
}
