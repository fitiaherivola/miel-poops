<?php

namespace App\Exceptions;

use App\Models\Produit;
use DomainException;

class StockInsuffisantException extends DomainException
{
    public static function pour(Produit $produit, string $demandee): self
    {
        return new self(sprintf(
            'Stock insuffisant pour « %s » : %s %s disponible(s), %s demandé(s).',
            $produit->nom,
            $produit->quantite_disponible,
            $produit->unite->label(),
            $demandee,
        ));
    }
}
