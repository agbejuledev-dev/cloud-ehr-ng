<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesDiagnosis;
use App\Models\Diagnosis;
use Illuminate\Foundation\Http\FormRequest;

class UpdateDiagnosisRequest extends FormRequest
{
    use ValidatesDiagnosis;

    public function authorize(): bool
    {
        $diagnosis = $this->route('diagnosis');

        return $diagnosis instanceof Diagnosis
            && $this->user()?->can('update', $diagnosis) === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return $this->diagnosisRules();
    }

    protected function prepareForValidation(): void
    {
        $this->prepareDiagnosisData();
    }
}
