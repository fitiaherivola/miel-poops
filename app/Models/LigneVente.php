<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Isolée à travers sa vente : toujours lue via $vente->lignes. */
class LigneVente extends Model
{
    protected $table = 'lignes_vente';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['quantite' => 'decimal:3', 'prix_unitaire' => 'decimal:2', 'montant' => 'decimal:2'];
    }

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class)->withTrashed();
    }
}
