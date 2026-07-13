@extends('layouts.guest')

@section('title', 'Staff Login')

@section('content')
    <div class="auth-heading">
        <span class="auth-heading-icon"><i class="bi bi-person-lock"></i></span>
        <div>
            <p class="text-primary fw-semibold mb-1">Staff authentication</p>
            <h2 class="mb-2">Welcome back</h2>
            <p class="text-secondary mb-0">Enter your hospital account credentials to continue.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('login.store') }}" class="auth-form" novalidate>
        @csrf

        <div>
            <label class="form-label" for="email">Email address</label>
            <div class="input-group auth-input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input
                    class="form-control @error('email') is-invalid @enderror"
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="username"
                    inputmode="email"
                    required
                    autofocus
                >
            </div>
            @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div>
            <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="form-label mb-0" for="password">Password</label>
                <a class="small text-decoration-none" href="{{ route('password.request') }}">Forgot password?</a>
            </div>
            <div class="input-group auth-input-group">
                <span class="input-group-text"><i class="bi bi-key"></i></span>
                <input
                    class="form-control @error('password') is-invalid @enderror"
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="current-password"
                    required
                >
                <button class="btn btn-outline-secondary" type="button" data-password-toggle="#password" aria-label="Show password">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="form-check">
            <input class="form-check-input" id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))>
            <label class="form-check-label" for="remember">Keep me signed in on this trusted device</label>
        </div>

        <button class="btn btn-primary btn-lg w-100" type="submit">
            <i class="bi bi-shield-lock-fill me-2"></i> Sign in securely
        </button>
    </form>

    <div class="auth-help-note">
        <i class="bi bi-info-circle-fill"></i>
        <span>Accounts are created by a hospital administrator. Contact ICT support if you cannot access your account.</span>
    </div>
@endsection
