<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

use Illuminate\Validation\Rule;

trait ValidatesLaboratoryRequest
{
    /** @return array<string, mixed> */
    protected function laboratoryRequestRules(): array
    {
        return [
            'test_code' => ['nullable', 'string', 'max:40', 'regex:/^[A-Z0-9_-]+$/'],
            'test_name' => ['required', 'string', 'max:180'],
            'specimen_type' => ['required', Rule::in(array_keys(config('laboratory.specimen_types', [])))],
            'priority' => ['required', Rule::in(array_keys(config('laboratory.priorities', [])))],
            'clinical_indication' => ['required', 'string', 'max:3000'],
            'requested_at' => ['required', 'date', 'before_or_equal:now'],
            'notes' => ['nullable', 'string', 'max:3000'],
        ];
    }

    protected function prepareLaboratoryRequestData(): void
    {
        $this->merge([
            'test_code' => $this->nullableUpperValue('test_code'),
            'test_name' => trim((string) $this->input('test_name', '')),
            'specimen_type' => trim((string) $this->input('specimen_type', '')),
            'priority' => trim((string) $this->input('priority', '')),
            'clinical_indication' => trim((string) $this->input('clinical_indication', '')),
            'requested_at' => $this->nullableTrimmedValue('requested_at'),
            'notes' => $this->nullableTrimmedValue('notes'),
        ]);
    }

    private function nullableTrimmedValue(string $key): ?string
    {
        $value = trim((string) $this->input($key, ''));

        return $value === '' ? null : $value;
    }

    private function nullableUpperValue(string $key): ?string
    {
        $value = strtoupper(trim((string) $this->input($key, '')));

        return $value === '' ? null : $value;
    }
}
