<?php

namespace App\Models;

use App\Enums\StatutCampagne;
use App\Enums\TypeProduction;
use App\Models\Concerns\BelongsToExploitation;
use Database\Factories\CampagneFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campagne extends Model
{
    /** @use HasFactory<CampagneFactory> */
    use BelongsToExploitation, HasFactory;

    protected $table = 'campagnes';

    /**
     * Le statut et la date de fin réelle ne sont modifiés que par le CampagneService
     * (transitions contrôlées).
     *
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'nom',
        'type_production',
        'date_debut',
        'date_fin_prevue',
        'observations',
    ];

    protected function casts(): array
    {
        return [
            'type_production' => TypeProduction::class,
            'statut' => StatutCampagne::class,
            'date_debut' => 'date',
            'date_fin_prevue' => 'date',
            'date_fin_reelle' => 'date',
        ];
    }

    public function rucher(): BelongsTo
    {
        return $this->belongsTo(Rucher::class);
    }

    public function activites(): HasMany
    {
        return $this->hasMany(Activite::class);
    }

    public function operations(): HasMany
    {
        return $this->hasMany(OperationFinanciere::class);
    }
}
