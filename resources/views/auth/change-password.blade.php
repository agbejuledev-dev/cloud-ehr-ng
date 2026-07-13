@extends('layouts.authenticated')

@section('title', 'Change Password')
@section('page-title', 'Change Password')

@section('content')
    <div class="content-grid content-grid-narrow">
        <section class="content-card">
            <div class="content-card-header">
                <div>
                    <h2>Update account password</h2>
                    <p>Changing your password signs out other active sessions linked to your account.</p>
                </div>
                <span class="content-card-icon"><i class="bi bi-key-fill"></i></span>
            </div>

            <form method="POST" action="{{ route('password.change.update') }}" class="row g-4">
                @csrf
                @method('PUT')

                <div class="col-12">
                    <label class="form-label" for="current_password">Current password</label>
                    <input class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" type="password" autocomplete="current-password" required>
                    @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="password">New password</label>
                    <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" autocomplete="new-password" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="password_confirmation">Confirm new password</label>
                    <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                </div>

                <div class="col-12">
                    <div class="password-requirements">
                        <strong>Password requirements</strong>
                        <span>Minimum 12 characters, uppercase, lowercase, number and symbol.</span>
                    </div>
                </div>

                <div class="col-12 d-flex justify-content-end">
                    <button class="btn btn-primary" type="submit"><i class="bi bi-shield-check me-2"></i> Update password</button>
                </div>
            </form>
        </section>
    </div>
@endsection
