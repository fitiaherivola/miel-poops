<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Règles communes aux ressources d'une exploitation :
 * - consultation : responsable et agent de la MÊME exploitation ;
 * - création / modification / suppression : responsable de la même exploitation ;
 * - l'administrateur n'a jamais accès aux données métier.
 */
abstract class BasePolicy
{
    protected function memeExploitation(User $user, Model $ressource): bool
    {
        return $user->exploitation_id !== null
            && (int) $user->exploitation_id === (int) $ressource->exploitation_id;
    }

    public function viewAny(User $user): bool
    {
        return $user->exploitation_id !== null
            && $user->hasRole(Role::Responsable, Role::Agent);
    }

    public function view(User $user, Model $ressource): bool
    {
        return $this->viewAny($user) && $this->memeExploitation($user, $ressource);
    }

    public function create(User $user): bool
    {
        return $user->exploitation_id !== null && $user->isResponsable();
    }

    public function update(User $user, Model $ressource): bool
    {
        return $user->isResponsable() && $this->memeExploitation($user, $ressource);
    }

    public function delete(User $user, Model $ressource): bool
    {
        return $this->update($user, $ressource);
    }
}
