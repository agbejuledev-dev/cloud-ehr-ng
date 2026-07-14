<?php

declare(strict_types=1);

namespace App\Services\Clinical;

use App\Models\MedicalHistory;
use App\Models\NursingNote;
use App\Models\Patient;
use App\Models\User;
use App\Models\VitalSign;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

final class ClinicalRecordService
{
    /** @param array<string, mixed> $data */
    public function replaceMedicalHistory(Patient $patient, array $data, User $recorder): MedicalHistory
    {
        return DB::transaction(function () use ($patient, $data, $recorder): MedicalHistory {
            $patient->medicalHistories()
                ->where('is_current', true)
                ->update(['is_current' => false]);

            return $patient->medicalHistories()->create([
                ...Arr::only($data, [
                    'past_illness',
                    'current_illness',
                    'family_history',
                    'allergies',
                    'operations',
                    'immunization',
                    'blood_pressure_history',
                    'lifestyle',
                    'smoking_status',
                    'alcohol_use',
                    'drug_history',
                    'notes',
                    'effective_from',
                ]),
                'recorded_by' => $recorder->getKey(),
                'effective_from' => $data['effective_from'] ?? today(),
                'is_current' => true,
            ]);
        });
    }

    /** @param array<string, mixed> $data */
    public function createVitalSign(Patient $patient, array $data, User $recorder): VitalSign
    {
        return $patient->vitalSigns()->create([
            ...$this->vitalAttributes($data),
            'recorded_by' => $recorder->getKey(),
        ]);
    }

    /** @param array<string, mixed> $data */
    public function updateVitalSign(VitalSign $vitalSign, array $data, User $recorder): VitalSign
    {
        $vitalSign->fill([
            ...$this->vitalAttributes($data),
            'recorded_by' => $recorder->getKey(),
        ])->save();

        return $vitalSign->refresh();
    }

    /** @param array<string, mixed> $data */
    public function createNursingNote(Patient $patient, array $data, User $nurse): NursingNote
    {
        return $patient->nursingNotes()->create([
            ...Arr::only($data, ['note_type', 'note', 'observed_at']),
            'nurse_id' => $nurse->getKey(),
        ]);
    }

    /** @param array<string, mixed> $data */
    public function updateNursingNote(NursingNote $nursingNote, array $data, User $nurse): NursingNote
    {
        $nursingNote->fill([
            ...Arr::only($data, ['note_type', 'note', 'observed_at']),
            'nurse_id' => $nurse->getKey(),
        ])->save();

        return $nursingNote->refresh();
    }

    /** @param array<string, mixed> $data @return array<string, mixed> */
    private function vitalAttributes(array $data): array
    {
        $attributes = Arr::only($data, [
            'systolic_bp',
            'diastolic_bp',
            'pulse_rate',
            'respiratory_rate',
            'temperature_celsius',
            'oxygen_saturation',
            'height_cm',
            'weight_kg',
            'blood_glucose_mmol_l',
            'pain_score',
            'notes',
            'measured_at',
        ]);

        $attributes['bmi'] = $this->calculateBmi($attributes['height_cm'] ?? null, $attributes['weight_kg'] ?? null);

        return $attributes;
    }

    private function calculateBmi(mixed $heightCm, mixed $weightKg): ?float
    {
        if (! is_numeric($heightCm) || ! is_numeric($weightKg) || (float) $heightCm <= 0) {
            return null;
        }

        $heightMetres = (float) $heightCm / 100;

        return round((float) $weightKg / ($heightMetres ** 2), 2);
    }
}
