<?php

namespace App\Enums;

enum TypeOperation: string
{
    case Depense = 'depense';
    case Recette = 'recette';

    public function label(): string
    {
        return match ($this) {
            self::Depense => 'Dépense',
            self::Recette => 'Recette',
        };
    }
}
