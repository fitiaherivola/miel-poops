<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Les mouvements de stock sont consultables par le responsable et l'agent,
 * créés par le responsable uniquement (les agents consomment via les activités),
 * et ne sont jamais modifiables ni supprimables : une erreur se corrige par un ajustement.
 */
class MouvementStockPolicy extends BasePolicy
{
    public function update(User $user, Model $ressource): bool
    {
        return false;
    }

    public function delete(User $user, Model $ressource): bool
    {
        return false;
    }
}
