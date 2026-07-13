@extends('layouts.app')

@section('title', 'CloudEHR NG — Secure Hospital EHR')

@section('content')
<section class="hero-shell">
    <div class="container text-center">
        <span class="hero-kicker"><i class="bi bi-shield-check"></i> Secure staff authentication operational</span>
        <h1 class="hero-title">Cloud-Based Electronic Health Records for Nigerian Hospitals</h1>
        <p class="hero-copy">
            CloudEHR NG now provides a normalized healthcare database, protected staff login, password recovery,
            role-based authorization, secure account management and auditable authentication activity.
        </p>

        <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 mt-4">
            <a class="btn btn-primary btn-lg" href="{{ route('login') }}">
                <i class="bi bi-person-lock me-2"></i>Open Staff Login
            </a>
            <a class="btn btn-outline-primary btn-lg" href="{{ route('health') }}">
                <i class="bi bi-activity me-2"></i>View Health Endpoint
            </a>
        </div>

        <div class="row justify-content-center mt-5">
            <div class="col-xl-9">
                <div class="status-card text-start">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                        <div>
                            <div class="d-flex align-items-center gap-2 fw-bold">
                                <span class="status-dot" aria-hidden="true"></span>
                                Application, database and authentication services operational
                            </div>
                            <p class="text-secondary mb-0 mt-2">Timezone: {{ config('app.timezone') }} · MySQL connectivity and encrypted sessions enabled</p>
                        </div>
                        <span class="badge rounded-pill text-bg-success px-3 py-2"><i class="bi bi-check-circle-fill me-1"></i> Phase 3</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container pb-5">
    <div class="row g-4">
        <div class="col-md-6 col-xl-3">
            <article class="phase-card">
                <div class="phase-icon"><i class="bi bi-person-check-fill"></i></div>
                <h2 class="h5 mt-3">Secure Authentication</h2>
                <p class="text-secondary mb-0">Login, logout, remember-me, rate limiting, inactive-account blocking and secure session regeneration.</p>
            </article>
        </div>
        <div class="col-md-6 col-xl-3">
            <article class="phase-card">
                <div class="phase-icon"><i class="bi bi-key-fill"></i></div>
                <h2 class="h5 mt-3">Password Recovery</h2>
                <p class="text-secondary mb-0">Generic recovery responses, expiring reset tokens and strong password requirements protect staff accounts.</p>
            </article>
        </div>
        <div class="col-md-6 col-xl-3">
            <article class="phase-card">
                <div class="phase-icon"><i class="bi bi-person-badge-fill"></i></div>
                <h2 class="h5 mt-3">Role-Based Access</h2>
                <p class="text-secondary mb-0">Administrator, doctor, nurse, records, laboratory and pharmacy permissions are enforced by middleware.</p>
            </article>
        </div>
        <div class="col-md-6 col-xl-3">
            <article class="phase-card">
                <div class="phase-icon"><i class="bi bi-journal-check"></i></div>
                <h2 class="h5 mt-3">Audit Trail</h2>
                <p class="text-secondary mb-0">Login, logout, failed attempts, password recovery and profile changes are recorded with request metadata.</p>
            </article>
        </div>
    </div>
</section>
@endsection
