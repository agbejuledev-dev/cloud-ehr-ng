<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Carbon\CarbonImmutable;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ReportFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('reports.view') === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'preset' => ['nullable', Rule::in(['7', '30', '90', '365'])],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            [$start, $end] = $this->period();

            if ($start->diffInDays($end) > 365) {
                $validator->errors()->add('start_date', 'The reporting period cannot exceed 366 days.');
            }
        });
    }

    /** @return array{0: CarbonImmutable, 1: CarbonImmutable} */
    public function period(): array
    {
        $end = CarbonImmutable::parse((string) ($this->input('end_date') ?: today()->toDateString()))->endOfDay();

        if ($this->filled('preset')) {
            $preset = (int) $this->input('preset');
            $start = $end->subDays(max(1, $preset) - 1)->startOfDay();
        } else {
            $start = CarbonImmutable::parse((string) ($this->input('start_date') ?: $end->subDays(29)->toDateString()))->startOfDay();
        }

        return [$start, $end];
    }
}
