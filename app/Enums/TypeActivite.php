<?php

namespace App\Enums;

enum TypeActivite: string
{
    case InspectionRuche = 'inspection_ruche';
    case VerificationColonie = 'verification_colonie';
    case NettoyageEntretien = 'nettoyage_entretien';
    case Nourrissement = 'nourrissement';
    case ReparationMateriel = 'reparation_materiel';
    case InterventionSanitaire = 'intervention_sanitaire';
    case PreparationRecolte = 'preparation_recolte';
    case Recolte = 'recolte';
    case Pesee = 'pesee';

    /** Les activités de production doivent être rattachées à une campagne en cours. */
    public function estDeProduction(): bool
    {
        return in_array($this, [self::Nourrissement, self::PreparationRecolte, self::Recolte, self::Pesee], true);
    }

    /** Catégorie de la dépense générée automatiquement quand l'activité a un coût. */
    public function categorieDepense(): CategorieOperation
    {
        return match ($this) {
            self::Nourrissement => CategorieOperation::NourritureColonies,
            self::NettoyageEntretien, self::ReparationMateriel => CategorieOperation::Entretien,
            self::InterventionSanitaire => CategorieOperation::ProduitsConsommables,
            default => CategorieOperation::AutreDepense,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::InspectionRuche => 'Inspection de ruche',
            self::VerificationColonie => 'Vérification de colonie',
            self::NettoyageEntretien => 'Nettoyage et entretien',
            self::Nourrissement => 'Nourrissement',
            self::ReparationMateriel => 'Réparation ou remplacement de matériel',
            self::InterventionSanitaire => 'Intervention sanitaire',
            self::PreparationRecolte => 'Préparation de récolte',
            self::Recolte => 'Récolte',
            self::Pesee => 'Pesée',
        };
    }
}
