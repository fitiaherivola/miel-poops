<?php

namespace App\Models;

use App\Models\Concerns\BelongsToExploitation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use BelongsToExploitation;

    protected $fillable = ['nom', 'telephone', 'email', 'adresse'];

    public function ventes(): HasMany
    {
        return $this->hasMany(Vente::class);
    }
}
