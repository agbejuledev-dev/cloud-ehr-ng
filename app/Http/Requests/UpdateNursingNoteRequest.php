<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesNursingNote;
use Illuminate\Foundation\Http\FormRequest;

class UpdateNursingNoteRequest extends FormRequest
{
    use ValidatesNursingNote;

    public function authorize(): bool
    {
        return $this->user()?->hasPermission('nursing_notes.update') === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return $this->nursingNoteRules();
    }

    protected function prepareForValidation(): void
    {
        $this->prepareNursingNoteData();
    }
}
