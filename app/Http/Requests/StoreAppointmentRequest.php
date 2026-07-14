<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesAppointment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreAppointmentRequest extends FormRequest
{
    use ValidatesAppointment;

    public function authorize(): bool
    {
        return $this->user()?->hasPermission('appointments.create') === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return $this->appointmentRules(true);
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
