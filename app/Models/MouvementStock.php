<?php

namespace App\Models;

use App\Enums\OrigineMouvement;
use App\Enums\TypeMouvement;
use App\Models\Concerns\BelongsToExploitation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/**
 * Mouvement de stock : immuable. Une erreur se corrige par un ajustement, jamais par une modification.
 */
class MouvementStock extends Model
{
    use BelongsToExploitation;

    protected $table = 'mouvements_stock';

    protected $guarded = [];

    protected static function booted(): void
    {
        static::updating(function () {
            throw new LogicException('Un mouvement de stock est immuable : corrigez-le par un ajustement.');
        });

        static::deleting(function () {
            throw new LogicException('Un mouvement de stock ne peut pas être supprimé : corrigez-le par un ajustement.');
        });
    }

    protected function casts(): array
    {
        return [
            'type' => TypeMouvement::class,
            'origine' => OrigineMouvement::class,
            'quantite' => 'decimal:3',
            'quantite_avant' => 'decimal:3',
            'quantite_apres' => 'decimal:3',
            'date_mouvement' => 'datetime',
        ];
    }

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class)->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function activite(): BelongsTo
    {
        return $this->belongsTo(Activite::class);
    }

    public function campagne(): BelongsTo
    {
        return $this->belongsTo(Campagne::class);
    }
}
