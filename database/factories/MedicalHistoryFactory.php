<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\MedicalHistory;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<MedicalHistory> */
class MedicalHistoryFactory extends Factory
{
    protected $model = MedicalHistory::class;

    public function definition(): array
    {
        return [
            'patient_id' => Patient::factory(),
            'recorded_by' => User::factory(),
            'past_illness' => fake()->optional()->paragraph(),
            'current_illness' => fake()->optional()->paragraph(),
            'family_history' => fake()->optional()->paragraph(),
            'allergies' => fake()->optional()->sentence(),
            'operations' => fake()->optional()->sentence(),
            'immunization' => fake()->optional()->sentence(),
            'blood_pressure_history' => fake()->optional()->sentence(),
            'lifestyle' => fake()->optional()->paragraph(),
            'smoking_status' => fake()->randomElement(['never', 'former', 'current']),
            'alcohol_use' => fake()->randomElement(['none', 'occasional', 'regular']),
            'drug_history' => fake()->optional()->paragraph(),
            'effective_from' => now()->toDateString(),
            'is_current' => true,
        ];
    }
}
