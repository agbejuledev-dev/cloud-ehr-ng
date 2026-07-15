<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;

final class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('users.view');
    }

    public function view(User $user, User $staffUser): bool
    {
        return $user->hasPermission('users.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('users.create');
    }

    public function update(User $user, User $staffUser): bool
    {
        return $user->hasPermission('users.update');
    }

    public function deactivate(User $user, User $staffUser): bool
    {
        return $user->hasPermission('users.deactivate');
    }

    public function reactivate(User $user, User $staffUser): bool
    {
        return $user->hasPermission('users.deactivate');
    }

    public function resetPassword(User $user, User $staffUser): bool
    {
        return $user->hasPermission('users.update');
    }
}
