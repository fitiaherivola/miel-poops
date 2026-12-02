<?php

namespace Database\Factories;

use App\Enums\StatutRuche;
use App\Enums\TypeRuche;
use App\Models\Ruche;
use App\Models\Rucher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ruche>
 */
class RucheFactory extends Factory
{
    protected $model = Ruche::class;

    public function definition(): array
    {
        return [
            'rucher_id' => Rucher::factory(),
            // L'exploitation est toujours celle du rucher (cohérence des données).
            'exploitation_id' => fn (array $attributes) => Rucher::withoutGlobalScopes()
                ->findOrFail($attributes['rucher_id'])
                ->exploitation_id,
            'code' => 'RU-'.fake()->unique()->numerify('####'),
            'type' => fake()->randomElement(TypeRuche::cases()),
            'date_installation' => fake()->dateTimeBetween('-2 years', '-1 month'),
            'statut' => StatutRuche::Active,
        ];
    }
}
