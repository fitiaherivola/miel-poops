<?php

namespace App\Enums;

enum TypeProduction: string
{
    case Miel = 'miel';
    case Cire = 'cire';
    case Propolis = 'propolis';
    case Pollen = 'pollen';
    case GeleeRoyale = 'gelee_royale';
    case Essaims = 'essaims';

    public function label(): string
    {
        return match ($this) {
            self::Miel => 'Miel',
            self::Cire => 'Cire',
            self::Propolis => 'Propolis',
            self::Pollen => 'Pollen',
            self::GeleeRoyale => 'Gelée royale',
            self::Essaims => 'Essaims',
        };
    }
}
