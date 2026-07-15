@extends('layouts.authenticated')
@section('title', 'Staff Account')
@section('page-title', 'Staff Account')
@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.staff.index') }}">Staff management</a></li>
            <li class="breadcrumb-item active">{{ $staffUser->staff_id }}</li>
        </ol>
    </nav>

    @if (session('temporary_password'))
        <div class="temporary-password-panel mb-4" role="alert">
            <div>
                <span class="section-kicker">One-time credential</span>
                <h2>Temporary password</h2>
                <p>Share this securely with the staff member. It will not be displayed again after leaving this page.</p>
            </div>
            <code>{{ session('temporary_password') }}</code>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="patient-page-header">
        <div>
            <span class="section-kicker">{{ $staffUser->primaryRole()?->name ?? 'Hospital staff' }}</span>
            <h2>{{ $staffUser->name }}</h2>
            <p>{{ $staffUser->staff_id }} · {{ $staffUser->email }}</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            @can('update', $staffUser)
                <a class="btn btn-outline-primary" href="{{ route('admin.staff.edit', $staffUser) }}"><i class="bi bi-pencil-square me-1"></i> Edit account</a>
            @endcan
            @can('resetPassword', $staffUser)
                @if (! auth()->user()->is($staffUser))
                    <form method="POST" action="{{ route('admin.staff.reset-password', $staffUser) }}">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-outline-warning" type="submit"><i class="bi bi-key-fill me-1"></i> Reset temporary password</button>
                    </form>
                @endif
            @endcan
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <section class="content-card h-100">
                <div class="content-card-header">
                    <div><span class="section-kicker">Account details</span><h2>Identity and assignment</h2></div>
                    <span class="content-card-icon"><i class="bi bi-person-vcard-fill"></i></span>
                </div>
                <div class="row g-4">
                    <div class="col-md-6"><small class="text-secondary d-block">Full name</small><strong>{{ $staffUser->name }}</strong></div>
                    <div class="col-md-6"><small class="text-secondary d-block">Staff ID</small><strong>{{ $staffUser->staff_id }}</strong></div>
                    <div class="col-md-6"><small class="text-secondary d-block">Email</small><strong>{{ $staffUser->email }}</strong></div>
                    <div class="col-md-6"><small class="text-secondary d-block">Phone</small><strong>{{ $staffUser->phone ?: 'Not recorded' }}</strong></div>
                    <div class="col-md-6"><small class="text-secondary d-block">Department</small><strong>{{ $staffUser->department?->name ?? 'Not assigned' }}</strong></div>
                    <div class="col-md-6"><small class="text-secondary d-block">Role</small><strong>{{ $staffUser->primaryRole()?->name ?? 'Not assigned' }}</strong></div>
                    <div class="col-md-6"><small class="text-secondary d-block">Last login</small><strong>{{ $staffUser->last_login_at?->format('d M Y, H:i') ?? 'Never' }}</strong></div>
                    <div class="col-md-6"><small class="text-secondary d-block">Password state</small><strong>{{ $staffUser->must_change_password ? 'Temporary password — change required' : 'Password established' }}</strong></div>
                </div>
            </section>
        </div>
        <div class="col-xl-4">
            <section class="content-card h-100">
                <div class="content-card-header">
                    <div><span class="section-kicker">Access control</span><h2>Account status</h2></div>
                    <span class="content-card-icon"><i class="bi bi-shield-lock-fill"></i></span>
                </div>
                <div class="mb-4">
                    <span class="prescription-status prescription-status--{{ $staffUser->isActive() ? 'dispensed' : 'cancelled' }}">
                        {{ $staffUser->isActive() ? 'Active account' : 'Inactive account' }}
                    </span>
                    @if ($staffUser->deactivated_at)
                        <p class="text-secondary mt-2 mb-0">Deactivated {{ $staffUser->deactivated_at->format('d M Y, H:i') }}</p>
                    @endif
                </div>

                @can('deactivate', $staffUser)
                    @if ($staffUser->isActive() && ! auth()->user()->is($staffUser))
                        <form method="POST" action="{{ route('admin.staff.deactivate', $staffUser) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-danger w-100" type="submit"><i class="bi bi-person-x-fill me-1"></i> Deactivate account</button>
                        </form>
                        <p class="small text-secondary mt-2 mb-0">Deactivation immediately revokes database-backed sessions.</p>
                    @elseif (! $staffUser->isActive())
                        <form method="POST" action="{{ route('admin.staff.reactivate', $staffUser) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-success w-100" type="submit"><i class="bi bi-person-check-fill me-1"></i> Reactivate account</button>
                        </form>
                    @else
                        <p class="small text-secondary mb-0">Your own administrator account cannot be deactivated here.</p>
                    @endif
                @endcan
            </section>
        </div>
    </div>
@endsection
