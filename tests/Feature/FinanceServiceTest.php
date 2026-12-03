<?php

namespace Tests\Feature;

use App\Enums\CategorieOperation;
use App\Enums\TypeOperation;
use App\Models\Campagne;
use App\Models\Exploitation;
use App\Models\Rucher;
use App\Models\User;
use App\Services\FinanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class FinanceServiceTest extends TestCase
{
    use RefreshDatabase;

    private Exploitation $exploitation;

    private User $responsable;

    private FinanceService $finance;

    protected function setUp(): void
    {
        parent::setUp();

        $this->exploitation = Exploitation::factory()->create();
        $this->responsable = User::factory()->responsable($this->exploitation)->create();
        $this->actingAs($this->responsable);
        $this->finance = app(FinanceService::class);
    }

    public function test_une_depense_est_enregistree_pour_l_exploitation_de_l_utilisateur(): void
    {
        $operation = $this->finance->enregistrerDepense(
            $this->responsable, 15000, CategorieOperation::Transport, 'Transport des ruches',
        );

        $this->assertSame(TypeOperation::Depense, $operation->type);
        $this->assertSame('15000.00', $operation->fresh()->montant);
        $this->assertSame($this->exploitation->id, $operation->exploitation_id);
        $this->assertSame($this->responsable->id, $operation->user_id);
    }

    public function test_la_marge_est_recettes_moins_depenses(): void
    {
        $this->finance->enregistrerDepense($this->responsable, '1000', CategorieOperation::Energie, 'Énergie');
        $this->finance->enregistrerDepense($this->responsable, '500.50', CategorieOperation::Entretien, 'Entretien');
        $this->finance->enregistrerRecette($this->responsable, '2500', CategorieOperation::VenteMiel, 'Vente de miel');

        $bilan = $this->finance->bilan($this->exploitation->id);

        $this->assertSame('1500.50', $bilan['depenses']);
        $this->assertSame('2500.00', $bilan['recettes']);
        $this->assertSame('999.50', $bilan['marge']);
    }

    public function test_la_marge_peut_etre_negative(): void
    {
        $this->finance->enregistrerDepense($this->responsable, '3000', CategorieOperation::MaterielApicole, 'Cadres');

        $this->assertSame('-3000.00', $this->finance->bilan($this->exploitation->id)['marge']);
    }

    public function test_le_bilan_peut_etre_calcule_par_campagne(): void
    {
        $rucher = Rucher::factory()->create(['exploitation_id' => $this->exploitation->id]);
        $campagne = Campagne::factory()->create(['rucher_id' => $rucher->id, 'exploitation_id' => $this->exploitation->id]);

        $this->finance->enregistrerDepense($this->responsable, '1000', CategorieOperation::Energie, 'Dans la campagne', ['campagne_id' => $campagne->id]);
        $this->finance->enregistrerRecette($this->responsable, '4000', CategorieOperation::VenteMiel, 'Dans la campagne', ['campagne_id' => $campagne->id]);
        $this->finance->enregistrerDepense($this->responsable, '700', CategorieOperation::Transport, 'Hors campagne');

        $bilan = $this->finance->bilan($this->exploitation->id, campagneId: $campagne->id);

        $this->assertSame('1000.00', $bilan['depenses']);
        $this->assertSame('3000.00', $bilan['marge']);
    }

    public function test_le_bilan_peut_etre_calcule_par_periode(): void
    {
        $this->finance->enregistrerRecette($this->responsable, '1000', CategorieOperation::VenteMiel, 'Ancienne', [], now()->subMonths(3));
        $this->finance->enregistrerRecette($this->responsable, '2000', CategorieOperation::VenteMiel, 'Récente', [], now()->subDay());

        $bilan = $this->finance->bilan($this->exploitation->id, now()->subWeek(), now());

        $this->assertSame('2000.00', $bilan['recettes']);
    }

    public function test_le_bilan_ignore_les_autres_exploitations(): void
    {
        $autre = User::factory()->responsable()->create();
        $this->finance->enregistrerRecette($autre, '9999', CategorieOperation::VenteMiel, 'Autre exploitation');

        $this->assertSame('0.00', $this->finance->bilan($this->exploitation->id)['recettes']);
    }

    public function test_une_categorie_de_recette_est_refusee_pour_une_depense(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->finance->enregistrerDepense($this->responsable, '100', CategorieOperation::VenteMiel, 'Incohérent');
    }

    public function test_un_montant_nul_ou_negatif_est_refuse(): void
    {
        foreach (['0', '-5', 'abc'] as $invalide) {
            try {
                $this->finance->enregistrerDepense($this->responsable, $invalide, CategorieOperation::Transport, 'Test');
                $this->fail("Le montant « {$invalide} » aurait dû être refusé.");
            } catch (InvalidArgumentException) {
                $this->assertDatabaseCount('operations_financieres', 0);
            }
        }
    }
}
