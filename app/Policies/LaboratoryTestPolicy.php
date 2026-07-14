<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Consultation;
use App\Models\LaboratoryTest;
use App\Models\User;

class LaboratoryTestPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('laboratory_requests.view');
    }

    public function view(User $user, LaboratoryTest $laboratoryTest): bool
    {
        return $user->hasPermission('laboratory_requests.view');
    }

    public function create(User $user, Consultation $consultation): bool
    {
        if (! $user->hasPermission('laboratory_requests.create') || $consultation->status !== 'draft') {
            return false;
        }

        return $user->hasRole('administrator') || $consultation->doctor_id === $user->getKey();
    }

    public function update(User $user, LaboratoryTest $laboratoryTest): bool
    {
        if (! $user->hasPermission('laboratory_requests.update') || $laboratoryTest->status !== 'requested') {
            return false;
        }

        return $user->hasRole('administrator') || $laboratoryTest->requested_by === $user->getKey();
    }

    public function process(User $user, LaboratoryTest $laboratoryTest): bool
    {
        return $user->hasPermission('laboratory_requests.update')
            && $user->hasAnyRole(['administrator', 'laboratory_scientist'])
            && in_array($laboratoryTest->status, ['requested', 'sample_collected'], true);
    }

    public function cancel(User $user, LaboratoryTest $laboratoryTest): bool
    {
        return $user->hasPermission('laboratory_requests.update')
            && ($user->hasRole('administrator') || $laboratoryTest->requested_by === $user->getKey())
            && in_array($laboratoryTest->status, ['requested', 'sample_collected'], true);
    }
}
