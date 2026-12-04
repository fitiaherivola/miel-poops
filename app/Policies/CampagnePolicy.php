<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Les campagnes sont consultables par le responsable et l'agent, gérées par le responsable.
 * Elles ne sont jamais supprimées : une campagne abandonnée est annulée.
 */
class CampagnePolicy extends BasePolicy
{
    public function delete(User $user, Model $ressource): bool
    {
        return false;
    }
}
