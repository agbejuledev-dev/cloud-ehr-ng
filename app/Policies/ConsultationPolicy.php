<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Consultation;
use App\Models\User;

class ConsultationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('consultations.view');
    }

    public function view(User $user, Consultation $consultation): bool
    {
        return $user->hasPermission('consultations.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('consultations.create');
    }

    public function update(User $user, Consultation $consultation): bool
    {
        if (! $user->hasPermission('consultations.update') || $consultation->status !== 'draft') {
            return false;
        }

        return $user->hasRole('administrator') || $consultation->doctor_id === $user->getKey();
    }

    public function sign(User $user, Consultation $consultation): bool
    {
        return $this->update($user, $consultation);
    }
}
