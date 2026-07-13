<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') — {{ config('app.name') }}</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body class="auth-body">
    <main class="auth-shell">
        <section class="auth-brand-panel" aria-label="CloudEHR NG security information">
            <a class="auth-brand" href="{{ route('home') }}">
                <span class="navbar-brand-mark"><i class="bi bi-heart-pulse-fill"></i></span>
                <span>
                    <strong>CloudEHR NG</strong>
                    <small>Nigerian Hospital EHR</small>
                </span>
            </a>

            <div class="auth-brand-copy">
                <span class="auth-eyebrow"><i class="bi bi-shield-check"></i> Authorized healthcare personnel only</span>
                <h1>Secure access to connected patient care.</h1>
                <p>Protected authentication, encrypted sessions, role-based access and auditable activity for Nigerian hospital teams.</p>
            </div>

            <div class="auth-security-grid">
                <div><i class="bi bi-lock-fill"></i><span>Encrypted sessions</span></div>
                <div><i class="bi bi-person-badge-fill"></i><span>Role-controlled access</span></div>
                <div><i class="bi bi-journal-check"></i><span>Authentication audit trail</span></div>
            </div>
        </section>

        <section class="auth-form-panel">
            <div class="auth-form-wrap">
                @if (session('status'))
                    <div class="alert alert-success d-flex gap-2" role="status">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if (session('warning'))
                    <div class="alert alert-warning d-flex gap-2" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>{{ session('warning') }}</span>
                    </div>
                @endif

                @yield('content')
            </div>
        </section>
    </main>
</body>
</html>
