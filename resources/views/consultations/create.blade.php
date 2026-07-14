@extends('layouts.authenticated')

@section('title', 'New Consultation')
@section('page-title', 'New Consultation')

@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patients.show', $patient) }}">{{ $patient->patient_number }}</a></li>
            <li class="breadcrumb-item active">New consultation</li>
        </ol>
    </nav>

    <section class="patient-profile-hero patient-profile-hero--compact">
        <div class="patient-profile-photo">
            <span>{{ strtoupper(substr($patient->first_name, 0, 1).substr($patient->surname, 0, 1)) }}</span>
        </div>
        <div class="patient-profile-copy">
            <span class="patient-id-badge">{{ $patient->patient_number }}</span>
            <h2>{{ $patient->full_name }}</h2>
            <p>{{ ucfirst($patient->gender) }} · {{ $patient->age }} years</p>
        </div>
    </section>

    <section class="content-card mt-4">
        <div class="content-card-header">
            <div><span class="section-kicker">Doctor workspace</span><h2>Document consultation</h2><p>The record remains a draft until it is reviewed and signed.</p></div>
            <span class="content-card-icon"><i class="bi bi-clipboard2-pulse-fill"></i></span>
        </div>

        <form method="POST" action="{{ route('patients.consultations.store', $patient) }}">
            @csrf
            @include('consultations.partials.form')
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a class="btn btn-outline-secondary" href="{{ route('patients.show', $patient) }}">Cancel</a>
                <button class="btn btn-primary" type="submit"><i class="bi bi-save-fill me-1"></i> Save consultation draft</button>
            </div>
        </form>
    </section>
@endsection
