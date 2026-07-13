@extends('layouts.authenticated')

@section('title', 'My Profile')
@section('page-title', 'My Profile')

@section('content')
    <div class="row g-4">
        <div class="col-xl-8">
            <section class="content-card">
                <div class="content-card-header">
                    <div><h2>Personal information</h2><p>Keep your staff contact information accurate.</p></div>
                    <span class="content-card-icon"><i class="bi bi-person-fill-gear"></i></span>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" class="row g-4">
                    @csrf
                    @method('PUT')

                    <div class="col-md-6">
                        <label class="form-label" for="first_name">First name</label>
                        <input class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" value="{{ old('first_name', $user->first_name) }}" required>
                        @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="middle_name">Middle name</label>
                        <input class="form-control @error('middle_name') is-invalid @enderror" id="middle_name" name="middle_name" value="{{ old('middle_name', $user->middle_name) }}">
                        @error('middle_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="last_name">Surname</label>
                        <input class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" value="{{ old('last_name', $user->last_name) }}" required>
                        @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="phone">Phone number</label>
                        <input class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" inputmode="tel">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="email">Email address</label>
                        <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 d-flex justify-content-end">
                        <button class="btn btn-primary" type="submit"><i class="bi bi-save-fill me-2"></i> Save profile</button>
                    </div>
                </form>
            </section>
        </div>

        <div class="col-xl-4">
            <section class="content-card staff-summary-card">
                <span class="staff-avatar">{{ strtoupper(substr($user->first_name ?: $user->name, 0, 1)) }}</span>
                <h2>{{ $user->name }}</h2>
                <p>{{ $user->roles->pluck('name')->join(', ') ?: 'Hospital Staff' }}</p>
                <dl>
                    <div><dt>Staff ID</dt><dd>{{ $user->staff_id }}</dd></div>
                    <div><dt>Department</dt><dd>{{ $user->department?->name ?? 'Not assigned' }}</dd></div>
                    <div><dt>Status</dt><dd><span class="badge text-bg-success">Active</span></dd></div>
                </dl>
            </section>
        </div>
    </div>
@endsection
