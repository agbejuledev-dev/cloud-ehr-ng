<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Carbon\CarbonImmutable;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class AuditLogFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('audit_logs.view') === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'min:2', 'max:100'],
            'event' => ['nullable', 'string', 'max:60'],
            'action' => ['nullable', 'string', 'max:120'],
            'user' => ['nullable', 'string', 'size:26', 'exists:users,public_id'],
            'method' => ['nullable', Rule::in(['GET', 'POST', 'PUT', 'PATCH', 'DELETE'])],
            'status_group' => ['nullable', Rule::in(['success', 'client_error', 'server_error'])],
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

            if ($start->diffInDays($end) > (int) config('audit.maximum_period_days', 366) - 1) {
                $validator->errors()->add('start_date', 'The audit period cannot exceed 366 days.');
            }
        });
    }

    /** @return array{0: CarbonImmutable, 1: CarbonImmutable} */
    public function period(): array
    {
        $end = CarbonImmutable::parse((string) ($this->input('end_date') ?: today()->toDateString()))->endOfDay();
        $days = max(1, (int) config('audit.default_period_days', 30));
        $start = CarbonImmutable::parse((string) ($this->input('start_date') ?: $end->subDays($days - 1)->toDateString()))->startOfDay();

        return [$start, $end];
    }

    /** @return array<string, string|null> */
    public function filters(): array
    {
        return [
            'q' => trim((string) $this->input('q', '')) ?: null,
            'event' => trim((string) $this->input('event', '')) ?: null,
            'action' => trim((string) $this->input('action', '')) ?: null,
            'user' => trim((string) $this->input('user', '')) ?: null,
            'method' => trim((string) $this->input('method', '')) ?: null,
            'status_group' => trim((string) $this->input('status_group', '')) ?: null,
        ];
    }
}
