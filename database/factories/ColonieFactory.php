<?php

namespace Database\Factories;

use App\Enums\EtatColonie;
use App\Enums\StatutColonie;
use App\Models\Colonie;
use App\Models\Ruche;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Colonie>
 */
class ColonieFactory extends Factory
{
    protected $model = Colonie::class;

    public function definition(): array
    {
        return [
            'ruche_id' => Ruche::factory(),
            'exploitation_id' => fn (array $attributes) => Ruche::withoutGlobalScopes()
                ->findOrFail($attributes['ruche_id'])
                ->exploitation_id,
            'identifiant' => 'COL-'.fake()->unique()->numerify('#####'),
            'date_installation' => fake()->dateTimeBetween('-1 year', '-1 week'),
            'etat' => fake()->randomElement(EtatColonie::cases()),
            'niveau_developpement' => fake()->numberBetween(1, 5),
            'reine_annee' => fake()->numberBetween(2023, 2026),
            'reine_origine' => fake()->randomElement(['élevage local', 'essaim capturé', 'achat']),
            'statut' => StatutColonie::Active,
        ];
    }
}
