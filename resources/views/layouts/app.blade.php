<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Secure cloud-based Electronic Health Record system for Nigerian hospitals.">
    <title>@yield('title', config('app.name'))</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container py-2">
            <a class="navbar-brand d-flex align-items-center gap-3 fw-bold" href="{{ route('home') }}">
                <span class="navbar-brand-mark" aria-hidden="true"><i class="bi bi-heart-pulse-fill"></i></span>
                <span>
                    <span class="d-block lh-1">CloudEHR NG</span>
                    <small class="d-block text-secondary fw-normal mt-1">Nigerian Hospital EHR</small>
                </span>
            </a>

            <div class="d-flex align-items-center gap-2">
                @auth
                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                        <i class="bi bi-grid me-1"></i> Dashboard
                    </a>
                @else
                    <a class="btn btn-outline-primary" href="{{ route('login') }}">
                        <i class="bi bi-shield-lock me-1"></i> Staff Login
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="container py-5 text-center footer-note">
        <p class="mb-1">CloudEHR NG &copy; <span data-current-year>{{ now()->year }}</span></p>
        <p class="mb-0">Final-year Cybersecurity Project — Secure Healthcare Information Management</p>
    </footer>
</body>
</html>
