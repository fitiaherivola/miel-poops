<?php

namespace Tests\Feature;

use App\Enums\StatutColonie;
use App\Enums\StatutRuche;
use App\Enums\TypeRuche;
use App\Exceptions\CapaciteDepasseeException;
use App\Exceptions\RucheDejaOccupeeException;
use App\Models\Colonie;
use App\Models\Exploitation;
use App\Models\Ruche;
use App\Models\Rucher;
use App\Models\User;
use App\Services\ColonieService;
use App\Services\RucheService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnitesProductionTest extends TestCase
{
    use RefreshDatabase;

    private Exploitation $exploitation;

    private User $responsable;

    protected function setUp(): void
    {
        parent::setUp();

        $this->exploitation = Exploitation::factory()->create(['capacite_ruches' => 3]);
        $this->responsable = User::factory()->responsable($this->exploitation)->create();
        $this->actingAs($this->responsable);
    }

    private function rucher(array $attributs = []): Rucher
    {
        return Rucher::factory()->create($attributs + ['exploitation_id' => $this->exploitation->id]);
    }

    private function donneesRuche(string $code): array
    {
        return [
            'code' => $code,
            'type' => TypeRuche::Langstroth,
            'date_installation' => now()->subMonth(),
        ];
    }

    public function test_la_creation_d_une_ruche_la_rattache_au_rucher_et_a_l_exploitation(): void
    {
        $rucher = $this->rucher(['capacite_max' => 5]);

        $ruche = app(RucheService::class)->creer($rucher, $this->donneesRuche('RU-001'));

        $this->assertSame($rucher->id, $ruche->rucher_id);
        $this->assertSame($this->exploitation->id, $ruche->exploitation_id);
        $this->assertSame(StatutRuche::Active, $ruche->fresh()->statut);
    }

    public function test_la_capacite_maximale_du_rucher_est_respectee(): void
    {
        $rucher = $this->rucher(['capacite_max' => 1]);
        $service = app(RucheService::class);

        $service->creer($rucher, $this->donneesRuche('RU-001'));

        $this->expectException(CapaciteDepasseeException::class);
        $service->creer($rucher, $this->donneesRuche('RU-002'));
    }

    public function test_la_capacite_maximale_de_l_exploitation_est_respectee(): void
    {
        $rucher = $this->rucher(['capacite_max' => 10]);
        $service = app(RucheService::class);

        foreach (['RU-001', 'RU-002', 'RU-003'] as $code) {
            $service->creer($rucher, $this->donneesRuche($code));
        }

        $this->assertSame(3, $this->exploitation->ruches()->count());

        $this->expectException(CapaciteDepasseeException::class);
        $service->creer($rucher, $this->donneesRuche('RU-004'));
    }

    public function test_une_ruche_n_a_qu_une_colonie_active_a_la_fois(): void
    {
        $ruche = Ruche::factory()->create([
            'rucher_id' => $this->rucher()->id,
            'exploitation_id' => $this->exploitation->id,
        ]);
        $service = app(ColonieService::class);
        $donnees = ['date_installation' => now()];

        $premiere = $service->installer($ruche, $donnees + ['identifiant' => 'COL-001']);
        $this->assertSame(StatutColonie::Active, $premiere->fresh()->statut);

        try {
            $service->installer($ruche, $donnees + ['identifiant' => 'COL-002']);
            $this->fail('Une deuxième colonie active aurait dû être refusée.');
        } catch (RucheDejaOccupeeException) {
            $this->assertSame(1, $ruche->colonies()->count());
        }
    }

    public function test_l_historique_des_colonies_est_conserve_apres_remplacement(): void
    {
        $ruche = Ruche::factory()->create([
            'rucher_id' => $this->rucher()->id,
            'exploitation_id' => $this->exploitation->id,
        ]);
        $service = app(ColonieService::class);
        $donnees = ['date_installation' => now()];

        $ancienne = $service->installer($ruche, $donnees + ['identifiant' => 'COL-001']);
        $service->terminer($ancienne, StatutColonie::Morte);
        $nouvelle = $service->installer($ruche, $donnees + ['identifiant' => 'COL-002']);

        $this->assertSame(2, $ruche->colonies()->count());
        $this->assertTrue($ruche->colonieActive->is($nouvelle));
        $this->assertSame(StatutColonie::Morte, $ancienne->fresh()->statut);
    }

    public function test_on_ne_peut_pas_installer_une_colonie_dans_une_ruche_inactive(): void
    {
        $ruche = Ruche::factory()->create([
            'rucher_id' => $this->rucher()->id,
            'exploitation_id' => $this->exploitation->id,
            'statut' => StatutRuche::HorsService,
        ]);

        $this->expectException(RucheDejaOccupeeException::class);
        app(ColonieService::class)->installer($ruche, [
            'identifiant' => 'COL-001',
            'date_installation' => now(),
        ]);
    }

    public function test_les_ruchers_d_une_autre_exploitation_sont_invisibles(): void
    {
        $autre = Exploitation::factory()->create();
        $rucherAutre = Rucher::factory()->create(['exploitation_id' => $autre->id]);
        $monRucher = $this->rucher();

        $this->assertNull(Rucher::find($rucherAutre->id));
        $this->assertSame([$monRucher->id], Rucher::pluck('id')->all());
    }

    public function test_policies_responsable_agent_et_administrateur(): void
    {
        $rucher = $this->rucher();
        $agent = User::factory()->agent($this->exploitation)->create();
        $admin = User::factory()->administrateur()->create();
        $autreResponsable = User::factory()->responsable()->create();

        // Responsable : tous les droits sur son exploitation
        $this->assertTrue($this->responsable->can('view', $rucher));
        $this->assertTrue($this->responsable->can('create', Rucher::class));
        $this->assertTrue($this->responsable->can('update', $rucher));
        $this->assertTrue($this->responsable->can('delete', $rucher));

        // Agent : consultation seulement
        $this->assertTrue($agent->can('view', $rucher));
        $this->assertFalse($agent->can('create', Rucher::class));
        $this->assertFalse($agent->can('update', $rucher));
        $this->assertFalse($agent->can('delete', $rucher));

        // Administrateur : aucune donnée métier
        $this->assertFalse($admin->can('viewAny', Rucher::class));
        $this->assertFalse($admin->can('view', $rucher));

        // Responsable d'une autre exploitation : aucun accès
        $this->assertFalse($autreResponsable->can('view', $rucher));
        $this->assertFalse($autreResponsable->can('update', $rucher));
    }

    public function test_les_colonies_et_ruches_ont_les_memes_regles_d_acces(): void
    {
        $ruche = Ruche::factory()->create([
            'rucher_id' => $this->rucher()->id,
            'exploitation_id' => $this->exploitation->id,
        ]);
        $colonie = Colonie::factory()->create([
            'ruche_id' => $ruche->id,
            'exploitation_id' => $this->exploitation->id,
        ]);
        $agent = User::factory()->agent($this->exploitation)->create();
        $autreAgent = User::factory()->agent()->create();

        $this->assertTrue($agent->can('view', $ruche));
        $this->assertTrue($agent->can('view', $colonie));
        $this->assertFalse($agent->can('update', $colonie));
        $this->assertFalse($autreAgent->can('view', $ruche));
        $this->assertFalse($autreAgent->can('view', $colonie));
    }
}
