<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

use App\Models\Drug;
use Illuminate\Validation\Rule;

trait ValidatesPrescription
{
    /** @return array<string, mixed> */
    protected function prescriptionRules(): array
    {
        return [
            'drug_public_id' => [
                'required',
                'string',
                Rule::exists('drugs', 'public_id')->where(fn ($query) => $query
                    ->whereNull('deleted_at')
                    ->where('status', 'active')
                    ->where(function ($expiryQuery): void {
                        $expiryQuery->whereNull('expiry_date')->orWhereDate('expiry_date', '>=', today());
                    })),
            ],
            'dosage' => ['required', 'string', 'max:100'],
            'frequency' => ['required', 'string', 'max:100'],
            'duration' => ['required', 'string', 'max:100'],
            'instructions' => ['nullable', 'string', 'max:3000'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'prescribed_at' => ['required', 'date', 'before_or_equal:now'],
        ];
    }

    protected function preparePrescriptionData(): void
    {
        $this->merge([
            'drug_public_id' => trim((string) $this->input('drug_public_id', '')),
            'dosage' => trim((string) $this->input('dosage', '')),
            'frequency' => trim((string) $this->input('frequency', '')),
            'duration' => trim((string) $this->input('duration', '')),
            'instructions' => $this->nullableTrimmedPrescriptionValue('instructions'),
            'prescribed_at' => $this->nullableTrimmedPrescriptionValue('prescribed_at'),
        ]);
    }

    protected function selectedDrug(): Drug
    {
        return Drug::query()->where('public_id', $this->validated('drug_public_id'))->firstOrFail();
    }

    private function nullableTrimmedPrescriptionValue(string $key): ?string
    {
        $value = trim((string) $this->input($key, ''));

        return $value === '' ? null : $value;
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'drug_public_id.exists' => 'Select an active medicine from the pharmacy catalogue.',
            'prescribed_at.before_or_equal' => 'The prescription time cannot be in the future.',
        ];
    }
}
