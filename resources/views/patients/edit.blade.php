@extends('layouts.authenticated')

@section('title', 'Edit '.$patient->patient_number)
@section('page-title', 'Edit Patient Demographics')

@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patients.index') }}">Patients</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patients.show', $patient) }}">{{ $patient->patient_number }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
    </nav>

    <div class="patient-page-header">
        <div>
            <span class="section-kicker">{{ $patient->patient_number }}</span>
            <h2>Update {{ $patient->full_name }}</h2>
            <p>Changes are validated and recorded in the audit trail.</p>
        </div>
        <a class="btn btn-outline-secondary" href="{{ route('patients.show', $patient) }}"><i class="bi bi-arrow-left me-1"></i> Patient record</a>
    </div>

    <form method="POST" action="{{ route('patients.update', $patient) }}" enctype="multipart/form-data" class="patient-form" novalidate>
        @csrf
        @method('PUT')
        @include('patients.partials.form', ['patient' => $patient])

        <div class="patient-form-actions">
            <a class="btn btn-outline-secondary" href="{{ route('patients.show', $patient) }}">Cancel</a>
            <button class="btn btn-primary" type="submit"><i class="bi bi-save-fill me-1"></i> Save changes</button>
        </div>
    </form>
@endsection
