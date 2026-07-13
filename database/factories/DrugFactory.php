<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Drug;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Drug> */
class DrugFactory extends Factory
{
    protected $model = Drug::class;

    public function definition(): array
    {
        return [
            'generic_name' => fake()->randomElement(['Paracetamol', 'Amoxicillin', 'Metformin', 'Amlodipine', 'Artemether/Lumefantrine']),
            'brand_name' => fake()->optional()->company(),
            'strength' => fake()->randomElement(['500 mg', '250 mg', '5 mg', '20/120 mg']),
            'dosage_form' => fake()->randomElement(['tablet', 'capsule', 'syrup', 'injection']),
            'route' => fake()->randomElement(['oral', 'intravenous', 'intramuscular']),
            'stock_quantity' => fake()->numberBetween(0, 500),
            'reorder_level' => 50,
            'unit' => 'unit',
            'expiry_date' => fake()->dateTimeBetween('+6 months', '+3 years'),
            'status' => 'active',
        ];
    }
}
