<?php

namespace App\Enums;

enum CategorieProduit: string
{
    case Nourrissement = 'nourrissement';
    case MaterielApicole = 'materiel_apicole';
    case EquipementProtection = 'equipement_protection';
    case EntretienTraitement = 'entretien_traitement';
    case Emballage = 'emballage';
    case Combustible = 'combustible';
    case ProduitFini = 'produit_fini';

    public function label(): string
    {
        return match ($this) {
            self::Nourrissement => 'Nourrissement (sirop, candi)',
            self::MaterielApicole => 'Matériel apicole',
            self::EquipementProtection => 'Équipement de protection',
            self::EntretienTraitement => 'Entretien et traitement',
            self::Emballage => 'Emballage (pots, fûts)',
            self::Combustible => 'Combustible d\'enfumoir',
            self::ProduitFini => 'Produit fini',
        };
    }
}
