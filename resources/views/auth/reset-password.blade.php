@extends('layouts.guest')

@section('title', 'Create New Password')

@section('content')
    <div class="auth-heading">
        <span class="auth-heading-icon"><i class="bi bi-key-fill"></i></span>
        <div>
            <p class="text-primary fw-semibold mb-1">Secure account recovery</p>
            <h2 class="mb-2">Create a new password</h2>
            <p class="text-secondary mb-0">Use at least 12 characters with uppercase, lowercase, number and symbol.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="auth-form" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label class="form-label" for="email">Email address</label>
            <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="username" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div>
            <label class="form-label" for="password">New password</label>
            <div class="input-group auth-input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" autocomplete="new-password" required>
                <button class="btn btn-outline-secondary" type="button" data-password-toggle="#password" aria-label="Show password"><i class="bi bi-eye"></i></button>
            </div>
            @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div>
            <label class="form-label" for="password_confirmation">Confirm new password</label>
            <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
        </div>

        <button class="btn btn-primary btn-lg w-100" type="submit">
            <i class="bi bi-check-circle-fill me-2"></i> Reset password
        </button>
    </form>
@endsection
