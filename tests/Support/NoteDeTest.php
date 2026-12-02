<?php

namespace Tests\Support;

use App\Models\Concerns\BelongsToExploitation;
use Illuminate\Database\Eloquent\Model;

/**
 * Modèle factice servant uniquement à tester le trait BelongsToExploitation
 * avant l'existence des vrais modèles métier (Rucher, Ruche...).
 */
class NoteDeTest extends Model
{
    use BelongsToExploitation;

    protected $table = 'notes_de_test';

    protected $guarded = [];
}
