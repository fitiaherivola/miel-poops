<?php

namespace Tests\Feature;

use App\Models\Activite;
use App\Models\Campagne;
use App\Models\Exploitation;
use App\Models\Produit;
use App\Models\Rucher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActiviteHttpTest extends TestCase
{
    use RefreshDatabase;

    private Exploitation $a;

    private User $agent;

    private Campagne $campagne;

    private Produit $sirop;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->a = Exploitation::factory()->create();
        $this->agent = User::factory()->agent($this->a)->create();
        $rucher = Rucher::factory()->create(['exploitation_id' => $this->a->id]);
        $this->campagne = Campagne::factory()->create(['rucher_id' => $rucher->id]);
        $this->sirop = Produit::factory()->create(['exploitation_id' => $this->a->id]);
        $this->sirop->forceFill(['quantite_disponible' => 10])->save();
    }

    private function donnees(string $quantite = '2', array $surcharge = []): array
    {
        return $surcharge + [
            'type' => 'nourrissement',
            'date_activite' => now()->toDateString(),
            'campagne_id' => $this->campagne->id,
            'cout' => '5000',
            'intrants' => [
                ['produit_id' => $this->sirop->id, 'quantite' => $quantite],
                ['produit_id' => '', 'quantite' => ''],
            ],
        ];
    }

    public function test_un_agent_enregistre_une_activite_avec_intrant_et_depense(): void
    {
        $this->actingAs($this->agent)->get('/activites/create')->assertOk();
        $this->post('/activites', $this->donnees())->assertSessionHasNoErrors()->assertRedirect();

        $activite = Activite::firstOrFail();
        $this->assertEquals(8, (float) $this->sirop->fresh()->quantite_disponible);
        $this->assertDatabaseHas('operations_financieres', ['activite_id' => $activite->id]);
        $this->get('/activites')->assertOk()->assertSee('Nourrissement');
        $this->get("/activites/{$activite->id}")->assertOk()->assertSee($this->sirop->nom);
        $this->get("/campagnes/{$this->campagne->id}")->assertOk()->assertSee('Nourrissement');
    }

    public function test_un_stock_insuffisant_annule_toute_l_activite(): void
    {
        $this->actingAs($this->agent)
            ->post('/activites', $this->donnees('50'))
            ->assertSessionHas('erreur');

        $this->assertDatabaseCount('activites', 0);
        $this->assertDatabaseCount('operations_financieres', 0);
        $this->assertEquals(10, (float) $this->sirop->fresh()->quantite_disponible);
    }

    public function test_les_identifiants_d_une_autre_exploitation_sont_refuses(): void
    {
        $intrus = Produit::factory()->create();
        $campagne = Campagne::factory()->create();

        $this->actingAs($this->agent)
            ->post('/activites', $this->donnees('1', [
                'campagne_id' => $campagne->id,
                'intrants' => [['produit_id' => $intrus->id, 'quantite' => '1']],
            ]))
            ->assertSessionHasErrors(['campagne_id', 'intrants.0.produit_id']);

        $this->get('/activites/'.Activite::factory()->create()->id)->assertNotFound();
    }
}
