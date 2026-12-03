<?php

namespace Database\Factories;

use App\Enums\TypeActivite;
use App\Models\Activite;
use App\Models\Exploitation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Activite>
 */
class ActiviteFactory extends Factory
{
    protected $model = Activite::class;

    public function definition(): array
    {
        return [
            'exploitation_id' => Exploitation::factory(),
            'user_id' => fn (array $attributes) => User::factory()
                ->responsable(Exploitation::findOrFail($attributes['exploitation_id']))
                ->create()
                ->id,
            'type' => TypeActivite::InspectionRuche,
            'date_activite' => now()->toDateString(),
            'description' => fake()->sentence(),
        ];
    }
}
