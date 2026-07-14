<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

trait ValidatesAppointment
{
    /** @return array<string, mixed> */
    protected function appointmentRules(bool $includePatient): array
    {
        $rules = [
            'department_public_id' => ['nullable', 'string', 'exists:departments,public_id'],
            'assigned_doctor_public_id' => ['nullable', 'string', 'exists:users,public_id'],
            'scheduled_at' => ['required', 'date', 'after:now'],
            'duration_minutes' => ['required', 'integer', Rule::in(config('appointments.durations', []))],
            'appointment_type' => ['required', Rule::in(array_keys(config('appointments.types', [])))],
            'reason' => ['required', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ];

        if ($includePatient) {
            $rules['patient_public_id'] = ['required', 'string', 'exists:patients,public_id'];
        }

        return $rules;
    }

    protected function prepareAppointmentData(): void
    {
        $this->merge([
            'patient_public_id' => $this->stringOrNull('patient_public_id'),
            'department_public_id' => $this->stringOrNull('department_public_id'),
            'assigned_doctor_public_id' => $this->stringOrNull('assigned_doctor_public_id'),
            'reason' => $this->stringOrNull('reason'),
            'notes' => $this->stringOrNull('notes'),
        ]);
    }

    protected function addAppointmentValidation(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $publicId = $this->input('assigned_doctor_public_id');

            if (blank($publicId)) {
                return;
            }

            $doctorIsEligible = User::query()
                ->where('public_id', $publicId)
                ->where('status', 'active')
                ->whereNull('deactivated_at')
                ->whereHas('roles', fn ($query) => $query->where('slug', 'doctor')->where('is_active', true))
                ->exists();

            if (! $doctorIsEligible) {
                $validator->errors()->add('assigned_doctor_public_id', 'Select an active doctor account.');
            }
        });
    }

    private function stringOrNull(string $key): ?string
    {
        $value = trim((string) $this->input($key, ''));

        return $value === '' ? null : $value;
    }
}
