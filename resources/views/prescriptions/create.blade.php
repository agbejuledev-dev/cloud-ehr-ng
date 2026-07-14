@extends('layouts.authenticated')

@section('title', 'New Prescription · '.$patient->patient_number)
@section('page-title', 'Create Prescription')

@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patients.show', $patient) }}">{{ $patient->patient_number }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patients.consultations.show', [$patient, $consultation]) }}">Consultation</a></li>
            <li class="breadcrumb-item active">New prescription</li>
        </ol>
    </nav>

    <section class="content-card prescription-form-card">
        <div class="content-card-header">
            <div>
                <span class="section-kicker">Medication order</span>
                <h2>Prescribe for {{ $patient->full_name }}</h2>
                <p>Consultation: {{ $consultation->chief_complaint }} · Dr. {{ $consultation->doctor?->first_name }} {{ $consultation->doctor?->last_name }}</p>
            </div>
            <span class="content-card-icon"><i class="bi bi-prescription2"></i></span>
        </div>

        <form method="POST" action="{{ route('patients.consultations.prescriptions.store', [$patient, $consultation]) }}">
            @csrf
            @include('prescriptions.partials.form')
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a class="btn btn-outline-secondary" href="{{ route('patients.consultations.show', [$patient, $consultation]) }}">Cancel</a>
                <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle me-1"></i> Create prescription</button>
            </div>
        </form>
    </section>
@endsection
