<?php

declare(strict_types=1);

namespace App\Services\Diagnosis;

use App\Models\Consultation;
use App\Models\Diagnosis;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

final class DiagnosisService
{
    /** @param array<string, mixed> $data */
    public function create(Patient $patient, Consultation $consultation, array $data, User $actor): Diagnosis
    {
        return DB::transaction(function () use ($patient, $consultation, $data, $actor): Diagnosis {
            return $consultation->diagnoses()->create([
                ...Arr::only($data, [
                    'diagnosis_code',
                    'diagnosis_description',
                    'severity',
                    'diagnosis_type',
                    'notes',
                    'diagnosed_at',
                ]),
                'patient_id' => $patient->getKey(),
                'doctor_id' => $consultation->doctor_id ?? $actor->getKey(),
                'diagnosed_at' => $data['diagnosed_at'] ?? now(),
            ]);
        });
    }

    /** @param array<string, mixed> $data */
    public function update(Diagnosis $diagnosis, array $data): Diagnosis
    {
        $diagnosis->fill(Arr::only($data, [
            'diagnosis_code',
            'diagnosis_description',
            'severity',
            'diagnosis_type',
            'notes',
            'diagnosed_at',
        ]))->save();

        return $diagnosis->refresh();
    }
}
