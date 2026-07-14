@extends('layouts.authenticated')

@section('title', 'Consultation · '.$patient->patient_number)
@section('page-title', 'Consultation Record')

@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patients.show', $patient) }}">{{ $patient->patient_number }}</a></li>
            <li class="breadcrumb-item active">Consultation</li>
        </ol>
    </nav>

    <section class="consultation-hero">
        <div>
            <span class="appointment-status appointment-status--{{ $consultation->status === 'completed' ? 'completed' : 'scheduled' }}">{{ ucfirst($consultation->status) }}</span>
            <h2>{{ $patient->full_name }}</h2>
            <p>{{ $patient->patient_number }} · {{ $consultation->consulted_at->format('d M Y, H:i') }}</p>
        </div>
        <div class="d-flex gap-2">
            @can('update', $consultation)
                <a class="btn btn-outline-primary" href="{{ route('patients.consultations.edit', [$patient, $consultation]) }}"><i class="bi bi-pencil-fill me-1"></i> Edit draft</a>
            @endcan
            @can('sign', $consultation)
                <form method="POST" action="{{ route('patients.consultations.sign', [$patient, $consultation]) }}" onsubmit="return confirm('Sign and complete this consultation? It will become read-only.');">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-primary" type="submit"><i class="bi bi-patch-check-fill me-1"></i> Sign consultation</button>
                </form>
            @endcan
        </div>
    </section>

    <div class="row g-4 mt-1">
        <div class="col-xl-8">
            <section class="content-card">
                <div class="content-card-header"><div><span class="section-kicker">Clinical assessment</span><h2>Consultation details</h2></div></div>
                <dl class="consultation-detail-list">
                    <div><dt>Chief complaint</dt><dd>{{ $consultation->chief_complaint }}</dd></div>
                    <div><dt>Symptoms</dt><dd>{{ $consultation->symptoms ?: 'Not recorded' }}</dd></div>
                    <div><dt>Clinical notes</dt><dd>{!! nl2br(e($consultation->clinical_notes ?: 'Not recorded')) !!}</dd></div>
                    <div><dt>Treatment plan</dt><dd>{!! nl2br(e($consultation->treatment_plan ?: 'Not recorded')) !!}</dd></div>
                </dl>
            </section>
        </div>
        <div class="col-xl-4">
            <section class="content-card">
                <div class="content-card-header"><div><span class="section-kicker">Record metadata</span><h2>Accountability</h2></div></div>
                <div class="access-summary">
                    <div><span>Doctor</span><strong>Dr. {{ $consultation->doctor?->first_name }} {{ $consultation->doctor?->last_name }}</strong></div>
                    <div><span>Staff ID</span><strong>{{ $consultation->doctor?->staff_id ?? 'Unavailable' }}</strong></div>
                    <div><span>Follow-up</span><strong>{{ $consultation->follow_up_date?->format('d M Y') ?? 'Not scheduled' }}</strong></div>
                    <div><span>Signed</span><strong>{{ $consultation->signed_at?->format('d M Y, H:i') ?? 'Draft' }}</strong></div>
                    <div><span>Appointment</span><strong>{{ $consultation->appointment?->appointment_number ?? 'Walk-in consultation' }}</strong></div>
                </div>
            </section>
        </div>
    </div>
@endsection
