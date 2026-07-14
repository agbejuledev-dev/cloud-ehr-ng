<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Consultation;
use App\Models\LaboratoryTest;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<LaboratoryTest> */
class LaboratoryTestFactory extends Factory
{
    protected $model = LaboratoryTest::class;

    public function definition(): array
    {
        return [
            'request_number' => 'LAB-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
            'patient_id' => Patient::factory(),
            'consultation_id' => null,
            'requested_by' => User::factory(),
            'assigned_to' => null,
            'test_code' => fake()->randomElement(['FBC', 'MP', 'RBS', 'LFT', 'UEC']),
            'test_name' => fake()->randomElement(['Full Blood Count', 'Malaria Parasite', 'Random Blood Sugar', 'Liver Function Test']),
            'specimen_type' => fake()->randomElement(['blood', 'urine', 'stool']),
            'priority' => fake()->randomElement(['routine', 'urgent']),
            'clinical_indication' => fake()->sentence(),
            'status' => 'requested',
            'requested_at' => now(),
        ];
    }

    public function forConsultation(Consultation $consultation): static
    {
        return $this->state(fn (): array => [
            'patient_id' => $consultation->patient_id,
            'consultation_id' => $consultation->getKey(),
            'requested_by' => $consultation->doctor_id,
        ]);
    }
}
