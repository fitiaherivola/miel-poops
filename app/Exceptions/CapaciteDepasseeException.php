<?php

namespace App\Exceptions;

use DomainException;

class CapaciteDepasseeException extends DomainException
{
    public static function pourRucher(string $nomRucher, int $capacite): self
    {
        return new self("Le rucher « {$nomRucher} » a atteint sa capacité maximale ({$capacite} ruches).");
    }

    public static function pourExploitation(int $capacite): self
    {
        return new self("L'exploitation a atteint sa capacité maximale ({$capacite} ruches).");
    }
}
