<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Exploitation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/** Gestion des comptes, réservée à l'administrateur (middleware role:administrateur). */
class UtilisateurController extends Controller
{
    public function index(): View
    {
        return view('admin.utilisateurs', [
            'utilisateurs' => User::with('exploitation')->orderBy('name')->paginate(20),
            'exploitations' => Exploitation::orderBy('nom')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::defaults()],
            'role' => ['required', Rule::enum(Role::class)],
            'exploitation_id' => [
                'nullable', 'required_unless:role,'.Role::Administrateur->value,
                Rule::exists('exploitations', 'id')->whereNull('deleted_at'),
            ],
        ], ['exploitation_id.required_unless' => 'Choisissez l\'exploitation de ce compte.']);

        $user = new User($request->only(['name', 'email', 'password']));
        $user->role = Role::from($donnees['role']);
        $user->exploitation_id = $user->role === Role::Administrateur ? null : $donnees['exploitation_id'];
        $user->actif = true;
        $user->email_verified_at = now();
        $user->save();

        return back()->with('status', 'Compte créé.');
    }

    public function basculer(Request $request, User $utilisateur): RedirectResponse
    {
        if ($utilisateur->is($request->user())) {
            return back()->with('erreur', 'Vous ne pouvez pas désactiver votre propre compte.');
        }

        $utilisateur->actif = ! $utilisateur->actif;
        $utilisateur->save();

        // Un compte désactivé perd aussi ses jetons d'API.
        if (! $utilisateur->actif) {
            $utilisateur->tokens()->delete();
        }

        return back()->with('status', $utilisateur->actif ? 'Compte réactivé.' : 'Compte désactivé.');
    }
}
