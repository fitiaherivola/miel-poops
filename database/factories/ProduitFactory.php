<?php

namespace Database\Factories;

use App\Enums\CategorieProduit;
use App\Enums\UniteProduit;
use App\Models\Exploitation;
use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Produit>
 */
class ProduitFactory extends Factory
{
    protected $model = Produit::class;

    public function definition(): array
    {
        return [
            'exploitation_id' => Exploitation::factory(),
            'code' => 'PRD-'.fake()->unique()->numerify('####'),
            'nom' => ucfirst(fake()->unique()->word()),
            'categorie' => fake()->randomElement(CategorieProduit::cases()),
            'unite' => UniteProduit::Kg,
            'seuil_minimum' => '5.000',
            'quantite_disponible' => '20.000',
            'prix_reference' => '4500.00',
            'actif' => true,
        ];
    }
}
