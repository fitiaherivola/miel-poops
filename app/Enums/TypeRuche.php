<?php

namespace App\Enums;

enum TypeRuche: string
{
    case Langstroth = 'langstroth';
    case Dadant = 'dadant';
    case Warre = 'warre';
    case Kenyane = 'kenyane';
    case Traditionnelle = 'traditionnelle';

    public function label(): string
    {
        return match ($this) {
            self::Langstroth => 'Langstroth',
            self::Dadant => 'Dadant',
            self::Warre => 'Warré',
            self::Kenyane => 'Kényane',
            self::Traditionnelle => 'Traditionnelle',
        };
    }
}
