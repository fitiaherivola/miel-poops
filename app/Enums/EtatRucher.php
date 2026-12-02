<?php

namespace App\Enums;

enum EtatRucher: string
{
    case Actif = 'actif';
    case EnRepos = 'en_repos';
    case Ferme = 'ferme';

    public function label(): string
    {
        return match ($this) {
            self::Actif => 'Actif',
            self::EnRepos => 'En repos',
            self::Ferme => 'Fermé',
        };
    }
}
