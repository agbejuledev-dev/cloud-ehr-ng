<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStaffUserRequest;
use App\Http\Requests\Admin\UpdateStaffUserRequest;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use App\Services\Admin\StaffAccountService;
use App\Services\AuditLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

final class StaffUserController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
            'role' => ['nullable', 'string', 'max:80', Rule::exists('roles', 'slug')],
            'department' => ['nullable', 'integer', Rule::exists('departments', 'id')],
        ]);

        $staff = User::query()
            ->with([
                'department:id,name,code',
                'roles:id,name,slug',
            ])
            ->when(filled($filters['q'] ?? null), function (Builder $query) use ($filters): void {
                $term = '%'.trim((string) $filters['q']).'%';
                $query->where(function (Builder $search) use ($term): void {
                    $search->where('staff_id', 'like', $term)
                        ->orWhere('name', 'like', $term)
                        ->orWhere('first_name', 'like', $term)
                        ->orWhere('middle_name', 'like', $term)
                        ->orWhere('last_name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('phone', 'like', $term);
                });
            })
            ->when(filled($filters['status'] ?? null), fn (Builder $query): Builder => $query->where('status', $filters['status']))
            ->when(filled($filters['role'] ?? null), fn (Builder $query): Builder => $query->whereHas('roles', fn (Builder $roles): Builder => $roles->where('slug', $filters['role'])))
            ->when(filled($filters['department'] ?? null), fn (Builder $query): Builder => $query->where('department_id', $filters['department']))
            ->orderByRaw("case when status = 'active' then 0 else 1 end")
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->paginate(25)
            ->withQueryString();

        return view('admin.staff.index', [
            'staff' => $staff,
            'filters' => $filters,
            'roles' => Role::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'slug']),
            'departments' => Department::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'code']),
            'activeCount' => User::query()->where('status', 'active')->whereNull('deactivated_at')->count(),
            'inactiveCount' => User::query()->where('status', 'inactive')->count(),
            'passwordChangeCount' => User::query()->where('must_change_password', true)->count(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', User::class);

        return view('admin.staff.create', $this->formOptions());
    }

    public function store(
        StoreStaffUserRequest $request,
        StaffAccountService $accounts,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        $result = $accounts->create($request->validated(), $request->user());
        $staffUser = $result['user'];

        $auditLogger->record(
            request: $request,
            event: 'user',
            action: 'user.created',
            user: $request->user(),
            subject: $staffUser,
            description: 'Created staff account '.$staffUser->staff_id.'.',
            newValues: $this->auditValues($staffUser),
            statusCode: 201,
        );

        return redirect()
            ->route('admin.staff.show', $staffUser)
            ->with('status', 'Staff account created successfully.')
            ->with('temporary_password', $result['temporary_password']);
    }

    public function show(Request $request, User $staffUser, AuditLogger $auditLogger): View
    {
        Gate::authorize('view', $staffUser);
        $staffUser->load(['department', 'roles']);

        $auditLogger->record(
            request: $request,
            event: 'user',
            action: 'user.viewed',
            user: $request->user(),
            subject: $staffUser,
            description: 'Viewed staff account '.$staffUser->staff_id.'.',
        );

        return view('admin.staff.show', compact('staffUser'));
    }

    public function edit(User $staffUser): View
    {
        Gate::authorize('update', $staffUser);
        $staffUser->load(['department', 'roles']);

        return view('admin.staff.edit', [
            'staffUser' => $staffUser,
            ...$this->formOptions(),
        ]);
    }

    public function update(
        UpdateStaffUserRequest $request,
        User $staffUser,
        StaffAccountService $accounts,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        $oldValues = $this->auditValues($staffUser->loadMissing(['department', 'roles']));
        $staffUser = $accounts->update($staffUser, $request->validated(), $request->user());

        $auditLogger->record(
            request: $request,
            event: 'user',
            action: 'user.updated',
            user: $request->user(),
            subject: $staffUser,
            description: 'Updated staff account '.$staffUser->staff_id.'.',
            oldValues: $oldValues,
            newValues: $this->auditValues($staffUser),
        );

        return redirect()->route('admin.staff.show', $staffUser)
            ->with('status', 'Staff account updated successfully.');
    }

    public function deactivate(
        Request $request,
        User $staffUser,
        StaffAccountService $accounts,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        Gate::authorize('deactivate', $staffUser);
        $oldValues = $this->auditValues($staffUser->loadMissing(['department', 'roles']));
        $staffUser = $accounts->deactivate($staffUser, $request->user());

        $auditLogger->record(
            request: $request,
            event: 'user',
            action: 'user.deactivated',
            user: $request->user(),
            subject: $staffUser,
            description: 'Deactivated staff account '.$staffUser->staff_id.'.',
            oldValues: $oldValues,
            newValues: $this->auditValues($staffUser),
        );

        return back()->with('status', 'Staff account deactivated and active sessions revoked.');
    }

    public function reactivate(
        Request $request,
        User $staffUser,
        StaffAccountService $accounts,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        Gate::authorize('reactivate', $staffUser);
        $oldValues = $this->auditValues($staffUser->loadMissing(['department', 'roles']));
        $staffUser = $accounts->reactivate($staffUser);

        $auditLogger->record(
            request: $request,
            event: 'user',
            action: 'user.reactivated',
            user: $request->user(),
            subject: $staffUser,
            description: 'Reactivated staff account '.$staffUser->staff_id.'.',
            oldValues: $oldValues,
            newValues: $this->auditValues($staffUser),
        );

        return back()->with('status', 'Staff account reactivated successfully.');
    }

    public function resetPassword(
        Request $request,
        User $staffUser,
        StaffAccountService $accounts,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        Gate::authorize('resetPassword', $staffUser);
        $result = $accounts->resetTemporaryPassword($staffUser, $request->user());
        $staffUser = $result['user'];

        $auditLogger->record(
            request: $request,
            event: 'user',
            action: 'user.temporary_password_reset',
            user: $request->user(),
            subject: $staffUser,
            description: 'Issued a temporary password for staff account '.$staffUser->staff_id.'.',
            newValues: [
                'must_change_password' => true,
                'sessions_revoked' => config('session.driver') === 'database',
            ],
        );

        return back()
            ->with('status', 'Temporary password generated and active sessions revoked.')
            ->with('temporary_password', $result['temporary_password']);
    }

    /** @return array{departments: mixed, roles: mixed} */
    private function formOptions(): array
    {
        return [
            'departments' => Department::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'code']),
            'roles' => Role::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'slug']),
        ];
    }

    /** @return array<string, mixed> */
    private function auditValues(User $staffUser): array
    {
        $staffUser->loadMissing(['department', 'roles']);

        return [
            ...$staffUser->only([
                'staff_id', 'first_name', 'middle_name', 'last_name', 'email', 'phone', 'status',
                'must_change_password', 'deactivated_at',
            ]),
            'department' => $staffUser->department?->code,
            'roles' => $staffUser->roles->pluck('slug')->values()->all(),
        ];
    }
}
