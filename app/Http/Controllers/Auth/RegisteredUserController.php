<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Role;
use App\Enums\StatutExploitation;
use App\Enums\TypeExploitation;
use App\Http\Controllers\Controller;
use App\Models\Exploitation;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'exploitation_nom' => ['required', 'string', 'max:120'],
            'localisation' => ['required', 'string', 'max:120'],
            'type' => ['required', Rule::enum(TypeExploitation::class)],
        ]);

        // Inscription SaaS : l'exploitation et son responsable sont créés ensemble, ou pas du tout.
        $user = DB::transaction(function () use ($request) {
            $exploitation = Exploitation::create([
                'code' => Exploitation::nouveauCode(),
                'nom' => $request->exploitation_nom,
                'localisation' => $request->localisation,
                'type' => $request->type,
                'statut' => StatutExploitation::Active,
            ]);

            $user = new User([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);
            // Rôle et rattachement fixés côté serveur, jamais lus dans la requête.
            $user->role = Role::Responsable;
            $user->exploitation_id = $exploitation->id;
            $user->actif = true;
            $user->save();

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
