<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesDrug;
use Illuminate\Foundation\Http\FormRequest;

class UpdateDrugRequest extends FormRequest
{
    use ValidatesDrug;

    public function authorize(): bool
    {
        return $this->user()?->hasPermission('drugs.manage') === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return $this->drugRules(allowExpired: true);
    }

    protected function prepareForValidation(): void
    {
        $this->prepareDrugData();
    }
}
