@extends('layouts.authenticated')

@section('title', 'Diagnosis · '.$patient->patient_number)
@section('page-title', 'Diagnosis Record')

@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patients.show', $patient) }}">{{ $patient->patient_number }}</a></li>
            @if ($diagnosis->consultation)
                <li class="breadcrumb-item"><a href="{{ route('patients.consultations.show', [$patient, $diagnosis->consultation]) }}">Consultation</a></li>
            @endif
            <li class="breadcrumb-item active" aria-current="page">Diagnosis</li>
        </ol>
    </nav>

    <section class="diagnosis-hero">
        <div>
            <span class="patient-id-badge">{{ $diagnosis->diagnosis_code ?: 'Clinical diagnosis' }}</span>
            <h2>{{ $diagnosis->diagnosis_description }}</h2>
            <p>{{ $patient->full_name }} · {{ $patient->patient_number }}</p>
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <span class="diagnosis-badge diagnosis-badge--{{ $diagnosis->diagnosis_type }}">
                {{ config('diagnoses.types.'.$diagnosis->diagnosis_type, ucfirst($diagnosis->diagnosis_type)) }}
            </span>
            <span class="diagnosis-severity diagnosis-severity--{{ $diagnosis->severity }}">
                {{ config('diagnoses.severities.'.$diagnosis->severity, ucfirst($diagnosis->severity)) }}
            </span>
            @can('update', $diagnosis)
                <a class="btn btn-light" href="{{ route('patients.diagnoses.edit', [$patient, $diagnosis]) }}">
                    <i class="bi bi-pencil-fill me-1"></i> Edit diagnosis
                </a>
            @endcan
        </div>
    </section>

    <div class="row g-4 mt-1">
        <div class="col-xl-8">
            <section class="content-card h-100">
                <div class="content-card-header">
                    <div><span class="section-kicker">Clinical finding</span><h2>Diagnosis details</h2></div>
                </div>
                <dl class="consultation-detail-list">
                    <div><dt>Description</dt><dd>{{ $diagnosis->diagnosis_description }}</dd></div>
                    <div><dt>Clinical notes</dt><dd>{!! nl2br(e($diagnosis->notes ?: 'No additional notes recorded.')) !!}</dd></div>
                </dl>
            </section>
        </div>

        <div class="col-xl-4">
            <section class="content-card h-100">
                <div class="content-card-header">
                    <div><span class="section-kicker">Record metadata</span><h2>Accountability</h2></div>
                </div>
                <div class="access-summary">
                    <div><span>ICD-style code</span><strong>{{ $diagnosis->diagnosis_code ?: 'Not provided' }}</strong></div>
                    <div><span>Type</span><strong>{{ config('diagnoses.types.'.$diagnosis->diagnosis_type, ucfirst($diagnosis->diagnosis_type)) }}</strong></div>
                    <div><span>Severity</span><strong>{{ config('diagnoses.severities.'.$diagnosis->severity, ucfirst($diagnosis->severity)) }}</strong></div>
                    <div><span>Diagnosed</span><strong>{{ $diagnosis->diagnosed_at->format('d M Y, H:i') }}</strong></div>
                    <div><span>Doctor</span><strong>Dr. {{ $diagnosis->doctor?->first_name }} {{ $diagnosis->doctor?->last_name }}</strong></div>
                    <div><span>Staff ID</span><strong>{{ $diagnosis->doctor?->staff_id ?? 'Unavailable' }}</strong></div>
                </div>
            </section>
        </div>
    </div>

    @if ($diagnosis->consultation)
        <section class="content-card mt-4 diagnosis-linked-consultation">
            <div>
                <span class="section-kicker">Linked clinical encounter</span>
                <h2>{{ $diagnosis->consultation->chief_complaint }}</h2>
                <p>{{ $diagnosis->consultation->consulted_at->format('d M Y, H:i') }} · {{ ucfirst($diagnosis->consultation->status) }}</p>
            </div>
            <a class="btn btn-outline-primary" href="{{ route('patients.consultations.show', [$patient, $diagnosis->consultation]) }}">
                View consultation <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </section>
    @endif
@endsection
