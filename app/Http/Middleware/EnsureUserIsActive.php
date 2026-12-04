<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Déconnecte immédiatement un compte désactivé par l'administrateur.
 */
class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->actif) {
            // API : pas de session, on refuse simplement la requête.
            if ($request->is('api/*')) {
                return response()->json(['message' => 'Compte désactivé.'], 403);
            }

            Auth::guard('web')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Votre compte a été désactivé. Contactez votre administrateur.']);
        }

        return $next($request);
    }
}
