<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Consultation;
use App\Models\LaboratoryResult;
use App\Models\LaboratoryTest;
use App\Models\User;
use Illuminate\Database\Seeder;

class LaboratoryDemoSeeder extends Seeder
{
    public function run(): void
    {
        $consultation = Consultation::query()->with('patient')->latest('consulted_at')->first();
        $doctor = User::query()->whereHas('roles', fn ($query) => $query->where('slug', 'doctor'))->first();
        $scientist = User::query()->whereHas('roles', fn ($query) => $query->where('slug', 'laboratory_scientist'))->first();

        if (! $consultation?->patient || ! $doctor) {
            return;
        }

        $pending = LaboratoryTest::query()->updateOrCreate(
            ['request_number' => 'LAB-DEMO-PENDING'],
            [
                'patient_id' => $consultation->patient_id,
                'consultation_id' => $consultation->getKey(),
                'requested_by' => $consultation->doctor_id ?? $doctor->getKey(),
                'assigned_to' => null,
                'test_code' => 'FBC',
                'test_name' => 'Full Blood Count',
                'specimen_type' => 'blood',
                'priority' => 'urgent',
                'clinical_indication' => 'Persistent fever, fatigue and pallor.',
                'status' => 'requested',
                'requested_at' => now()->subMinutes(40),
                'notes' => 'Please prioritise collection.',
            ],
        );

        $completed = LaboratoryTest::query()->updateOrCreate(
            ['request_number' => 'LAB-DEMO-COMPLETE'],
            [
                'patient_id' => $consultation->patient_id,
                'consultation_id' => $consultation->getKey(),
                'requested_by' => $consultation->doctor_id ?? $doctor->getKey(),
                'assigned_to' => $scientist?->getKey(),
                'test_code' => 'RBS',
                'test_name' => 'Random Blood Sugar',
                'specimen_type' => 'blood',
                'priority' => 'routine',
                'clinical_indication' => 'Screening during consultation.',
                'status' => $scientist ? 'completed' : 'requested',
                'requested_at' => now()->subDay(),
                'sample_collected_at' => $scientist ? now()->subHours(22) : null,
                'completed_at' => $scientist ? now()->subHours(21) : null,
            ],
        );

        if ($scientist) {
            LaboratoryResult::query()->updateOrCreate(
                ['laboratory_test_id' => $completed->getKey()],
                [
                    'result_summary' => 'Random blood glucose is within the expected range.',
                    'result_data' => [['parameter' => 'Glucose', 'value' => '102', 'unit' => 'mg/dL', 'reference' => '70–140 mg/dL']],
                    'reference_range' => '70–140 mg/dL for random blood glucose.',
                    'interpretation' => 'No biochemical evidence of hyperglycaemia in this sample.',
                    'entered_by' => $scientist->getKey(),
                    'verified_by' => $scientist->getKey(),
                    'status' => 'verified',
                    'result_date' => now()->subHours(21),
                    'verified_at' => now()->subHours(21),
                ],
            );
        }

        $pending->touch();
    }
}
