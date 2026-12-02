<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(['web', 'auth', 'role:responsable'])
            ->get('/_test/responsable', fn () => 'ok');

        Route::middleware(['web', 'auth', 'role:responsable,agent'])
            ->get('/_test/exploitation', fn () => 'ok');
    }

    public function test_un_visiteur_est_redirige_vers_la_connexion(): void
    {
        $this->get('/_test/responsable')->assertRedirect('/login');
    }

    public function test_un_responsable_accede_a_la_route_responsable(): void
    {
        $this->actingAs(User::factory()->responsable()->create())
            ->get('/_test/responsable')
            ->assertOk();
    }

    public function test_un_agent_est_refuse_sur_la_route_responsable(): void
    {
        $this->actingAs(User::factory()->agent()->create())
            ->get('/_test/responsable')
            ->assertForbidden();
    }

    public function test_l_administrateur_est_refuse_sur_les_routes_d_exploitation(): void
    {
        $this->actingAs(User::factory()->administrateur()->create())
            ->get('/_test/exploitation')
            ->assertForbidden();
    }

    public function test_plusieurs_roles_peuvent_etre_autorises(): void
    {
        $this->actingAs(User::factory()->agent()->create())
            ->get('/_test/exploitation')
            ->assertOk();
    }
}
