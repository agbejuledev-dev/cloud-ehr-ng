<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesPrescription;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePrescriptionRequest extends FormRequest
{
    use ValidatesPrescription;

    public function authorize(): bool
    {
        return $this->user()?->hasPermission('prescriptions.update') === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return $this->prescriptionRules();
    }

    protected function prepareForValidation(): void
    {
        $this->preparePrescriptionData();
    }
}
