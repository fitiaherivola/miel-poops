<?php

namespace App\Models;

use App\Enums\CategorieOperation;
use App\Enums\TypeOperation;
use App\Models\Concerns\BelongsToExploitation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OperationFinanciere extends Model
{
    use BelongsToExploitation;

    protected $table = 'operations_financieres';

    /** Créée uniquement via le FinanceService (calculs et rattachements centralisés). */
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'type' => TypeOperation::class,
            'categorie' => CategorieOperation::class,
            'montant' => 'decimal:2',
            'date_operation' => 'date',
        ];
    }

    public function campagne(): BelongsTo
    {
        return $this->belongsTo(Campagne::class);
    }

    public function activite(): BelongsTo
    {
        return $this->belongsTo(Activite::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
