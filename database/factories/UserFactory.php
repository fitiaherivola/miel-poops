<?php

namespace Database\Factories;

use App\Enums\Role;
use App\Models\Exploitation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'role' => Role::Agent,
            'actif' => true,
            'exploitation_id' => null,
        ];
    }

    public function administrateur(): static
    {
        return $this->state(fn () => [
            'role' => Role::Administrateur,
            'exploitation_id' => null,
        ]);
    }

    public function responsable(?Exploitation $exploitation = null): static
    {
        return $this->state(fn () => [
            'role' => Role::Responsable,
            'exploitation_id' => $exploitation?->id ?? Exploitation::factory(),
        ]);
    }

    public function agent(?Exploitation $exploitation = null): static
    {
        return $this->state(fn () => [
            'role' => Role::Agent,
            'exploitation_id' => $exploitation?->id ?? Exploitation::factory(),
        ]);
    }

    public function inactif(): static
    {
        return $this->state(fn () => ['actif' => false]);
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
