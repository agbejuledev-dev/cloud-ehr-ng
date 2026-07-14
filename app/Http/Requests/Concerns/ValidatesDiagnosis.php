<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

use Illuminate\Validation\Rule;

trait ValidatesDiagnosis
{
    /** @return array<string, mixed> */
    protected function diagnosisRules(): array
    {
        return [
            'diagnosis_code' => [
                'nullable',
                'string',
                'max:30',
                'regex:/^[A-Z][A-Z0-9]{1,6}(?:\.[A-Z0-9]{1,4})?$/',
            ],
            'diagnosis_description' => ['required', 'string', 'max:2000'],
            'severity' => ['required', Rule::in(array_keys(config('diagnoses.severities', [])))],
            'diagnosis_type' => ['required', Rule::in(array_keys(config('diagnoses.types', [])))],
            'notes' => ['nullable', 'string', 'max:5000'],
            'diagnosed_at' => ['required', 'date', 'before_or_equal:now'],
        ];
    }

    protected function prepareDiagnosisData(): void
    {
        $code = strtoupper(trim((string) $this->input('diagnosis_code', '')));

        $this->merge([
            'diagnosis_code' => $code === '' ? null : $code,
            'diagnosis_description' => trim((string) $this->input('diagnosis_description', '')),
            'severity' => trim((string) $this->input('severity', '')),
            'diagnosis_type' => trim((string) $this->input('diagnosis_type', '')),
            'notes' => $this->nullableTrimmedValue('notes'),
            'diagnosed_at' => $this->nullableTrimmedValue('diagnosed_at'),
        ]);
    }

    private function nullableTrimmedValue(string $key): ?string
    {
        $value = trim((string) $this->input($key, ''));

        return $value === '' ? null : $value;
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'diagnosis_code.regex' => 'Enter a valid ICD-style code such as I10, B54 or E11.9.',
            'diagnosed_at.before_or_equal' => 'The diagnosis time cannot be in the future.',
        ];
    }
}
