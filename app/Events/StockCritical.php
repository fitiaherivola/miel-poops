<?php

namespace App\Events;

use App\Models\Produit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Déclenché (après validation de la transaction) quand la quantité d'un produit
 * passe sous son seuil minimum.
 */
class StockCritical
{
    use Dispatchable, SerializesModels;

    public function __construct(public readonly Produit $produit) {}
}
