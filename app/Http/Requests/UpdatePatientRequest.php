<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesPatientData;
use App\Models\Patient;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePatientRequest extends FormRequest
{
    use ValidatesPatientData;

    public function authorize(): bool
    {
        $patient = $this->route('patient');

        return $patient instanceof Patient && $this->user()?->can('update', $patient) === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $patient = $this->route('patient');

        return $this->patientRules($patient instanceof Patient ? $patient->getKey() : null);
    }

    protected function prepareForValidation(): void
    {
        $this->preparePatientData();
    }
}
