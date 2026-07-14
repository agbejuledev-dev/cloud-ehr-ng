<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

use Illuminate\Validation\Rule;

trait ValidatesPatientData
{
    /** @return array<string, mixed> */
    protected function patientRules(?int $ignorePatientId = null): array
    {
        $nameRule = ['required', 'string', 'max:100', 'regex:/^[\pL\pM\s.\'\-]+$/u'];
        $optionalNameRule = ['nullable', 'string', 'max:100', 'regex:/^[\pL\pM\s.\'\-]+$/u'];
        $phoneRule = ['required', 'string', 'max:30', 'regex:/^\+?[0-9\s()\-]{7,30}$/'];

        $emailRule = Rule::unique('patients', 'email')->whereNull('deleted_at');
        if ($ignorePatientId !== null) {
            $emailRule = $emailRule->ignore($ignorePatientId);
        }

        return [
            'first_name' => $nameRule,
            'middle_name' => $optionalNameRule,
            'surname' => $nameRule,
            'gender' => ['required', Rule::in(array_keys(config('nigeria.genders', [])))],
            'date_of_birth' => ['required', 'date', 'before_or_equal:today', 'after_or_equal:1900-01-01'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9\s()\-]{7,30}$/'],
            'email' => ['nullable', 'email:rfc', 'max:255', $emailRule],
            'address' => ['required', 'string', 'max:1000'],
            'state' => ['required', Rule::in(config('nigeria.states', []))],
            'local_government' => ['required', 'string', 'max:120'],
            'blood_group' => ['nullable', Rule::in(config('nigeria.blood_groups', []))],
            'genotype' => ['nullable', Rule::in(config('nigeria.genotypes', []))],
            'marital_status' => ['nullable', Rule::in(array_keys(config('nigeria.marital_statuses', [])))],
            'occupation' => ['nullable', 'string', 'max:120'],
            'religion' => ['nullable', 'string', 'max:80'],
            'nationality' => ['required', 'string', 'max:80'],
            'passport' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=200,min_height=200,max_width=3000,max_height=3000'],

            'next_of_kin' => ['required', 'array'],
            'next_of_kin.full_name' => ['required', 'string', 'max:160'],
            'next_of_kin.relationship' => ['required', 'string', 'max:80'],
            'next_of_kin.phone' => $phoneRule,
            'next_of_kin.alternate_phone' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9\s()\-]{7,30}$/'],
            'next_of_kin.address' => ['nullable', 'string', 'max:1000'],

            'emergency_contact' => ['required', 'array'],
            'emergency_contact.full_name' => ['required', 'string', 'max:160'],
            'emergency_contact.relationship' => ['required', 'string', 'max:80'],
            'emergency_contact.phone' => $phoneRule,
            'emergency_contact.alternate_phone' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9\s()\-]{7,30}$/'],
            'emergency_contact.address' => ['nullable', 'string', 'max:1000'],
        ];
    }

    protected function preparePatientData(): void
    {
        $email = $this->input('email');

        $this->merge([
            'first_name' => $this->normalizeName($this->input('first_name')),
            'middle_name' => $this->normalizeName($this->input('middle_name')),
            'surname' => $this->normalizeName($this->input('surname')),
            'email' => is_string($email) && $email !== '' ? mb_strtolower(trim($email)) : null,
            'phone' => $this->nullableTrim($this->input('phone')),
            'religion' => $this->nullableTrim($this->input('religion')),
            'occupation' => $this->nullableTrim($this->input('occupation')),
            'nationality' => trim((string) $this->input('nationality', 'Nigerian')),
        ]);
    }

    private function normalizeName(mixed $value): ?string
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        return mb_convert_case(trim(preg_replace('/\s+/', ' ', $value) ?? $value), MB_CASE_TITLE, 'UTF-8');
    }

    private function nullableTrim(mixed $value): ?string
    {
        return is_string($value) && trim($value) !== '' ? trim($value) : null;
    }
}
