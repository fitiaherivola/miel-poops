<?php

namespace App\Enums;

enum StatutRuche: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case HorsService = 'hors_service';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Inactive => 'Inactive',
            self::HorsService => 'Hors service',
        };
    }
}
