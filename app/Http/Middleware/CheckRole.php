<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restreint l'accès à un groupe de routes selon le rôle : ->middleware('role:responsable,agent').
 */
class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(401);
        }

        $autorises = array_map(fn (string $role) => Role::from($role), $roles);

        if (! $user->hasRole(...$autorises)) {
            abort(403, 'Accès refusé pour votre rôle.');
        }

        return $next($request);
    }
}
