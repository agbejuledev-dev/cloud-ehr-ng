@extends('layouts.authenticated')
@section('title', 'Staff Management')
@section('page-title', 'Staff Management')
@section('content')
    <div class="patient-page-header">
        <div>
            <span class="section-kicker">Administration</span>
            <h2>Hospital staff accounts and access</h2>
            <p>Create staff accounts, assign one approved role, manage departments and control account access.</p>
        </div>
        @can('create', App\Models\User::class)
            <a class="btn btn-primary" href="{{ route('admin.staff.create') }}">
                <i class="bi bi-person-plus-fill me-1"></i> Add staff account
            </a>
        @endcan
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-4">
            <article class="metric-card metric-card--primary">
                <span class="metric-icon"><i class="bi bi-people-fill"></i></span>
                <div><span>Active staff</span><strong>{{ number_format($activeCount) }}</strong></div>
            </article>
        </div>
        <div class="col-sm-6 col-xl-4">
            <article class="metric-card metric-card--danger">
                <span class="metric-icon"><i class="bi bi-person-x-fill"></i></span>
                <div><span>Inactive accounts</span><strong>{{ number_format($inactiveCount) }}</strong></div>
            </article>
        </div>
        <div class="col-sm-6 col-xl-4">
            <article class="metric-card metric-card--warning">
                <span class="metric-icon"><i class="bi bi-key-fill"></i></span>
                <div><span>Temporary passwords</span><strong>{{ number_format($passwordChangeCount) }}</strong></div>
            </article>
        </div>
    </div>

    <section class="content-card patient-search-card">
        <form method="GET" action="{{ route('admin.staff.index') }}" class="row g-3 align-items-end">
            <div class="col-lg-4">
                <label class="form-label" for="q">Search staff</label>
                <input class="form-control" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Name, staff ID, email or phone">
            </div>
            <div class="col-md-4 col-lg-2">
                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">All statuses</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Active</option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Inactive</option>
                </select>
            </div>
            <div class="col-md-4 col-lg-2">
                <label class="form-label" for="role">Role</label>
                <select class="form-select" id="role" name="role">
                    <option value="">All roles</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->slug }}" @selected(($filters['role'] ?? '') === $role->slug)>{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-lg-2">
                <label class="form-label" for="department">Department</label>
                <select class="form-select" id="department" name="department">
                    <option value="">All departments</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->getKey() }}" @selected((string) ($filters['department'] ?? '') === (string) $department->getKey())>
                            {{ $department->code }} — {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2 d-flex gap-2">
                <button class="btn btn-primary flex-grow-1" type="submit">Filter</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.staff.index') }}" aria-label="Clear filters"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </section>

    <section class="content-card mt-4 p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table patient-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Staff member</th>
                        <th>Role</th>
                        <th>Department</th>
                        <th>Last login</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($staff as $staffUser)
                        <tr>
                            <td>
                                <strong>{{ $staffUser->name }}</strong><br>
                                <small>{{ $staffUser->staff_id }} · {{ $staffUser->email }}</small>
                            </td>
                            <td>{{ $staffUser->primaryRole()?->name ?? 'No role assigned' }}</td>
                            <td>{{ $staffUser->department?->code ?? '—' }}<br><small>{{ $staffUser->department?->name ?? 'Not assigned' }}</small></td>
                            <td>{{ $staffUser->last_login_at?->format('d M Y, H:i') ?? 'Never' }}</td>
                            <td>
                                <span class="prescription-status prescription-status--{{ $staffUser->isActive() ? 'dispensed' : 'cancelled' }}">
                                    {{ $staffUser->isActive() ? 'Active' : 'Inactive' }}
                                </span>
                                @if ($staffUser->must_change_password)
                                    <br><small class="text-warning-emphasis">Password change required</small>
                                @endif
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.staff.show', $staffUser) }}">Open</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <span><i class="bi bi-people"></i></span>
                                    <h3>No staff account found</h3>
                                    <p>Adjust the filters or create a new staff account.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($staff->hasPages())
            <div class="p-3 border-top">{{ $staff->links() }}</div>
        @endif
    </section>
@endsection
