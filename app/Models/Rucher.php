<?php

namespace App\Models;

use App\Enums\EtatRucher;
use App\Models\Concerns\BelongsToExploitation;
use Database\Factories\RucherFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rucher extends Model
{
    /** @use HasFactory<RucherFactory> */
    use BelongsToExploitation, HasFactory, SoftDeletes;

    protected $table = 'ruchers';

    protected $fillable = [
        'code',
        'nom',
        'localisation',
        'latitude',
        'longitude',
        'capacite_max',
        'type_site',
        'etat',
        'date_installation',
        'observations',
    ];

    protected function casts(): array
    {
        return [
            'etat' => EtatRucher::class,
            'capacite_max' => 'integer',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'date_installation' => 'date',
        ];
    }

    public function ruches(): HasMany
    {
        return $this->hasMany(Ruche::class);
    }
}
