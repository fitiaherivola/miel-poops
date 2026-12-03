<?php

namespace App\Models;

use App\Enums\TypeActivite;
use App\Models\Concerns\BelongsToExploitation;
use Database\Factories\ActiviteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activite extends Model
{
    /** @use HasFactory<ActiviteFactory> */
    use BelongsToExploitation, HasFactory;

    protected $table = 'activites';

    /**
     * Les rattachements (campagne, rucher, ruche, colonie) et l'utilisateur sont affectés
     * par l'ActiviteService, après contrôle de cohérence.
     *
     * @var list<string>
     */
    protected $fillable = [
        'type',
        'date_activite',
        'description',
        'etat_constate',
        'cout',
    ];

    protected function casts(): array
    {
        return [
            'type' => TypeActivite::class,
            'date_activite' => 'date',
            'cout' => 'decimal:2',
        ];
    }

    public function campagne(): BelongsTo
    {
        return $this->belongsTo(Campagne::class);
    }

    public function rucher(): BelongsTo
    {
        return $this->belongsTo(Rucher::class);
    }

    public function ruche(): BelongsTo
    {
        return $this->belongsTo(Ruche::class);
    }

    public function colonie(): BelongsTo
    {
        return $this->belongsTo(Colonie::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function mouvements(): HasMany
    {
        return $this->hasMany(MouvementStock::class);
    }
}
