<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesMedicalHistory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateMedicalHistoryRequest extends FormRequest
{
    use ValidatesMedicalHistory;

    public function authorize(): bool
    {
        return $this->user()?->hasPermission('medical_histories.update') === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return $this->medicalHistoryRules();
    }

    protected function prepareForValidation(): void
    {
        $this->prepareMedicalHistoryData();
    }

    public function withValidator(Validator $validator): void
    {
        $this->addMedicalHistoryValidation($validator);
    }
}
