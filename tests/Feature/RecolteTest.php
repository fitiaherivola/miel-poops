<?php

namespace Tests\Feature;

use App\Enums\CategorieProduit;
use App\Enums\StatutCampagne;
use App\Models\Campagne;
use App\Models\Exploitation;
use App\Models\Produit;
use App\Models\Rucher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecolteTest extends TestCase
{
    use RefreshDatabase;

    private Campagne $campagne;

    private Produit $miel;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $a = Exploitation::factory()->create();
        $this->actingAs(User::factory()->agent($a)->create());
        $rucher = Rucher::factory()->create(['exploitation_id' => $a->id]);
        $this->campagne = Campagne::factory()->create(['rucher_id' => $rucher->id]);
        $this->miel = Produit::factory()->create(['exploitation_id' => $a->id, 'categorie' => CategorieProduit::ProduitFini]);
        $this->miel->forceFill(['quantite_disponible' => 0])->save();
    }

    private function saisir(array $surcharge = [])
    {
        return $this->post('/recoltes', $surcharge + [
            'campagne_id' => $this->campagne->id,
            'produit_id' => $this->miel->id,
            'date_recolte' => now()->toDateString(),
            'quantite' => '12.5',
        ]);
    }

    public function test_une_recolte_alimente_le_stock(): void
    {
        $this->saisir()->assertSessionHas('status');

        $this->assertEquals(12.5, (float) $this->miel->fresh()->quantite_disponible);
        $this->assertDatabaseHas('mouvements_stock', ['origine' => 'recolte', 'campagne_id' => $this->campagne->id]);
        $this->get('/recoltes')->assertOk()->assertSee($this->campagne->nom);
    }

    public function test_les_regles_metier_sont_appliquees(): void
    {
        $intrant = Produit::factory()->create([
            'exploitation_id' => $this->miel->exploitation_id,
            'categorie' => CategorieProduit::Emballage,
        ]);
        $this->saisir(['produit_id' => $intrant->id])->assertSessionHas('erreur');
        $this->saisir(['date_recolte' => now()->subYear()->toDateString()])->assertSessionHas('erreur');

        $this->campagne->forceFill(['statut' => StatutCampagne::Terminee])->save();
        $this->saisir()->assertSessionHas('erreur');

        $this->assertDatabaseCount('recoltes', 0);
        $this->assertEquals(0, (float) $this->miel->fresh()->quantite_disponible);
    }
}
