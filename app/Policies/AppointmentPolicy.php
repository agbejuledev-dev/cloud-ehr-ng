<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('appointments.view');
    }

    public function view(User $user, Appointment $appointment): bool
    {
        if (! $user->hasPermission('appointments.view')) {
            return false;
        }

        if ($user->hasRole('doctor')) {
            return $appointment->assigned_doctor_id === $user->getKey();
        }

        return true;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('appointments.create');
    }

    public function update(User $user, Appointment $appointment): bool
    {
        return $user->hasPermission('appointments.update')
            && $appointment->status === 'scheduled';
    }

    public function cancel(User $user, Appointment $appointment): bool
    {
        return $user->hasPermission('appointments.cancel')
            && in_array($appointment->status, ['scheduled', 'checked_in'], true);
    }

    public function checkIn(User $user, Appointment $appointment): bool
    {
        return $user->hasPermission('appointments.update')
            && $appointment->status === 'scheduled';
    }
}
