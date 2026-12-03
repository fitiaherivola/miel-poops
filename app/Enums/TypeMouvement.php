<?php

namespace App\Enums;

enum TypeMouvement: string
{
    case StockInitial = 'stock_initial';
    case Entree = 'entree';
    case Sortie = 'sortie';
    case Consommation = 'consommation';
    case Ajustement = 'ajustement';

    public function label(): string
    {
        return match ($this) {
            self::StockInitial => 'Stock initial',
            self::Entree => 'Entrée',
            self::Sortie => 'Sortie',
            self::Consommation => 'Consommation',
            self::Ajustement => 'Ajustement',
        };
    }
}
