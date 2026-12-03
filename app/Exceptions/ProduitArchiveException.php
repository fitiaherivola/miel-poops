<?php

namespace App\Exceptions;

use App\Models\Produit;
use DomainException;

class ProduitArchiveException extends DomainException
{
    public static function pour(Produit $produit): self
    {
        return new self("Le produit « {$produit->nom} » est archivé : aucun mouvement n'est possible.");
    }
}
