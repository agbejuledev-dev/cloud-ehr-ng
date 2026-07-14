<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DispensePrescriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('prescriptions.dispense') === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'dispensing_notes' => ['nullable', 'string', 'max:3000'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $notes = trim((string) $this->input('dispensing_notes', ''));
        $this->merge(['dispensing_notes' => $notes === '' ? null : $notes]);
    }
}
