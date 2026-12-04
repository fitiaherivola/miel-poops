<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/** Responsable et agent saisissent les récoltes ; elles alimentent le stock et ne se modifient pas. */
class RecoltePolicy extends BasePolicy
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
