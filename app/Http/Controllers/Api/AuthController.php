<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /** Échange un e-mail et un mot de passe contre un jeton d'accès. */
    public function login(Request $request): JsonResponse
    {
        $donnees = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'appareil' => ['nullable', 'string', 'max:60'],
        ]);

        $user = User::where('email', $donnees['email'])->first();

        if (! $user || ! Hash::check($donnees['password'], $user->password) || ! $user->actif) {
            throw ValidationException::withMessages(['email' => 'Identifiants invalides ou compte désactivé.']);
        }

        return response()->json([
            'token' => $user->createToken($donnees['appareil'] ?? 'api', ['*'], now()->addDays(30))->plainTextToken,
            'utilisateur' => $this->profil($user),
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json($this->profil($request->user()));
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Déconnecté.']);
    }

    private function profil(User $user): array
    {
        return $user->only(['id', 'name', 'email', 'exploitation_id']) + ['role' => $user->role->value];
    }
}
