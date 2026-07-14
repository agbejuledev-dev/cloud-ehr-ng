<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Consultation;
use App\Models\Diagnosis;
use App\Models\User;

class DiagnosisPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('diagnoses.view');
    }

    public function view(User $user, Diagnosis $diagnosis): bool
    {
        return $user->hasPermission('diagnoses.view');
    }

    public function create(User $user, Consultation $consultation): bool
    {
        if (! $user->hasPermission('diagnoses.create') || $consultation->status !== 'draft') {
            return false;
        }

        return $user->hasRole('administrator') || $consultation->doctor_id === $user->getKey();
    }

    public function update(User $user, Diagnosis $diagnosis): bool
    {
        if (! $user->hasPermission('diagnoses.update') || $diagnosis->consultation_id === null) {
            return false;
        }

        $consultationIsDraft = $diagnosis->consultation()
            ->where('status', 'draft')
            ->exists();

        if (! $consultationIsDraft) {
            return false;
        }

        return $user->hasRole('administrator') || $diagnosis->doctor_id === $user->getKey();
    }
}
