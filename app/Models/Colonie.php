<?php

namespace App\Models;

use App\Enums\EtatColonie;
use App\Enums\StatutColonie;
use App\Models\Concerns\BelongsToExploitation;
use Database\Factories\ColonieFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Colonie extends Model
{
    /** @use HasFactory<ColonieFactory> */
    use BelongsToExploitation, HasFactory, SoftDeletes;

    protected $table = 'colonies';

    protected $fillable = [
        'identifiant',
        'date_installation',
        'etat',
        'niveau_developpement',
        'reine_annee',
        'reine_origine',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'etat' => EtatColonie::class,
            'statut' => StatutColonie::class,
            'date_installation' => 'date',
            'niveau_developpement' => 'integer',
            'reine_annee' => 'integer',
        ];
    }

    public function ruche(): BelongsTo
    {
        return $this->belongsTo(Ruche::class);
    }
}
