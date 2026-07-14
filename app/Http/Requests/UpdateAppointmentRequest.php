<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesAppointment;
use App\Models\Appointment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateAppointmentRequest extends FormRequest
{
    use ValidatesAppointment;

    public function authorize(): bool
    {
        $appointment = $this->route('appointment');

        return $appointment instanceof Appointment
            && $this->user()?->can('update', $appointment) === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return $this->appointmentRules(false);
    }

    protected function prepareForValidation(): void
    {
        $this->prepareAppointmentData();
    }

    public function withValidator(Validator $validator): void
    {
        $this->addAppointmentValidation($validator);
    }
}
