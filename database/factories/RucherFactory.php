<?php

namespace Database\Factories;

use App\Enums\EtatRucher;
use App\Models\Exploitation;
use App\Models\Rucher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Rucher>
 */
class RucherFactory extends Factory
{
    protected $model = Rucher::class;

    public function definition(): array
    {
        return [
            'exploitation_id' => Exploitation::factory(),
            'code' => 'RCH-'.fake()->unique()->numerify('###'),
            'nom' => 'Rucher '.fake()->unique()->city(),
            'localisation' => fake()->randomElement(['Antsirabe', 'Fianarantsoa', 'Ambositra', 'Betafo']),
            'latitude' => fake()->latitude(-25, -12),
            'longitude' => fake()->longitude(43, 50),
            'capacite_max' => fake()->numberBetween(5, 40),
            'type_site' => fake()->randomElement(['forêt', 'verger', 'prairie', 'eucalyptus']),
            'etat' => EtatRucher::Actif,
            'date_installation' => fake()->dateTimeBetween('-3 years', '-1 month'),
        ];
    }
}
