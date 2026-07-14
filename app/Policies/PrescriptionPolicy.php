<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Consultation;
use App\Models\Prescription;
use App\Models\User;

class PrescriptionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('prescriptions.view');
    }

    public function view(User $user, Prescription $prescription): bool
    {
        return $user->hasPermission('prescriptions.view');
    }

    public function create(User $user, Consultation $consultation): bool
    {
        if (! $user->hasPermission('prescriptions.create') || $consultation->status !== 'draft') {
            return false;
        }

        return $user->hasRole('administrator') || $consultation->doctor_id === $user->getKey();
    }

    public function update(User $user, Prescription $prescription): bool
    {
        if (! $user->hasPermission('prescriptions.update') || $prescription->status !== 'pending') {
            return false;
        }

        $consultationIsDraft = $prescription->consultation_id !== null
            && $prescription->consultation()->where('status', 'draft')->exists();

        if (! $consultationIsDraft) {
            return false;
        }

        return $user->hasRole('administrator') || $prescription->doctor_id === $user->getKey();
    }

    public function dispense(User $user, Prescription $prescription): bool
    {
        return $user->hasPermission('prescriptions.dispense') && $prescription->status === 'pending';
    }
}
