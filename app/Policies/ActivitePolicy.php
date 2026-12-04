<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Responsable et agent enregistrent et consultent les activités. Une activité génère des
 * mouvements de stock et des dépenses : elle n'est ni modifiable ni supprimable.
 */
class ActivitePolicy extends BasePolicy
{
    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Model $ressource): bool
    {
        return false;
    }

    public function delete(User $user, Model $ressource): bool
    {
        return false;
    }
}
