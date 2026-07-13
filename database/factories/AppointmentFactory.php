<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Department;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Appointment> */
class AppointmentFactory extends Factory
{
    protected $model = Appointment::class;

    public function definition(): array
    {
        $scheduledAt = fake()->dateTimeBetween('now', '+30 days');

        return [
            'appointment_number' => 'APT-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
            'patient_id' => Patient::factory(),
            'department_id' => Department::factory(),
            'assigned_doctor_id' => User::factory(),
            'created_by' => User::factory(),
            'scheduled_at' => $scheduledAt,
            'ends_at' => (clone $scheduledAt)->modify('+30 minutes'),
            'appointment_type' => 'consultation',
            'reason' => fake()->sentence(),
            'status' => 'scheduled',
        ];
    }
}
