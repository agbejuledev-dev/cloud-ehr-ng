@extends('layouts.authenticated')

@section('title', 'Register Patient')
@section('page-title', 'Register Patient')

@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patients.index') }}">Patients</a></li>
            <li class="breadcrumb-item active" aria-current="page">Register patient</li>
        </ol>
    </nav>

    <div class="patient-page-header">
        <div>
            <span class="section-kicker">Health information management</span>
            <h2>Create a secure patient record</h2>
            <p>The patient ID is generated automatically after successful validation and saving.</p>
        </div>
        <a class="btn btn-outline-secondary" href="{{ route('patients.index') }}"><i class="bi bi-arrow-left me-1"></i> Patient list</a>
    </div>

    <form method="POST" action="{{ route('patients.store') }}" enctype="multipart/form-data" class="patient-form" novalidate>
        @csrf
        @include('patients.partials.form', ['patient' => null])

        <div class="patient-form-actions">
            <a class="btn btn-outline-secondary" href="{{ route('patients.index') }}">Cancel</a>
            <button class="btn btn-primary" type="submit"><i class="bi bi-person-check-fill me-1"></i> Register patient</button>
        </div>
    </form>
@endsection
