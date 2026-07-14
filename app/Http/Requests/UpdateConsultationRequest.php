<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesConsultation;
use App\Models\Consultation;
use Illuminate\Foundation\Http\FormRequest;

class UpdateConsultationRequest extends FormRequest
{
    use ValidatesConsultation;

    public function authorize(): bool
    {
        $consultation = $this->route('consultation');

        return $consultation instanceof Consultation
            && $this->user()?->can('update', $consultation) === true;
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
