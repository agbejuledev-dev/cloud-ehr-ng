<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Diagnosis;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Diagnosis> */
class DiagnosisFactory extends Factory
{
    protected $model = Diagnosis::class;

    public function definition(): array
    {
        return [
            'consultation_id' => null,
            'patient_id' => Patient::factory(),
            'doctor_id' => User::factory(),
            'diagnosis_code' => fake()->optional()->bothify('A##.#'),
            'diagnosis_description' => fake()->sentence(),
            'severity' => fake()->randomElement(['mild', 'moderate', 'severe', 'critical']),
            'diagnosis_type' => fake()->randomElement(['provisional', 'differential', 'confirmed']),
            'notes' => fake()->optional()->paragraph(),
            'diagnosed_at' => now(),
        ];
    }
}
