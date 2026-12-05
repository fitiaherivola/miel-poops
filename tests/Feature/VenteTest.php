<?php

namespace Tests\Feature;

use App\Enums\CategorieProduit;
use App\Models\Client;
use App\Models\Exploitation;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VenteTest extends TestCase
{
    use RefreshDatabase;

    private Exploitation $a;

    private User $responsable;

    private Client $client;

    private Produit $miel;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->a = Exploitation::factory()->create();
        $this->responsable = User::factory()->responsable($this->a)->create();
        $this->actingAs($this->responsable)->post('/clients', ['nom' => 'Épicerie test']);
        $this->client = Client::firstOrFail();
        $this->miel = Produit::factory()->create(['exploitation_id' => $this->a->id, 'categorie' => CategorieProduit::ProduitFini]);
        $this->miel->forceFill(['quantite_disponible' => 10])->save();
    }

    private function vendre(array $lignes, array $surcharge = [])
    {
        return $this->post('/ventes', $surcharge + [
            'client_id' => $this->client->id,
            'date_vente' => now()->toDateString(),
            'categorie' => 'vente_miel',
            'lignes' => $lignes,
        ]);
    }

    private function ligne(string $quantite): array
    {
        return ['produit_id' => $this->miel->id, 'quantite' => $quantite, 'prix_unitaire' => '18000'];
    }

    public function test_une_vente_diminue_le_stock_et_cree_la_recette(): void
    {
        $this->vendre([$this->ligne('2.5')])->assertSessionHas('status');

        $this->assertEquals(7.5, (float) $this->miel->fresh()->quantite_disponible);
        $this->assertDatabaseHas('ventes', ['total' => 45000]);
        $this->assertDatabaseHas('operations_financieres', ['type' => 'recette', 'montant' => 45000]);
        $this->assertDatabaseHas('mouvements_stock', ['origine' => 'vente']);
        $this->get('/ventes')->assertOk()->assertSee('Épicerie test');
        $this->get('/clients')->assertOk()->assertSee('45 000 Ar');
    }

    public function test_un_stock_insuffisant_annule_toute_la_vente(): void
    {
        // La première ligne passe, la seconde non : rien ne doit rester.
        $this->vendre([$this->ligne('6'), $this->ligne('6')])->assertSessionHas('erreur');

        $this->assertDatabaseCount('ventes', 0);
        $this->assertDatabaseCount('lignes_vente', 0);
        $this->assertDatabaseCount('operations_financieres', 0);
        $this->assertEquals(10, (float) $this->miel->fresh()->quantite_disponible);
    }

    public function test_droits_et_isolation(): void
    {
        $autre = Client::forceCreate(['exploitation_id' => Exploitation::factory()->create()->id, 'nom' => 'Intrus']);
        $this->vendre([$this->ligne('1')], ['client_id' => $autre->id])->assertSessionHasErrors('client_id');
        $this->get('/clients')->assertDontSee('Intrus');

        $this->actingAs(User::factory()->agent($this->a)->create());
        $this->get('/ventes')->assertForbidden();
        $this->get('/clients')->assertForbidden();
        $this->vendre([$this->ligne('1')])->assertForbidden();
    }
}
