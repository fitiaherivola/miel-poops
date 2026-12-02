<?php

namespace App\Enums;

enum EtatColonie: string
{
    case Forte = 'forte';
    case Moyenne = 'moyenne';
    case Faible = 'faible';
    case Orpheline = 'orpheline';

    public function label(): string
    {
        return match ($this) {
            self::Forte => 'Forte',
            self::Moyenne => 'Moyenne',
            self::Faible => 'Faible',
            self::Orpheline => 'Orpheline',
        };
    }
}
