@extends('layouts.authenticated')
@section('title', 'Add Staff Account')
@section('page-title', 'Add Staff Account')
@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.staff.index') }}">Staff management</a></li>
            <li class="breadcrumb-item active">Add staff account</li>
        </ol>
    </nav>

    <section class="content-card prescription-form-card">
        <div class="content-card-header">
            <div>
                <span class="section-kicker">Account provisioning</span>
                <h2>Create hospital staff account</h2>
                <p>A strong temporary password will be generated and shown once after the account is created.</p>
            </div>
            <span class="content-card-icon"><i class="bi bi-person-plus-fill"></i></span>
        </div>

        <form method="POST" action="{{ route('admin.staff.store') }}">
            @csrf
            @include('admin.staff.partials.form')
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a class="btn btn-outline-secondary" href="{{ route('admin.staff.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit"><i class="bi bi-person-plus-fill me-1"></i> Create account</button>
            </div>
        </form>
    </section>
@endsection
