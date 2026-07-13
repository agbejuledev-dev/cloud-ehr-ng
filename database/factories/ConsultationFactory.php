<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Consultation;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Consultation> */
class ConsultationFactory extends Factory
{
    protected $model = Consultation::class;

    public function definition(): array
    {
        return [
            'patient_id' => Patient::factory(),
            'doctor_id' => User::factory(),
            'symptoms' => fake()->sentence(),
            'chief_complaint' => fake()->sentence(),
            'clinical_notes' => fake()->paragraph(),
            'treatment_plan' => fake()->paragraph(),
            'follow_up_date' => fake()->optional()->dateTimeBetween('+1 week', '+2 months'),
            'status' => 'completed',
            'consulted_at' => now(),
            'signed_at' => now(),
        ];
    }
}
