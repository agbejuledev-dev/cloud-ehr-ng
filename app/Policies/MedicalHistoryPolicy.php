<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\MedicalHistory;
use App\Models\User;

class MedicalHistoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('medical_histories.view');
    }

    public function view(User $user, MedicalHistory $medicalHistory): bool
    {
        return $user->hasPermission('medical_histories.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('medical_histories.create');
    }

    public function update(User $user, MedicalHistory $medicalHistory): bool
    {
        return $user->hasPermission('medical_histories.update');
    }
}
