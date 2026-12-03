<?php

namespace App\Enums;

enum CategorieOperation: string
{
    // Dépenses
    case MaterielApicole = 'materiel';
    case ProduitsConsommables = 'produits_consommables';
    case NourritureColonies = 'nourriture_colonies';
    case Entretien = 'entretien';
    case Transport = 'transport';
    case MainOeuvre = 'main_oeuvre';
    case Energie = 'energie';
    case AutreDepense = 'autre_depense';

    // Recettes
    case VenteMiel = 'vente_miel';
    case VenteAutresProduits = 'vente_autres_produits';
    case AutreRevenu = 'autre_revenu';

    public function type(): TypeOperation
    {
        return match ($this) {
            self::VenteMiel, self::VenteAutresProduits, self::AutreRevenu => TypeOperation::Recette,
            default => TypeOperation::Depense,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::MaterielApicole => 'Matériel',
            self::ProduitsConsommables => 'Produits et consommables',
            self::NourritureColonies => 'Nourriture des colonies',
            self::Entretien => 'Entretien des équipements',
            self::Transport => 'Transport',
            self::MainOeuvre => 'Main-d\'œuvre',
            self::Energie => 'Énergie',
            self::AutreDepense => 'Autre dépense',
            self::VenteMiel => 'Vente de miel',
            self::VenteAutresProduits => 'Vente d\'autres produits apicoles',
            self::AutreRevenu => 'Autre revenu',
        };
    }
}
