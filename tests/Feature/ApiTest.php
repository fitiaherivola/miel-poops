<?php

namespace Tests\Feature;

use App\Models\Exploitation;
use App\Models\Ruche;
use App\Models\Rucher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    private function jeton(User $user): string
    {
        return $this->postJson('/api/login', ['email' => $user->email, 'password' => 'password'])
            ->assertOk()->json('token');
    }

    public function test_connexion_et_isolation_entre_exploitations(): void
    {
        $a = Exploitation::factory()->create();
        $rucher = Rucher::factory()->create(['exploitation_id' => $a->id]);
        $mienne = Ruche::factory()->create(['rucher_id' => $rucher->id, 'exploitation_id' => $a->id]);
        $autre = Ruche::factory()->create();

        $this->getJson('/api/ruches')->assertUnauthorized();

        $jeton = $this->jeton(User::factory()->agent($a)->create());

        $this->withToken($jeton)->getJson('/api/ruches')->assertOk()->assertJsonCount(1, 'data');
        $this->withToken($jeton)->getJson("/api/ruches/{$mienne->id}")->assertOk();
        $this->withToken($jeton)->getJson("/api/ruches/{$autre->id}")->assertNotFound();
        $this->withToken($jeton)->postJson('/api/activites', [])->assertUnprocessable();
        $this->withToken($jeton)->postJson('/api/activites', [
            'type' => 'inspection_ruche',
            'date_activite' => now()->toDateString(),
            'ruche_id' => $mienne->id,
        ])->assertCreated();
    }

    public function test_mauvais_mot_de_passe_compte_desactive_et_administrateur(): void
    {
        $this->postJson('/api/login', ['email' => 'x@y.test', 'password' => 'faux'])->assertUnprocessable();

        $inactif = User::factory()->inactif()->create();
        $this->postJson('/api/login', ['email' => $inactif->email, 'password' => 'password'])->assertUnprocessable();

        $jeton = $this->jeton(User::factory()->administrateur()->create());
        $this->withToken($jeton)->getJson('/api/ruches')->assertForbidden();
    }
}
