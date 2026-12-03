<?php

namespace App\Enums;

enum OrigineMouvement: string
{
    case Achat = 'achat';
    case Recolte = 'recolte';
    case Retour = 'retour';
    case Vente = 'vente';
    case Don = 'don';
    case Perte = 'perte';
    case Activite = 'activite';
    case Inventaire = 'inventaire';

    public function label(): string
    {
        return match ($this) {
            self::Achat => 'Achat',
            self::Recolte => 'Récolte',
            self::Retour => 'Retour',
            self::Vente => 'Vente',
            self::Don => 'Don',
            self::Perte => 'Perte',
            self::Activite => 'Activité',
            self::Inventaire => 'Inventaire',
        };
    }
}
