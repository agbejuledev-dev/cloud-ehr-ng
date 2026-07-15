<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body class="app-body">
    @php
        $navigationRole = auth()->user()->primaryRole();
        $navigationRoleSlug = $navigationRole?->slug ?? 'hospital_staff';
    @endphp

    <div class="app-shell">
        <aside class="app-sidebar">
            <a class="app-sidebar-brand" href="{{ route('dashboard') }}">
                <span class="navbar-brand-mark"><i class="bi bi-heart-pulse-fill"></i></span>
                <span><strong>CloudEHR NG</strong><small>Hospital Workspace</small></span>
            </a>

            <nav class="app-nav" aria-label="Main navigation">
                <span class="app-nav-label">Workspace</span>
                <a class="app-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-grid-1x2-fill"></i><span>{{ $navigationRole?->name ?? 'Staff' }} Dashboard</span>
                </a>
                <a class="app-nav-link {{ request()->routeIs('search.*') ? 'active' : '' }}" href="{{ route('search.index') }}">
                    <i class="bi bi-search"></i><span>Global Search</span>
                </a>

                @can('viewAny', App\Models\Patient::class)
                    <span class="app-nav-label mt-4">Patient records</span>
                    <a class="app-nav-link {{ request()->routeIs('patients.index', 'patients.show', 'patients.edit') ? 'active' : '' }}" href="{{ route('patients.index') }}">
                        <i class="bi bi-person-vcard-fill"></i><span>Patients</span>
                    </a>
                    @can('create', App\Models\Patient::class)
                        <a class="app-nav-link {{ request()->routeIs('patients.create') ? 'active' : '' }}" href="{{ route('patients.create') }}">
                            <i class="bi bi-person-plus-fill"></i><span>Register Patient</span>
                        </a>
                    @endcan
                @endcan

                @can('viewAny', App\Models\Appointment::class)
                    <span class="app-nav-label mt-4">Care coordination</span>
                    <a class="app-nav-link {{ request()->routeIs('appointments.index', 'appointments.show', 'appointments.edit') ? 'active' : '' }}" href="{{ route('appointments.index') }}">
                        <i class="bi bi-calendar2-week-fill"></i><span>Appointments</span>
                    </a>
                    @can('create', App\Models\Appointment::class)
                        <a class="app-nav-link {{ request()->routeIs('appointments.create') ? 'active' : '' }}" href="{{ route('appointments.create') }}">
                            <i class="bi bi-calendar-plus-fill"></i><span>Schedule Appointment</span>
                        </a>
                    @endcan
                @endcan

                @can('viewAny', App\Models\LaboratoryTest::class)
                    <span class="app-nav-label mt-4">Laboratory</span>
                    <a class="app-nav-link {{ request()->routeIs('laboratory.*', 'patients.consultations.laboratory-tests.*') ? 'active' : '' }}" href="{{ route('laboratory.index') }}">
                        <i class="bi bi-clipboard2-pulse-fill"></i><span>Laboratory Queue</span>
                    </a>
                @endcan

                @can('viewAny', App\Models\Prescription::class)
                    <span class="app-nav-label mt-4">Pharmacy</span>
                    <a class="app-nav-link {{ request()->routeIs('prescriptions.*', 'patients.prescriptions.*', 'patients.consultations.prescriptions.*') ? 'active' : '' }}" href="{{ route('prescriptions.index') }}">
                        <i class="bi bi-prescription2"></i><span>Prescriptions</span>
                    </a>
                    @can('viewAny', App\Models\Drug::class)
                        <a class="app-nav-link {{ request()->routeIs('drugs.*') ? 'active' : '' }}" href="{{ route('drugs.index') }}">
                            <i class="bi bi-capsule-pill"></i><span>Drug Inventory</span>
                        </a>
                    @endcan
                @elsecan('viewAny', App\Models\Drug::class)
                    <span class="app-nav-label mt-4">Pharmacy</span>
                    <a class="app-nav-link {{ request()->routeIs('drugs.*') ? 'active' : '' }}" href="{{ route('drugs.index') }}">
                        <i class="bi bi-capsule-pill"></i><span>Drug Inventory</span>
                    </a>
                @endcan

                @if ($navigationRoleSlug === 'administrator')
                    <span class="app-nav-label mt-4">Administration</span>
                    <a class="app-nav-link {{ request()->routeIs('admin.staff.*') ? 'active' : '' }}" href="{{ route('admin.staff.index') }}">
                        <i class="bi bi-people-fill"></i><span>Staff Management</span>
                    </a>                    <a class="app-nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                        <i class="bi bi-bar-chart-line-fill"></i><span>Reports & Exports</span>
                    </a>
                    <a class="app-nav-link {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}" href="{{ route('audit-logs.index') }}">
                        <i class="bi bi-shield-check"></i><span>Audit & Activity</span>
                    </a>
                    <a class="app-nav-link {{ request()->routeIs('health') ? 'active' : '' }}" href="{{ route('health') }}" target="_blank" rel="noopener">
                        <i class="bi bi-activity"></i><span>System Health</span>
                    </a>
                @endif

                <span class="app-nav-label mt-4">Account</span>
                <a class="app-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                    <i class="bi bi-person-circle"></i><span>My Profile</span>
                </a>
                <a class="app-nav-link {{ request()->routeIs('password.change.*') ? 'active' : '' }}" href="{{ route('password.change.edit') }}">
                    <i class="bi bi-key-fill"></i><span>Change Password</span>
                </a>
            </nav>

            <div class="app-sidebar-user">
                <span class="avatar-initials">{{ strtoupper(substr(auth()->user()->first_name ?: auth()->user()->name, 0, 1)) }}</span>
                <div class="min-w-0">
                    <strong class="text-truncate d-block">{{ auth()->user()->name }}</strong>
                    <small class="text-truncate d-block">{{ auth()->user()->staff_id }}</small>
                    <span class="sidebar-role-badge">{{ $navigationRole?->name ?? 'Hospital Staff' }}</span>
                </div>
            </div>
        </aside>

        <div class="app-main">
            <header class="app-topbar">
                <div>
                    <p class="topbar-kicker mb-1">Cloud-Based Electronic Health Record</p>
                    <h1 class="topbar-title mb-0">@yield('page-title', 'Dashboard')</h1>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <form method="GET" action="{{ route('search.index') }}" class="topbar-search d-none d-xl-flex">
                        <i class="bi bi-search"></i>
                        <input name="q" minlength="2" maxlength="100" value="{{ request('q') }}" placeholder="Search records" aria-label="Search hospital records" required>
                    </form>
                    <span class="secure-session-badge"><i class="bi bi-shield-lock-fill"></i> Secure session</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-danger btn-sm" type="submit">
                            <i class="bi bi-box-arrow-right me-1"></i> Sign out
                        </button>
                    </form>
                </div>
            </header>

            <main class="app-content">
                @if (session('status'))
                    <div class="alert alert-success d-flex gap-2" role="status">
                        <i class="bi bi-check-circle-fill"></i><span>{{ session('status') }}</span>
                    </div>
                @endif

                @if (session('warning'))
                    <div class="alert alert-warning d-flex gap-2" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i><span>{{ session('warning') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
