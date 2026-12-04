<?php

namespace App\Models;

use App\Models\Concerns\BelongsToExploitation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Les rattachements sont affectés par le RecolteService, après contrôle. */
class Recolte extends Model
{
    use BelongsToExploitation;

    protected $table = 'recoltes';

    protected $fillable = ['date_recolte', 'quantite', 'observations'];

    protected function casts(): array
    {
        return ['date_recolte' => 'date', 'quantite' => 'decimal:3'];
    }

    public function campagne(): BelongsTo
    {
        return $this->belongsTo(Campagne::class);
    }

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class)->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
