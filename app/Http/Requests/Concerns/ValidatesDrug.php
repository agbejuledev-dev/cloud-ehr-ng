<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

use Illuminate\Validation\Rule;

trait ValidatesDrug
{
    /** @return array<string, mixed> */
    protected function drugRules(bool $allowExpired = false): array
    {
        return [
            'generic_name' => ['required', 'string', 'max:160'],
            'brand_name' => ['nullable', 'string', 'max:160'],
            'strength' => ['nullable', 'string', 'max:80'],
            'dosage_form' => ['required', Rule::in(config('pharmacy.dosage_forms', []))],
            'route' => ['required', Rule::in(config('pharmacy.routes', []))],
            'manufacturer' => ['nullable', 'string', 'max:160'],
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:10000000'],
            'reorder_level' => ['required', 'integer', 'min:0', 'max:10000000'],
            'unit' => ['required', Rule::in(config('pharmacy.units', []))],
            'batch_number' => ['nullable', 'string', 'max:80'],
            'expiry_date' => $allowExpired
                ? ['nullable', 'date']
                : ['nullable', 'date', 'after_or_equal:today'],
            'status' => ['required', Rule::in(array_keys(config('pharmacy.drug_statuses', [])))],
        ];
    }

    protected function prepareDrugData(): void
    {
        $this->merge([
            'generic_name' => trim((string) $this->input('generic_name', '')),
            'brand_name' => $this->nullableTrimmedDrugValue('brand_name'),
            'strength' => $this->nullableTrimmedDrugValue('strength'),
            'dosage_form' => trim((string) $this->input('dosage_form', '')),
            'route' => trim((string) $this->input('route', '')),
            'manufacturer' => $this->nullableTrimmedDrugValue('manufacturer'),
            'unit' => trim((string) $this->input('unit', '')),
            'batch_number' => $this->nullableTrimmedDrugValue('batch_number'),
            'expiry_date' => $this->nullableTrimmedDrugValue('expiry_date'),
            'status' => trim((string) $this->input('status', '')),
        ]);
    }

    private function nullableTrimmedDrugValue(string $key): ?string
    {
        $value = trim((string) $this->input($key, ''));

        return $value === '' ? null : $value;
    }
}
