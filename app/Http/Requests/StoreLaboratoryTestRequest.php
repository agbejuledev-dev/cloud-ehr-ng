<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesLaboratoryRequest;
use App\Models\Consultation;
use App\Models\LaboratoryTest;
use Illuminate\Foundation\Http\FormRequest;

class StoreLaboratoryTestRequest extends FormRequest
{
    use ValidatesLaboratoryRequest;

    public function authorize(): bool
    {
        $consultation = $this->route('consultation');

        return $consultation instanceof Consultation
            && $this->user()?->can('create', [LaboratoryTest::class, $consultation]) === true;
    }

    public function rules(): array
    {
        return $this->laboratoryRequestRules();
    }

    protected function prepareForValidation(): void
    {
        $this->prepareLaboratoryRequestData();
    }
}
