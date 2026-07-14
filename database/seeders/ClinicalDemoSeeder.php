<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;

class ClinicalDemoSeeder extends Seeder
{
    public function run(): void
    {
        $doctor = User::query()->whereHas('roles', fn ($query) => $query->where('slug', 'doctor'))->first();
        $nurse = User::query()->whereHas('roles', fn ($query) => $query->where('slug', 'nurse'))->first();

        if ($doctor === null || $nurse === null) {
            return;
        }

        Patient::query()->oldest('id')->limit(2)->get()->each(function (Patient $patient) use ($doctor, $nurse): void {
            $patient->medicalHistories()->updateOrCreate(
                ['notes' => 'Phase 5 demonstration medical history.'],
                [
                    'recorded_by' => $doctor->getKey(),
                    'past_illness' => 'No previous hospital admission reported.',
                    'current_illness' => 'Routine clinical review.',
                    'family_history' => 'No significant hereditary condition reported.',
                    'allergies' => 'No known drug allergy.',
                    'smoking_status' => 'never',
                    'alcohol_use' => 'occasional',
                    'effective_from' => today(),
                    'is_current' => true,
                ],
            );

            $patient->vitalSigns()->firstOrCreate(
                ['notes' => 'Phase 5 demonstration baseline observations.'],
                [
                    'recorded_by' => $nurse->getKey(),
                    'systolic_bp' => 118,
                    'diastolic_bp' => 76,
                    'pulse_rate' => 72,
                    'respiratory_rate' => 18,
                    'temperature_celsius' => 36.7,
                    'oxygen_saturation' => 98,
                    'height_cm' => 170,
                    'weight_kg' => 68,
                    'bmi' => 23.53,
                    'pain_score' => 1,
                    'measured_at' => now()->subMinutes(20),
                ],
            );

            $patient->nursingNotes()->firstOrCreate(
                ['note' => 'Patient alert, comfortable and responding appropriately. Continue routine observation.'],
                [
                    'nurse_id' => $nurse->getKey(),
                    'note_type' => 'observation',
                    'observed_at' => now()->subMinutes(10),
                ],
            );
        });
    }
}
