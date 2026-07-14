<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\LaboratoryResult;
use App\Models\LaboratoryTest;
use App\Models\User;

class LaboratoryResultPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('laboratory_results.view');
    }

    public function view(User $user, LaboratoryResult $laboratoryResult): bool
    {
        return $user->hasPermission('laboratory_results.view');
    }

    public function create(User $user, LaboratoryTest $laboratoryTest): bool
    {
        return $user->hasPermission('laboratory_results.upload')
            && $user->hasAnyRole(['administrator', 'laboratory_scientist'])
            && in_array($laboratoryTest->status, ['sample_collected', 'processing'], true)
            && $laboratoryTest->result?->status !== 'verified';
    }

    public function update(User $user, LaboratoryResult $laboratoryResult): bool
    {
        return $user->hasPermission('laboratory_results.upload')
            && $user->hasAnyRole(['administrator', 'laboratory_scientist'])
            && $laboratoryResult->status === 'draft';
    }

    public function verify(User $user, LaboratoryResult $laboratoryResult): bool
    {
        return $user->hasPermission('laboratory_results.verify')
            && $user->hasAnyRole(['administrator', 'laboratory_scientist'])
            && $laboratoryResult->status === 'draft';
    }
}
