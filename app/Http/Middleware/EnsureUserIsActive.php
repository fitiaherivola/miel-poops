<?php

namespace App\Http\Middleware;

use App\Enums\StatutExploitation;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Déconnecte un compte désactivé ou dont l'exploitation n'est plus active.
 */
class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        $motif = match (true) {
            ! $user => null,
            ! $user->actif => 'Votre compte a été désactivé. Contactez votre administrateur.',
            $user->exploitation_id !== null && $user->exploitation?->statut !== StatutExploitation::Active
                => 'Votre exploitation est suspendue. Contactez l\'administrateur.',
            default => null,
        };

        if ($motif !== null) {
            // API : pas de session, on refuse simplement la requête.
            if ($request->is('api/*')) {
                return response()->json(['message' => $motif], 403);
            }

            Auth::guard('web')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['email' => $motif]);
        }

        return $next($request);
    }
}
