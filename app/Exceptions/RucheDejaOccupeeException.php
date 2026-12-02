<?php

namespace App\Exceptions;

use DomainException;

class RucheDejaOccupeeException extends DomainException
{
    public static function pourRuche(string $codeRuche): self
    {
        return new self("La ruche {$codeRuche} possède déjà une colonie active.");
    }

    public static function ruchePasActive(string $codeRuche): self
    {
        return new self("La ruche {$codeRuche} n'est pas active : impossible d'y installer une colonie.");
    }
}
