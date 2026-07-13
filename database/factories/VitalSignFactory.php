<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Patient;
use App\Models\User;
use App\Models\VitalSign;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<VitalSign> */
class VitalSignFactory extends Factory
{
    protected $model = VitalSign::class;

    public function definition(): array
    {
        $height = fake()->randomFloat(2, 145, 195);
        $weight = fake()->randomFloat(2, 45, 120);

        return [
            'patient_id' => Patient::factory(),
            'recorded_by' => User::factory(),
            'systolic_bp' => fake()->numberBetween(95, 160),
            'diastolic_bp' => fake()->numberBetween(60, 100),
            'pulse_rate' => fake()->numberBetween(55, 110),
            'respiratory_rate' => fake()->numberBetween(12, 24),
            'temperature_celsius' => fake()->randomFloat(1, 35.8, 38.5),
            'oxygen_saturation' => fake()->numberBetween(92, 100),
            'height_cm' => $height,
            'weight_kg' => $weight,
            'bmi' => round($weight / (($height / 100) ** 2), 2),
            'pain_score' => fake()->numberBetween(0, 10),
            'measured_at' => now(),
        ];
    }
}
