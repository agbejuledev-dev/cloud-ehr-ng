<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

final class UpdateStaffUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $staffUser = $this->route('staffUser');

        return $staffUser instanceof User
            && $this->user()?->can('update', $staffUser) === true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'staff_id' => Str::upper(trim((string) $this->input('staff_id'))),
            'first_name' => trim((string) $this->input('first_name')),
            'middle_name' => filled($this->input('middle_name')) ? trim((string) $this->input('middle_name')) : null,
            'last_name' => trim((string) $this->input('last_name')),
            'email' => Str::lower(trim((string) $this->input('email'))),
            'phone' => filled($this->input('phone')) ? trim((string) $this->input('phone')) : null,
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $staffUser = $this->route('staffUser');
        $staffUserId = $staffUser instanceof User ? $staffUser->getKey() : null;

        return [
            'department_id' => [
                'nullable',
                'integer',
                Rule::exists('departments', 'id')->where(
                    fn ($query) => $query->where('is_active', true)->whereNull('deleted_at'),
                ),
            ],
            'role_id' => [
                'required',
                'integer',
                Rule::exists('roles', 'id')->where(fn ($query) => $query->where('is_active', true)),
            ],
            'staff_id' => [
                'required',
                'string',
                'max:40',
                'regex:/^[A-Z0-9][A-Z0-9\-\/]{2,39}$/',
                Rule::unique('users', 'staff_id')->ignore($staffUserId),
            ],
            'first_name' => ['required', 'string', 'max:80'],
            'middle_name' => ['nullable', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'email' => [
                'required',
                'string',
                'email:rfc',
                'max:255',
                Rule::unique('users', 'email')->ignore($staffUserId),
            ],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9\s\-()]{7,30}$/'],
        ];
    }
}
