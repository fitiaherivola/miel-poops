<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/** Les clients et les ventes touchent aux finances : réservés au responsable. */
class ClientPolicy extends BasePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->exploitation_id !== null && $user->isResponsable();
    }

    public function delete(User $user, Model $ressource): bool
    {
        return false;
    }
}
