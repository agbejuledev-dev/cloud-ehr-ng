<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesVitalSign;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateVitalSignRequest extends FormRequest
{
    use ValidatesVitalSign;

    public function authorize(): bool
    {
        return $this->user()?->hasPermission('vital_signs.update') === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return $this->vitalSignRules();
    }

    protected function prepareForValidation(): void
    {
        $this->prepareVitalSignData();
    }

    public function withValidator(Validator $validator): void
    {
        $this->addVitalSignValidation($validator);
    }
}
