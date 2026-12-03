<?php

namespace App\Models;

use App\Enums\CategorieProduit;
use App\Enums\UniteProduit;
use App\Models\Concerns\BelongsToExploitation;
use Brick\Math\BigDecimal;
use Database\Factories\ProduitFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Produit extends Model
{
    /** @use HasFactory<ProduitFactory> */
    use BelongsToExploitation, HasFactory, SoftDeletes;

    protected $table = 'produits';

    /**
     * `quantite_disponible` n'est volontairement pas modifiable en masse :
     * seul le StockService la change, en créant un mouvement traçable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'nom',
        'categorie',
        'unite',
        'seuil_minimum',
        'prix_reference',
        'actif',
    ];

    protected function casts(): array
    {
        return [
            'categorie' => CategorieProduit::class,
            'unite' => UniteProduit::class,
            'seuil_minimum' => 'decimal:3',
            'quantite_disponible' => 'decimal:3',
            'prix_reference' => 'decimal:2',
            'actif' => 'boolean',
        ];
    }

    public function mouvements(): HasMany
    {
        return $this->hasMany(MouvementStock::class);
    }

    public function estSousSeuil(): bool
    {
        return BigDecimal::of((string) $this->quantite_disponible)
            ->isLessThan(BigDecimal::of((string) $this->seuil_minimum));
    }
}
