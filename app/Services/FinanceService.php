<?php

namespace App\Services;

use App\Enums\CategorieOperation;
use App\Enums\TypeOperation;
use App\Models\OperationFinanciere;
use App\Models\User;
use Brick\Math\BigDecimal;
use Brick\Math\Exception\MathException;
use Carbon\CarbonInterface;
use InvalidArgumentException;

/**
 * Calculs financiers centralisés : dépenses, recettes et marge simplifiée (en Ariary).
 */
class FinanceService
{
    public function enregistrerDepense(
        User $user,
        string|int|float $montant,
        CategorieOperation $categorie,
        string $libelle,
        array $liens = [],
        ?CarbonInterface $date = null,
    ): OperationFinanciere {
        return $this->creer(TypeOperation::Depense, $user, $montant, $categorie, $libelle, $liens, $date);
    }

    public function enregistrerRecette(
        User $user,
        string|int|float $montant,
        CategorieOperation $categorie,
        string $libelle,
        array $liens = [],
        ?CarbonInterface $date = null,
    ): OperationFinanciere {
        return $this->creer(TypeOperation::Recette, $user, $montant, $categorie, $libelle, $liens, $date);
    }

    /**
     * Total des dépenses, des recettes et marge simplifiée (recettes − dépenses),
     * pour une exploitation, éventuellement sur une période ou une campagne.
     *
     * @return array{depenses: string, recettes: string, marge: string}
     */
    public function bilan(
        int $exploitationId,
        ?CarbonInterface $debut = null,
        ?CarbonInterface $fin = null,
        ?int $campagneId = null,
    ): array {
        $requete = fn (TypeOperation $type) => OperationFinanciere::query()
            ->where('exploitation_id', $exploitationId)
            ->where('type', $type->value)
            ->when($debut, fn ($q) => $q->whereDate('date_operation', '>=', $debut->toDateString()))
            ->when($fin, fn ($q) => $q->whereDate('date_operation', '<=', $fin->toDateString()))
            ->when($campagneId, fn ($q) => $q->where('campagne_id', $campagneId))
            ->sum('montant');

        $depenses = $this->decimal($requete(TypeOperation::Depense));
        $recettes = $this->decimal($requete(TypeOperation::Recette));

        return [
            'depenses' => (string) $depenses,
            'recettes' => (string) $recettes,
            'marge' => (string) $recettes->minus($depenses),
        ];
    }

    private function creer(
        TypeOperation $type,
        User $user,
        string|int|float $montant,
        CategorieOperation $categorie,
        string $libelle,
        array $liens,
        ?CarbonInterface $date,
    ): OperationFinanciere {
        if ($categorie->type() !== $type) {
            throw new InvalidArgumentException("La catégorie « {$categorie->label()} » n'est pas une catégorie de {$type->label()}.");
        }

        $valeur = $this->decimal($montant);

        if (! $valeur->isPositive()) {
            throw new InvalidArgumentException('Le montant doit être strictement positif.');
        }

        $operation = new OperationFinanciere;
        $operation->exploitation_id = $user->exploitation_id;
        $operation->user_id = $user->id;
        $operation->type = $type;
        $operation->categorie = $categorie;
        $operation->libelle = $libelle;
        $operation->montant = (string) $valeur;
        $operation->date_operation = ($date ?? now())->toDateString();
        $operation->campagne_id = $liens['campagne_id'] ?? null;
        $operation->activite_id = $liens['activite_id'] ?? null;
        $operation->vente_id = $liens['vente_id'] ?? null;
        $operation->save();

        return $operation;
    }

    private function decimal(string|int|float $valeur): BigDecimal
    {
        try {
            // round() évite les artefacts des nombres flottants renvoyés par certains moteurs (SQLite).
            $arrondi = is_float($valeur) ? (string) round($valeur, 2) : (string) $valeur;

            return BigDecimal::of($arrondi)->toScale(2);
        } catch (MathException) {
            throw new InvalidArgumentException('Montant invalide (2 décimales maximum).');
        }
    }
}
