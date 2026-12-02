<?php

namespace App\Models;

use App\Enums\StatutColonie;
use App\Enums\StatutRuche;
use App\Enums\TypeRuche;
use App\Models\Concerns\BelongsToExploitation;
use Database\Factories\RucheFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ruche extends Model
{
    /** @use HasFactory<RucheFactory> */
    use BelongsToExploitation, HasFactory, SoftDeletes;

    protected $table = 'ruches';

    protected $fillable = [
        'code',
        'nom',
        'type',
        'date_installation',
        'etat_general',
        'statut',
        'observations',
    ];

    protected function casts(): array
    {
        return [
            'type' => TypeRuche::class,
            'statut' => StatutRuche::class,
            'date_installation' => 'date',
        ];
    }

    public function rucher(): BelongsTo
    {
        return $this->belongsTo(Rucher::class);
    }

    /** Historique complet des colonies de la ruche. */
    public function colonies(): HasMany
    {
        return $this->hasMany(Colonie::class);
    }

    /** Colonie actuellement installée (une seule à la fois). */
    public function colonieActive(): HasOne
    {
        return $this->hasOne(Colonie::class)->where('statut', StatutColonie::Active->value);
    }
}
