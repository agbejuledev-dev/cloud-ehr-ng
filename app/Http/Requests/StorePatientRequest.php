<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesPatientData;
use App\Models\Patient;
use Illuminate\Foundation\Http\FormRequest;

class StorePatientRequest extends FormRequest
{
    use ValidatesPatientData;

    public function authorize(): bool
    {
        return $this->user()?->can('create', Patient::class) === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return $this->patientRules();
    }

    protected function prepareForValidation(): void
    {
        $this->preparePatientData();
    }
}
