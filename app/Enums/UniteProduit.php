<?php

namespace App\Enums;

enum UniteProduit: string
{
    case Kg = 'kg';
    case Litre = 'litre';
    case Piece = 'piece';

    public function label(): string
    {
        return match ($this) {
            self::Kg => 'kg',
            self::Litre => 'litre',
            self::Piece => 'pièce',
        };
    }
}
