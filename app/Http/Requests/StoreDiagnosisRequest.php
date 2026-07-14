<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesDiagnosis;
use App\Models\Consultation;
use App\Models\Diagnosis;
use Illuminate\Foundation\Http\FormRequest;

class StoreDiagnosisRequest extends FormRequest
{
    use ValidatesDiagnosis;

    public function authorize(): bool
    {
        $consultation = $this->route('consultation');

        return $consultation instanceof Consultation
            && $this->user()?->can('create', [Diagnosis::class, $consultation]) === true;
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
