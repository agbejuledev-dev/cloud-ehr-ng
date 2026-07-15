<?php

declare(strict_types=1);

namespace App\Services\Admin;

use App\Models\Role;
use App\Models\User;
use App\Services\Performance\DashboardCacheService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class StaffAccountService
{
    public function __construct(private readonly DashboardCacheService $dashboardCache) {}

    /**
     * @param  array<string, mixed>  $data
     * @return array{user: User, temporary_password: string}
     */
    public function create(array $data, User $actor): array
    {
        return DB::transaction(function () use ($data, $actor): array {
            $role = Role::query()->where('is_active', true)->findOrFail((int) $data['role_id']);
            $temporaryPassword = $this->temporaryPassword();
            $user = new User;
            $user->forceFill([
                ...Arr::only($data, [
                    'department_id', 'staff_id', 'first_name', 'middle_name', 'last_name', 'email', 'phone',
                ]),
                'name' => $this->fullName($data),
                'password' => $temporaryPassword,
                'status' => 'active',
                'must_change_password' => true,
                'email_verified_at' => now(),
                'deactivated_at' => null,
            ])->save();

            $user->roles()->sync([
                $role->getKey() => [
                    'assigned_by' => $actor->getKey(),
                    'assigned_at' => now(),
                ],
            ]);

            return [
                'user' => $user->refresh()->load(['department', 'roles']),
                'temporary_password' => $temporaryPassword,
            ];
        });
    }

    /** @param array<string, mixed> $data */
    public function update(User $user, array $data, User $actor): User
    {
        return DB::transaction(function () use ($user, $data, $actor): User {
            $locked = User::query()->lockForUpdate()->findOrFail($user->getKey());
            $role = Role::query()->where('is_active', true)->findOrFail((int) $data['role_id']);

            $this->guardRoleChange($actor, $locked, $role);

            if ($locked->email !== $data['email']) {
                $locked->email_verified_at = null;
            }

            $locked->fill(Arr::only($data, [
                'department_id', 'staff_id', 'first_name', 'middle_name', 'last_name', 'email', 'phone',
            ]));
            $locked->name = $this->fullName($data);
            $locked->save();

            $locked->roles()->sync([
                $role->getKey() => [
                    'assigned_by' => $actor->getKey(),
                    'assigned_at' => now(),
                ],
            ]);

            $this->dashboardCache->forget($locked);

            return $locked->refresh()->load(['department', 'roles']);
        });
    }

    public function deactivate(User $user, User $actor): User
    {
        return DB::transaction(function () use ($user, $actor): User {
            $locked = User::query()->lockForUpdate()->findOrFail($user->getKey());

            if ($actor->is($locked)) {
                throw ValidationException::withMessages([
                    'status' => 'You cannot deactivate your own administrator account.',
                ]);
            }

            $this->guardLastAdministrator($locked);

            $locked->forceFill([
                'status' => 'inactive',
                'deactivated_at' => now(),
                'remember_token' => Str::random(60),
            ])->save();

            $this->invalidateSessions($locked);
            $this->dashboardCache->forget($locked);

            return $locked->refresh()->load(['department', 'roles']);
        });
    }

    public function reactivate(User $user): User
    {
        return DB::transaction(function () use ($user): User {
            $locked = User::query()->lockForUpdate()->findOrFail($user->getKey());
            $locked->forceFill([
                'status' => 'active',
                'deactivated_at' => null,
            ])->save();

            $this->dashboardCache->forget($locked);

            return $locked->refresh()->load(['department', 'roles']);
        });
    }

    /** @return array{user: User, temporary_password: string} */
    public function resetTemporaryPassword(User $user, User $actor): array
    {
        return DB::transaction(function () use ($user, $actor): array {
            $locked = User::query()->lockForUpdate()->findOrFail($user->getKey());

            if ($actor->is($locked)) {
                throw ValidationException::withMessages([
                    'password' => 'Use the Change Password page to update your own password.',
                ]);
            }

            $temporaryPassword = $this->temporaryPassword();
            $locked->forceFill([
                'password' => $temporaryPassword,
                'must_change_password' => true,
                'remember_token' => Str::random(60),
            ])->save();

            $this->invalidateSessions($locked);
            $this->dashboardCache->forget($locked);

            return [
                'user' => $locked->refresh()->load(['department', 'roles']),
                'temporary_password' => $temporaryPassword,
            ];
        });
    }

    private function guardRoleChange(User $actor, User $staffUser, Role $newRole): void
    {
        $currentIsAdministrator = $staffUser->hasRole('administrator');
        $removesAdministrator = $currentIsAdministrator && $newRole->slug !== 'administrator';

        if ($actor->is($staffUser) && $removesAdministrator) {
            throw ValidationException::withMessages([
                'role_id' => 'You cannot remove your own administrator role.',
            ]);
        }

        if ($removesAdministrator) {
            $this->guardLastAdministrator($staffUser);
        }
    }

    private function guardLastAdministrator(User $staffUser): void
    {
        if (! $staffUser->hasRole('administrator') || ! $staffUser->isActive()) {
            return;
        }

        $activeAdministrators = User::query()
            ->where('status', 'active')
            ->whereNull('deactivated_at')
            ->whereHas('roles', fn ($query) => $query->where('slug', 'administrator')->where('is_active', true))
            ->count();

        if ($activeAdministrators <= 1) {
            throw ValidationException::withMessages([
                'status' => 'The final active administrator account cannot be deactivated or reassigned.',
            ]);
        }
    }

    private function invalidateSessions(User $user): void
    {
        if (config('session.driver') !== 'database') {
            return;
        }

        DB::table(config('session.table', 'sessions'))
            ->where('user_id', $user->getKey())
            ->delete();
    }

    /** @param array<string, mixed> $data */
    private function fullName(array $data): string
    {
        return trim(implode(' ', array_filter([
            $data['first_name'] ?? null,
            $data['middle_name'] ?? null,
            $data['last_name'] ?? null,
        ])));
    }

    private function temporaryPassword(): string
    {
        return Str::password(
            length: (int) config('performance.staff_temporary_password_length', 18),
            letters: true,
            numbers: true,
            symbols: true,
            spaces: false,
        );
    }
}
