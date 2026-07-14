<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

use Illuminate\Validation\Validator;

trait ValidatesVitalSign
{
    /** @return array<string, mixed> */
    protected function vitalSignRules(): array
    {
        return [
            'systolic_bp' => ['nullable', 'integer', 'between:50,300'],
            'diastolic_bp' => ['nullable', 'integer', 'between:30,200'],
            'pulse_rate' => ['nullable', 'integer', 'between:20,250'],
            'respiratory_rate' => ['nullable', 'integer', 'between:5,80'],
            'temperature_celsius' => ['nullable', 'numeric', 'between:30,45'],
            'oxygen_saturation' => ['nullable', 'integer', 'between:50,100'],
            'height_cm' => ['nullable', 'numeric', 'between:30,250'],
            'weight_kg' => ['nullable', 'numeric', 'between:1,500'],
            'blood_glucose_mmol_l' => ['nullable', 'numeric', 'between:0.5,50'],
            'pain_score' => ['nullable', 'integer', 'between:0,10'],
            'notes' => ['nullable', 'string', 'max:3000'],
            'measured_at' => ['required', 'date', 'before_or_equal:now'],
        ];
    }

    protected function prepareVitalSignData(): void
    {
        $data = [];
        foreach ([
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
        ] as $field) {
            $value = $this->input($field);
            $data[$field] = is_string($value) ? trim($value) : $value;
            if ($data[$field] === '') {
                $data[$field] = null;
            }
        }

        $this->merge($data);
    }

    protected function addVitalSignValidation(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $measurements = collect($this->only([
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
            ]));

            if ($measurements->filter(fn (mixed $value): bool => filled($value))->isEmpty()) {
                $validator->errors()->add('vital_signs', 'Record at least one vital-sign measurement.');
            }

            if (filled($this->input('systolic_bp')) && filled($this->input('diastolic_bp'))
                && (int) $this->input('systolic_bp') <= (int) $this->input('diastolic_bp')) {
                $validator->errors()->add('systolic_bp', 'Systolic blood pressure must be greater than diastolic blood pressure.');
            }
        });
    }
}
