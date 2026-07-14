<?php

declare(strict_types=1);

namespace App\Services\Appointment;

use App\Models\Appointment;
use App\Models\Department;
use App\Models\Patient;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class AppointmentService
{
    public function __construct(
        private readonly AppointmentNumberGenerator $numbers,
    ) {}

    /** @param array<string, mixed> $data */
    public function create(array $data, User $creator): Appointment
    {
        return DB::transaction(function () use ($data, $creator): Appointment {
            $patient = Patient::query()->where('public_id', $data['patient_public_id'])->firstOrFail();
            $department = $this->department($data['department_public_id'] ?? null);
            $doctor = $this->doctor($data['assigned_doctor_public_id'] ?? null);
            [$startsAt, $endsAt] = $this->scheduleWindow($data);

            $this->ensureDoctorIsAvailable($doctor, $startsAt, $endsAt);

            return Appointment::query()->create([
                'appointment_number' => $this->numbers->generate(),
                'patient_id' => $patient->getKey(),
                'department_id' => $department?->getKey(),
                'assigned_doctor_id' => $doctor?->getKey(),
                'created_by' => $creator->getKey(),
                'scheduled_at' => $startsAt,
                'ends_at' => $endsAt,
                'appointment_type' => $data['appointment_type'],
                'reason' => $data['reason'],
                'status' => 'scheduled',
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }

    /** @param array<string, mixed> $data */
    public function update(Appointment $appointment, array $data): Appointment
    {
        return DB::transaction(function () use ($appointment, $data): Appointment {
            $department = $this->department($data['department_public_id'] ?? null);
            $doctor = $this->doctor($data['assigned_doctor_public_id'] ?? null);
            [$startsAt, $endsAt] = $this->scheduleWindow($data);

            $this->ensureDoctorIsAvailable($doctor, $startsAt, $endsAt, $appointment);

            $appointment->fill([
                'department_id' => $department?->getKey(),
                'assigned_doctor_id' => $doctor?->getKey(),
                'scheduled_at' => $startsAt,
                'ends_at' => $endsAt,
                'appointment_type' => $data['appointment_type'],
                'reason' => $data['reason'],
                'notes' => $data['notes'] ?? null,
            ])->save();

            return $appointment->refresh();
        });
    }

    public function checkIn(Appointment $appointment): Appointment
    {
        $appointment->forceFill([
            'status' => 'checked_in',
            'checked_in_at' => now(),
        ])->save();

        return $appointment->refresh();
    }

    public function cancel(Appointment $appointment, string $reason): Appointment
    {
        $appointment->forceFill([
            'status' => 'cancelled',
            'cancellation_reason' => $reason,
        ])->save();

        return $appointment->refresh();
    }

    private function department(?string $publicId): ?Department
    {
        if (blank($publicId)) {
            return null;
        }

        return Department::query()
            ->where('public_id', $publicId)
            ->where('is_active', true)
            ->firstOrFail();
    }

    private function doctor(?string $publicId): ?User
    {
        if (blank($publicId)) {
            return null;
        }

        return User::query()
            ->where('public_id', $publicId)
            ->where('status', 'active')
            ->whereHas('roles', fn ($query) => $query->where('slug', 'doctor')->where('is_active', true))
            ->firstOrFail();
    }

    /** @param array<string, mixed> $data @return array{0: CarbonImmutable, 1: CarbonImmutable} */
    private function scheduleWindow(array $data): array
    {
        $startsAt = CarbonImmutable::parse((string) $data['scheduled_at']);
        $duration = (int) ($data['duration_minutes'] ?? 30);

        return [$startsAt, $startsAt->addMinutes($duration)];
    }

    private function ensureDoctorIsAvailable(
        ?User $doctor,
        CarbonImmutable $startsAt,
        CarbonImmutable $endsAt,
        ?Appointment $ignore = null,
    ): void {
        if ($doctor === null) {
            return;
        }

        $conflict = Appointment::query()
            ->where('assigned_doctor_id', $doctor->getKey())
            ->whereIn('status', ['scheduled', 'checked_in'])
            ->when($ignore, fn ($query) => $query->where('id', '!=', $ignore->getKey()))
            ->where('scheduled_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt)
            ->lockForUpdate()
            ->exists();

        if ($conflict) {
            throw ValidationException::withMessages([
                'scheduled_at' => 'The selected doctor already has an appointment during this time.',
            ]);
        }
    }
}
