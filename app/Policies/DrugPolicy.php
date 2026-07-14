<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Drug;
use App\Models\User;

class DrugPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('drugs.view');
    }

    public function view(User $user, Drug $drug): bool
    {
        return $user->hasPermission('drugs.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('drugs.manage');
    }

    public function update(User $user, Drug $drug): bool
    {
        return $user->hasPermission('drugs.manage');
    }
}
