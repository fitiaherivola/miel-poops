<?php

namespace App\Enums;

enum StatutCampagne: string
{
    case Prevue = 'prevue';
    case EnCours = 'en_cours';
    case Terminee = 'terminee';
    case Annulee = 'annulee';

    public function label(): string
    {
        return match ($this) {
            self::Prevue => 'Prévue',
            self::EnCours => 'En cours',
            self::Terminee => 'Terminée',
            self::Annulee => 'Annulée',
        };
    }
}
