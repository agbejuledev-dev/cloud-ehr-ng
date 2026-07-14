<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

trait ValidatesConsultation
{
    /** @return array<string, mixed> */
    protected function consultationRules(): array
    {
        return [
            'appointment_public_id' => ['nullable', 'string', 'exists:appointments,public_id'],
            'symptoms' => ['nullable', 'string', 'max:5000'],
            'chief_complaint' => ['required', 'string', 'max:2000'],
            'clinical_notes' => ['nullable', 'string', 'max:15000'],
            'treatment_plan' => ['nullable', 'string', 'max:15000'],
            'follow_up_date' => ['nullable', 'date', 'after_or_equal:today'],
            'consulted_at' => ['nullable', 'date', 'before_or_equal:now'],
        ];
    }

    protected function prepareConsultationData(): void
    {
        $data = [];

        foreach ([
            'appointment_public_id',
            'symptoms',
            'chief_complaint',
            'clinical_notes',
            'treatment_plan',
            'follow_up_date',
            'consulted_at',
        ] as $key) {
            $value = trim((string) $this->input($key, ''));
            $data[$key] = $value === '' ? null : $value;
        }

        $this->merge($data);
    }
}
