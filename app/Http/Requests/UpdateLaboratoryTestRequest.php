<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesLaboratoryRequest;
use App\Models\LaboratoryTest;
use Illuminate\Foundation\Http\FormRequest;

class UpdateLaboratoryTestRequest extends FormRequest
{
    use ValidatesLaboratoryRequest;

    public function authorize(): bool
    {
        $test = $this->route('laboratoryTest');

        return $test instanceof LaboratoryTest && $this->user()?->can('update', $test) === true;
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
