<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Consultation;
use App\Models\Diagnosis;
use Illuminate\Database\Seeder;

class DiagnosisDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        $consultation = Consultation::query()
            ->where('status', 'completed')
            ->whereNotNull('doctor_id')
            ->latest('consulted_at')
            ->first();

        if ($consultation === null) {
            return;
        }

        Diagnosis::query()->updateOrCreate(
            [
                'consultation_id' => $consultation->getKey(),
                'diagnosis_code' => 'Z00.0',
            ],
            [
                'patient_id' => $consultation->patient_id,
                'doctor_id' => $consultation->doctor_id,
                'diagnosis_description' => 'General medical examination without abnormal findings',
                'severity' => 'mild',
                'diagnosis_type' => 'confirmed',
                'notes' => 'Phase 7 demonstration diagnosis linked to the completed consultation.',
                'diagnosed_at' => $consultation->signed_at ?? $consultation->consulted_at,
            ],
        );
    }
}
