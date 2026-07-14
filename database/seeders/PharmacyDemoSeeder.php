<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Consultation;
use App\Models\Drug;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Database\Seeder;

class PharmacyDemoSeeder extends Seeder
{
    public function run(): void
    {
        $consultation = Consultation::query()->with('patient')->latest('consulted_at')->first();
        $doctor = User::query()->whereHas('roles', fn ($query) => $query->where('slug', 'doctor'))->first();
        $pharmacist = User::query()->whereHas('roles', fn ($query) => $query->where('slug', 'pharmacist'))->first();
        $paracetamol = Drug::query()->where('generic_name', 'Paracetamol')->first();
        $amoxicillin = Drug::query()->where('generic_name', 'Amoxicillin')->first();

        if (! $consultation || ! $consultation->patient || ! $doctor || ! $paracetamol || ! $amoxicillin) {
            return;
        }

        Prescription::query()->updateOrCreate(
            ['prescription_number' => 'RX-DEMO-PENDING'],
            [
                'patient_id' => $consultation->patient_id,
                'consultation_id' => $consultation->getKey(),
                'doctor_id' => $consultation->doctor_id ?? $doctor->getKey(),
                'drug_id' => $paracetamol->getKey(),
                'drug_name' => $paracetamol->display_name,
                'dosage' => '1 tablet',
                'frequency' => 'Three times daily',
                'duration' => '3 days',
                'instructions' => 'Take after meals with water.',
                'quantity' => 9,
                'status' => 'pending',
                'prescribed_at' => now()->subMinutes(45),
                'dispensed_by' => null,
                'dispensed_at' => null,
                'dispensing_notes' => null,
            ],
        );

        Prescription::query()->updateOrCreate(
            ['prescription_number' => 'RX-DEMO-DISPENSED'],
            [
                'patient_id' => $consultation->patient_id,
                'consultation_id' => $consultation->getKey(),
                'doctor_id' => $consultation->doctor_id ?? $doctor->getKey(),
                'drug_id' => $amoxicillin->getKey(),
                'drug_name' => $amoxicillin->display_name,
                'dosage' => '1 capsule',
                'frequency' => 'Three times daily',
                'duration' => '5 days',
                'instructions' => 'Complete the full course.',
                'quantity' => 15,
                'status' => $pharmacist ? 'dispensed' : 'pending',
                'prescribed_at' => now()->subDay(),
                'dispensed_by' => $pharmacist?->getKey(),
                'dispensed_at' => $pharmacist ? now()->subHours(20) : null,
                'dispensing_notes' => $pharmacist ? 'Patient counselled to complete the antibiotic course.' : null,
            ],
        );
    }
}
