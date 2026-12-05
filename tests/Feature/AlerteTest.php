<?php

namespace Tests\Feature;

use App\Enums\OrigineMouvement;
use App\Models\Campagne;
use App\Models\Exploitation;
use App\Models\Produit;
use App\Models\Rucher;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlerteTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_stock_qui_passe_sous_le_seuil_previent_le_seul_responsable_concerne(): void
    {
        $this->withoutVite();
        $a = Exploitation::factory()->create();
        $responsable = User::factory()->responsable($a)->create();
        $agent = User::factory()->agent($a)->create();
        $etranger = User::factory()->responsable(Exploitation::factory()->create())->create();
        $produit = Produit::factory()->create(['exploitation_id' => $a->id, 'seuil_minimum' => 5]);
        $produit->forceFill(['quantite_disponible' => 10])->save();

        app(StockService::class)->sortir($produit, 7, OrigineMouvement::Perte, $responsable);

        $this->assertSame(1, $responsable->unreadNotifications()->count());
        $this->assertSame(0, $agent->unreadNotifications()->count() + $etranger->unreadNotifications()->count());

        $this->actingAs($responsable)->get('/notifications')->assertOk()->assertSee('Stock critique');
        $id = $responsable->notifications()->firstOrFail()->id;
        $this->actingAs($etranger)->get("/notifications/{$id}")->assertNotFound();
        $this->actingAs($responsable)->get("/notifications/{$id}")->assertRedirect("/produits/{$produit->id}");
        $this->assertSame(0, $responsable->unreadNotifications()->count());
    }

    public function test_la_commande_signale_les_echeances_sans_doublon(): void
    {
        $a = Exploitation::factory()->create();
        $responsable = User::factory()->responsable($a)->create();
        $rucher = Rucher::factory()->create(['exploitation_id' => $a->id]);
        Campagne::factory()->create(['rucher_id' => $rucher->id, 'date_fin_prevue' => today()->addDays(3)]);

        $this->artisan('alertes:generer')->assertSuccessful();
        $this->artisan('alertes:generer')->assertSuccessful();

        $this->assertSame(1, $responsable->unreadNotifications()->count());
    }

    public function test_l_echeance_apparait_a_l_ecran_sans_commande_et_ne_revient_pas_apres_lecture(): void
    {
        $this->withoutVite();
        $a = Exploitation::factory()->create();
        $responsable = User::factory()->responsable($a)->create();
        $rucher = Rucher::factory()->create(['exploitation_id' => $a->id]);
        Campagne::factory()->create(['rucher_id' => $rucher->id, 'date_fin_prevue' => today()->addDays(3)]);
        Campagne::factory()->create(['date_fin_prevue' => today()->addDays(3)]); // autre exploitation

        $this->actingAs($responsable)->get('/dashboard')->assertOk()->assertSee('arrive à échéance');
        $this->assertSame(1, $responsable->notifications()->count());

        $this->patch('/notifications');
        $this->get('/dashboard')->assertOk();
        $this->assertSame(1, $responsable->notifications()->count());
        $this->assertDatabaseCount('notifications', 1);
    }
}
