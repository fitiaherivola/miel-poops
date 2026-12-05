<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Le responsable gère les agents de SON exploitation.
 * Le modèle User n'a pas de scope global : le filtrage est donc explicite ici.
 */
class EquipeController extends Controller
{
    public function index(Request $request): View
    {
        return view('equipe.index', [
            'membres' => User::where('exploitation_id', $request->user()->exploitation_id)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::defaults()],
        ]);

        $agent = new User($request->only(['name', 'email', 'password']));
        $agent->role = Role::Agent;
        $agent->exploitation_id = $request->user()->exploitation_id;
        $agent->actif = true;
        $agent->email_verified_at = now();
        $agent->save();

        return back()->with('status', 'Agent ajouté. Transmettez-lui son mot de passe provisoire.');
    }

    public function basculer(Request $request, User $agent): RedirectResponse
    {
        abort_unless(
            $agent->isAgent() && (int) $agent->exploitation_id === (int) $request->user()->exploitation_id,
            404,
        );

        $agent->actif = ! $agent->actif;
        $agent->save();

        if (! $agent->actif) {
            $agent->tokens()->delete();
        }

        return back()->with('status', $agent->actif ? 'Agent réactivé.' : 'Agent désactivé.');
    }
}
