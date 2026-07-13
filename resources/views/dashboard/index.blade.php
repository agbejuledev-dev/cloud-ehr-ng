@extends('layouts.authenticated')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <section class="dashboard-welcome">
        <div>
            <span class="dashboard-kicker"><i class="bi bi-sun-fill"></i> {{ now()->format('l, j F Y') }}</span>
            <h2>Welcome, {{ $user->first_name ?: $user->name }}.</h2>
            <p>Your secure CloudEHR NG workspace is ready. Clinical modules will appear here as their implementation phases are completed.</p>
        </div>
        <div class="role-display">
            <span>Signed in as</span>
            <strong>{{ $primaryRole?->name ?? 'Hospital Staff' }}</strong>
        </div>
    </section>

    <div class="row g-4 mt-1">
        <div class="col-md-6 col-xl-3">
            <article class="metric-card">
                <span class="metric-icon"><i class="bi bi-person-vcard-fill"></i></span>
                <div><span>Staff ID</span><strong>{{ $user->staff_id }}</strong></div>
            </article>
        </div>
        <div class="col-md-6 col-xl-3">
            <article class="metric-card">
                <span class="metric-icon"><i class="bi bi-building-fill"></i></span>
                <div><span>Department</span><strong>{{ $user->department?->name ?? 'Not assigned' }}</strong></div>
            </article>
        </div>
        <div class="col-md-6 col-xl-3">
            <article class="metric-card">
                <span class="metric-icon"><i class="bi bi-clock-history"></i></span>
                <div><span>Last login</span><strong>{{ $user->last_login_at?->format('d M, H:i') ?? 'First login' }}</strong></div>
            </article>
        </div>
        <div class="col-md-6 col-xl-3">
            <article class="metric-card">
                <span class="metric-icon"><i class="bi bi-check-circle-fill"></i></span>
                <div><span>Account</span><strong class="text-success">Active</strong></div>
            </article>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-xl-8">
            <section class="content-card h-100">
                <div class="content-card-header">
                    <div>
                        <h2>Phase 3 authentication controls</h2>
                        <p>Security controls currently protecting this account and session.</p>
                    </div>
                    <span class="content-card-icon"><i class="bi bi-shield-lock-fill"></i></span>
                </div>
                <div class="security-control-list">
                    <div><i class="bi bi-check2-circle"></i><span><strong>Rate-limited login</strong><small>Repeated failed attempts are temporarily blocked and audited.</small></span></div>
                    <div><i class="bi bi-check2-circle"></i><span><strong>Encrypted database session</strong><small>Session data is protected and expires after inactivity.</small></span></div>
                    <div><i class="bi bi-check2-circle"></i><span><strong>Role-based authorization</strong><small>Access is granted according to hospital staff permissions.</small></span></div>
                    <div><i class="bi bi-check2-circle"></i><span><strong>Authentication audit trail</strong><small>Login, logout, failures and password events are recorded.</small></span></div>
                </div>
            </section>
        </div>
        <div class="col-xl-4">
            <section class="content-card h-100">
                <div class="content-card-header">
                    <div><h2>Quick actions</h2><p>Manage your secure account.</p></div>
                </div>
                <div class="quick-action-list">
                    <a href="{{ route('profile.edit') }}"><i class="bi bi-person-lines-fill"></i><span>Edit profile</span><i class="bi bi-chevron-right"></i></a>
                    <a href="{{ route('password.change.edit') }}"><i class="bi bi-key-fill"></i><span>Change password</span><i class="bi bi-chevron-right"></i></a>
                    <a href="{{ route('health') }}" target="_blank" rel="noopener"><i class="bi bi-activity"></i><span>System health</span><i class="bi bi-box-arrow-up-right"></i></a>
                </div>
            </section>
        </div>
    </div>
@endsection
