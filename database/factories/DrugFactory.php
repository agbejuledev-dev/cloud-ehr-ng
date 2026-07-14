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
            'dosage_form' => fake()->randomElement(['Tablet', 'Capsule', 'Syrup', 'Injection']),
            'route' => fake()->randomElement(['Oral', 'Intravenous', 'Intramuscular']),
            'manufacturer' => fake()->optional()->company(),
            'stock_quantity' => fake()->numberBetween(40, 500),
            'reorder_level' => 25,
            'unit' => fake()->randomElement(['tablet', 'capsule', 'bottle', 'vial']),
            'batch_number' => strtoupper(fake()->bothify('BN-####-??')),
            'expiry_date' => fake()->dateTimeBetween('+6 months', '+3 years'),
            'status' => 'active',
        ];
    }
}
