<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\NursingNote;
use App\Models\User;

class NursingNotePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('nursing_notes.view');
    }

    public function view(User $user, NursingNote $nursingNote): bool
    {
        return $user->hasPermission('nursing_notes.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('nursing_notes.create');
    }

    public function update(User $user, NursingNote $nursingNote): bool
    {
        return $user->hasPermission('nursing_notes.update');
    }
}
