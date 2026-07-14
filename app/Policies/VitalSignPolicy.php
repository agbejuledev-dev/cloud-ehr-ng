<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use App\Models\VitalSign;

class VitalSignPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('vital_signs.view');
    }

    public function view(User $user, VitalSign $vitalSign): bool
    {
        return $user->hasPermission('vital_signs.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('vital_signs.create');
    }

    public function update(User $user, VitalSign $vitalSign): bool
    {
        return $user->hasPermission('vital_signs.update');
    }
}
