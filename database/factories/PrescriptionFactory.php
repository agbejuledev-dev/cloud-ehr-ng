<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Consultation;
use App\Models\Drug;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Prescription> */
class PrescriptionFactory extends Factory
{
    protected $model = Prescription::class;

    public function definition(): array
    {
        return [
            'prescription_number' => 'RX-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
            'patient_id' => Patient::factory(),
            'consultation_id' => Consultation::factory(),
            'doctor_id' => User::factory(),
            'drug_id' => Drug::factory(),
            'drug_name' => 'Paracetamol 500 mg (Tablet)',
            'dosage' => '1 tablet',
            'frequency' => 'Twice daily',
            'duration' => '5 days',
            'instructions' => 'Take after meals.',
            'quantity' => 10,
            'status' => 'pending',
            'prescribed_at' => now(),
            'dispensed_by' => null,
            'dispensed_at' => null,
            'dispensing_notes' => null,
        ];
    }
}
