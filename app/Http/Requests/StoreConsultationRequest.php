<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesConsultation;
use Illuminate\Foundation\Http\FormRequest;

class StoreConsultationRequest extends FormRequest
{
    use ValidatesConsultation;

    public function authorize(): bool
    {
        return $this->user()?->hasPermission('consultations.create') === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return $this->consultationRules();
    }

    protected function prepareForValidation(): void
    {
        $this->prepareConsultationData();
    }
}
