<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

trait ValidatesMedicalHistory
{
    /** @return array<string, mixed> */
    protected function medicalHistoryRules(): array
    {
        return [
            'past_illness' => ['nullable', 'string', 'max:5000'],
            'current_illness' => ['nullable', 'string', 'max:5000'],
            'family_history' => ['nullable', 'string', 'max:5000'],
            'allergies' => ['nullable', 'string', 'max:3000'],
            'operations' => ['nullable', 'string', 'max:3000'],
            'immunization' => ['nullable', 'string', 'max:3000'],
            'blood_pressure_history' => ['nullable', 'string', 'max:3000'],
            'lifestyle' => ['nullable', 'string', 'max:5000'],
            'smoking_status' => ['nullable', Rule::in(array_keys(config('clinical.smoking_statuses', [])))],
            'alcohol_use' => ['nullable', Rule::in(array_keys(config('clinical.alcohol_use', [])))],
            'drug_history' => ['nullable', 'string', 'max:5000'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'effective_from' => ['nullable', 'date', 'before_or_equal:today'],
        ];
    }

    protected function prepareMedicalHistoryData(): void
    {
        $fields = [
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
        ];

        $data = [];
        foreach ($fields as $field) {
            $value = $this->input($field);
            $data[$field] = is_string($value) ? trim($value) : $value;
            if ($data[$field] === '') {
                $data[$field] = null;
            }
        }

        $this->merge($data);
    }

    protected function addMedicalHistoryValidation(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $clinicalFields = Arr::except($this->only([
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
            ]), []);

            if (collect($clinicalFields)->filter(fn (mixed $value): bool => filled($value))->isEmpty()) {
                $validator->errors()->add('medical_history', 'Record at least one medical history detail.');
            }
        });
    }
}
