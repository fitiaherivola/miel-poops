<?php

namespace Database\Factories;

use App\Enums\StatutCampagne;
use App\Enums\TypeProduction;
use App\Models\Campagne;
use App\Models\Rucher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Campagne>
 */
class CampagneFactory extends Factory
{
    protected $model = Campagne::class;

    public function definition(): array
    {
        return [
            'rucher_id' => Rucher::factory(),
            'exploitation_id' => fn (array $attributes) => Rucher::withoutGlobalScopes()
                ->findOrFail($attributes['rucher_id'])
                ->exploitation_id,
            'code' => 'CAMP-'.fake()->unique()->numerify('####'),
            'nom' => 'Campagne '.fake()->unique()->word(),
            'type_production' => TypeProduction::Miel,
            'date_debut' => now()->subMonth()->toDateString(),
            'date_fin_prevue' => now()->addMonths(2)->toDateString(),
            'statut' => StatutCampagne::EnCours,
        ];
    }
}
