@extends('layouts.app')

@section('title', 'CloudEHR NG — Project Foundation')

@section('content')
<section class="hero-shell">
    <div class="container text-center">
        <span class="hero-kicker"><i class="bi bi-shield-check"></i> Secure healthcare foundation initialized</span>
        <h1 class="hero-title">Cloud-Based Electronic Health Records for Nigerian Hospitals</h1>
        <p class="hero-copy">
            The Laravel 12 foundation is ready. Database design, role-based access control, clinical workflows,
            audit logging, testing, reporting and cloud deployment will be implemented in the approved phases.
        </p>

        <div class="row justify-content-center mt-5">
            <div class="col-xl-9">
                <div class="status-card text-start">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                        <div>
                            <div class="d-flex align-items-center gap-2 fw-bold">
                                <span class="status-dot" aria-hidden="true"></span>
                                Application foundation operational
                            </div>
                            <p class="text-secondary mb-0 mt-2">Timezone: {{ config('app.timezone') }} · MySQL readiness monitoring enabled</p>
                        </div>
                        <a class="btn btn-primary" href="{{ route('health') }}">
                            <i class="bi bi-activity me-2"></i>Open health endpoint
                        </a>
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
                <div class="phase-icon"><i class="bi bi-diagram-3"></i></div>
                <h2 class="h5 mt-3">Modular Architecture</h2>
                <p class="text-secondary mb-0">A clean Laravel structure prepared for independent patient, clinical, laboratory, pharmacy, reporting and security modules.</p>
            </article>
        </div>
        <div class="col-md-6 col-xl-3">
            <article class="phase-card">
                <div class="phase-icon"><i class="bi bi-database-check"></i></div>
                <h2 class="h5 mt-3">MySQL Ready</h2>
                <p class="text-secondary mb-0">Strict MySQL configuration, UTF-8 support, InnoDB and environment-driven cloud database credentials.</p>
            </article>
        </div>
        <div class="col-md-6 col-xl-3">
            <article class="phase-card">
                <div class="phase-icon"><i class="bi bi-lock"></i></div>
                <h2 class="h5 mt-3">Secure Defaults</h2>
                <p class="text-secondary mb-0">Hashed passwords, encrypted server-side sessions, CSRF-ready AJAX and production cookie settings are established.</p>
            </article>
        </div>
        <div class="col-md-6 col-xl-3">
            <article class="phase-card">
                <div class="phase-icon"><i class="bi bi-cloud-check"></i></div>
                <h2 class="h5 mt-3">Cloud Prepared</h2>
                <p class="text-secondary mb-0">Health checks, environment separation, queues, object storage configuration and CI checks support later deployment.</p>
            </article>
        </div>
    </div>

    <div class="text-center mt-5">
        <span class="code-chip"><i class="bi bi-terminal"></i> composer run setup</span>
        <span class="code-chip ms-2"><i class="bi bi-play-circle"></i> composer run dev</span>
    </div>
</section>
@endsection
