<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\LaboratoryResult;
use App\Models\LaboratoryTest;
use Illuminate\Foundation\Http\FormRequest;

class StoreLaboratoryResultRequest extends FormRequest
{
    public function authorize(): bool
    {
        $test = $this->route('laboratoryTest');
        $result = $test instanceof LaboratoryTest ? $test->result : null;

        return $test instanceof LaboratoryTest && (
            $result instanceof LaboratoryResult
                ? $this->user()?->can('update', $result) === true
                : $this->user()?->can('create', [LaboratoryResult::class, $test]) === true
        );
    }

    public function rules(): array
    {
        $max = (int) config('laboratory.attachment.max_kilobytes', 5120);
        $mimes = implode(',', config('laboratory.attachment.mimes', ['pdf', 'jpg', 'jpeg', 'png']));

        return [
            'result_summary' => ['required', 'string', 'max:10000'],
            'reference_range' => ['nullable', 'string', 'max:4000'],
            'interpretation' => ['nullable', 'string', 'max:10000'],
            'result_date' => ['required', 'date', 'before_or_equal:now'],
            'attachment' => ['nullable', 'file', 'mimes:'.$mimes, 'max:'.$max],
            'result_items' => ['nullable', 'array', 'max:20'],
            'result_items.*.parameter' => ['nullable', 'string', 'max:120'],
            'result_items.*.value' => ['nullable', 'string', 'max:120'],
            'result_items.*.unit' => ['nullable', 'string', 'max:50'],
            'result_items.*.reference' => ['nullable', 'string', 'max:120'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'result_summary' => trim((string) $this->input('result_summary', '')),
            'reference_range' => $this->nullableTrimmed('reference_range'),
            'interpretation' => $this->nullableTrimmed('interpretation'),
            'result_date' => $this->nullableTrimmed('result_date'),
        ]);
    }

    private function nullableTrimmed(string $key): ?string
    {
        $value = trim((string) $this->input($key, ''));

        return $value === '' ? null : $value;
    }
}
