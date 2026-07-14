<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

use Illuminate\Validation\Rule;

trait ValidatesNursingNote
{
    /** @return array<string, mixed> */
    protected function nursingNoteRules(): array
    {
        return [
            'note_type' => ['required', Rule::in(array_keys(config('clinical.nursing_note_types', [])))],
            'note' => ['required', 'string', 'min:10', 'max:10000'],
            'observed_at' => ['required', 'date', 'before_or_equal:now'],
        ];
    }

    protected function prepareNursingNoteData(): void
    {
        $this->merge([
            'note_type' => is_string($this->input('note_type')) ? trim($this->input('note_type')) : $this->input('note_type'),
            'note' => is_string($this->input('note')) ? trim($this->input('note')) : $this->input('note'),
            'observed_at' => is_string($this->input('observed_at')) ? trim($this->input('observed_at')) : $this->input('observed_at'),
        ]);
    }
}
