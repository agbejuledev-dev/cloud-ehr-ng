@extends('layouts.guest')

@section('title', 'Forgot Password')

@section('content')
    <div class="auth-heading">
        <span class="auth-heading-icon"><i class="bi bi-envelope-lock"></i></span>
        <div>
            <p class="text-primary fw-semibold mb-1">Account recovery</p>
            <h2 class="mb-2">Reset your password</h2>
            <p class="text-secondary mb-0">Enter your registered email address. Reset instructions will be sent if the account exists.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('password.email') }}" class="auth-form" novalidate>
        @csrf
        <div>
            <label class="form-label" for="email">Email address</label>
            <div class="input-group auth-input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
            </div>
            @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <button class="btn btn-primary btn-lg w-100" type="submit">
            <i class="bi bi-send-fill me-2"></i> Send reset link
        </button>
    </form>

    <a class="auth-back-link" href="{{ route('login') }}"><i class="bi bi-arrow-left"></i> Return to staff login</a>
@endsection
