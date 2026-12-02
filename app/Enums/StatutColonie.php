<?php

namespace App\Enums;

enum StatutColonie: string
{
    case Active = 'active';
    case Essaimee = 'essaimee';
    case Morte = 'morte';
    case Fusionnee = 'fusionnee';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Essaimee => 'Essaimée',
            self::Morte => 'Morte',
            self::Fusionnee => 'Fusionnée',
        };
    }
}
