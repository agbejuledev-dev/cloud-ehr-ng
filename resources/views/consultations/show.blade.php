@extends('layouts.authenticated')

@section('title', 'Consultation · '.$patient->patient_number)
@section('page-title', 'Consultation Record')

@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patients.show', $patient) }}">{{ $patient->patient_number }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Consultation</li>
        </ol>
    </nav>

    <section class="consultation-hero">
        <div>
            <span class="appointment-status appointment-status--{{ $consultation->status === 'completed' ? 'completed' : 'scheduled' }}">{{ ucfirst($consultation->status) }}</span>
            <h2>{{ $patient->full_name }}</h2>
            <p>{{ $patient->patient_number }} · {{ $consultation->consulted_at->format('d M Y, H:i') }}</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @can('create', [App\Models\Diagnosis::class, $consultation])
                <a class="btn btn-light" href="{{ route('patients.consultations.diagnoses.create', [$patient, $consultation]) }}">
                    <i class="bi bi-clipboard2-check-fill me-1"></i> Add diagnosis
                </a>
            @endcan
            @can('create', [App\Models\LaboratoryTest::class, $consultation])
                <a class="btn btn-light" href="{{ route('patients.consultations.laboratory-tests.create', [$patient, $consultation]) }}">
                    <i class="bi bi-clipboard2-pulse-fill me-1"></i> Request laboratory test
                </a>
            @endcan
            @can('create', [App\Models\Prescription::class, $consultation])
                <a class="btn btn-light" href="{{ route('patients.consultations.prescriptions.create', [$patient, $consultation]) }}">
                    <i class="bi bi-prescription2 me-1"></i> Add prescription
                </a>
            @endcan
            @can('update', $consultation)
                <a class="btn btn-outline-light" href="{{ route('patients.consultations.edit', [$patient, $consultation]) }}">
                    <i class="bi bi-pencil-fill me-1"></i> Edit draft
                </a>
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
            <section class="content-card h-100">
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
            <section class="content-card h-100">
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

    @can('viewAny', App\Models\Diagnosis::class)
        <section class="content-card mt-4">
            <div class="content-card-header">
                <div>
                    <span class="section-kicker">Clinical decisions</span>
                    <h2>Diagnoses</h2>
                    <p>{{ $consultation->diagnoses->count() }} diagnosis record(s) linked to this consultation.</p>
                </div>
                @can('create', [App\Models\Diagnosis::class, $consultation])
                    <a class="btn btn-sm btn-primary" href="{{ route('patients.consultations.diagnoses.create', [$patient, $consultation]) }}">
                        <i class="bi bi-plus-lg me-1"></i> Record diagnosis
                    </a>
                @endcan
            </div>

            <div class="diagnosis-list">
                @forelse ($consultation->diagnoses as $diagnosis)
                    <article class="diagnosis-list-card">
                        <div class="diagnosis-list-main">
                            <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                                <span class="diagnosis-code">{{ $diagnosis->diagnosis_code ?: 'No code' }}</span>
                                <span class="diagnosis-badge diagnosis-badge--{{ $diagnosis->diagnosis_type }}">
                                    {{ config('diagnoses.types.'.$diagnosis->diagnosis_type, ucfirst($diagnosis->diagnosis_type)) }}
                                </span>
                                <span class="diagnosis-severity diagnosis-severity--{{ $diagnosis->severity }}">
                                    {{ config('diagnoses.severities.'.$diagnosis->severity, ucfirst($diagnosis->severity)) }}
                                </span>
                            </div>
                            <h3>{{ $diagnosis->diagnosis_description }}</h3>
                            <p>Dr. {{ $diagnosis->doctor?->first_name }} {{ $diagnosis->doctor?->last_name }} · {{ $diagnosis->diagnosed_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('patients.diagnoses.show', [$patient, $diagnosis]) }}">View</a>
                            @can('update', $diagnosis)
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('patients.diagnoses.edit', [$patient, $diagnosis]) }}">Edit</a>
                            @endcan
                        </div>
                    </article>
                @empty
                    <div class="empty-state empty-state--compact">
                        <span><i class="bi bi-clipboard2-x"></i></span>
                        <h3>No diagnosis recorded</h3>
                        <p>A diagnosis can be added while this consultation remains in draft.</p>
                    </div>
                @endforelse
            </div>
        </section>
    @endcan


    @can('viewAny', App\Models\LaboratoryTest::class)
        <section class="content-card mt-4">
            <div class="content-card-header"><div><span class="section-kicker">Diagnostic investigations</span><h2>Laboratory requests</h2><p>{{ $consultation->laboratoryTests->count() }} request(s) linked to this consultation.</p></div>@can('create', [App\Models\LaboratoryTest::class, $consultation])<a class="btn btn-sm btn-primary" href="{{ route('patients.consultations.laboratory-tests.create', [$patient, $consultation]) }}"><i class="bi bi-plus-lg me-1"></i> Request test</a>@endcan</div>
            <div class="diagnosis-list">@forelse($consultation->laboratoryTests as $test)<article class="diagnosis-list-card"><div class="diagnosis-list-main"><div class="d-flex flex-wrap gap-2 align-items-center mb-2"><span class="diagnosis-code">{{ $test->request_number }}</span><span class="laboratory-priority laboratory-priority--{{ $test->priority }}">{{ config('laboratory.priorities.'.$test->priority, ucfirst($test->priority)) }}</span><span class="laboratory-status laboratory-status--{{ $test->status }}">{{ config('laboratory.statuses.'.$test->status, ucfirst($test->status)) }}</span></div><h3>{{ $test->test_name }}</h3><p>{{ $test->requested_at->format('d M Y, H:i') }} · {{ config('laboratory.specimen_types.'.$test->specimen_type, ucfirst($test->specimen_type)) }}</p></div><a class="btn btn-sm btn-outline-primary" href="{{ route('laboratory.show',$test) }}">Open</a></article>@empty<div class="empty-state empty-state--compact"><span><i class="bi bi-clipboard2-x"></i></span><h3>No laboratory request recorded</h3><p>A request can be added while this consultation remains in draft.</p></div>@endforelse</div>
        </section>
    @endcan

    @can('viewAny', App\Models\Prescription::class)
        <section class="content-card mt-4">
            <div class="content-card-header">
                <div>
                    <span class="section-kicker">Medication plan</span>
                    <h2>Prescriptions</h2>
                    <p>{{ $consultation->prescriptions->count() }} medication order(s) linked to this consultation.</p>
                </div>
                @can('create', [App\Models\LaboratoryTest::class, $consultation])
                <a class="btn btn-light" href="{{ route('patients.consultations.laboratory-tests.create', [$patient, $consultation]) }}">
                    <i class="bi bi-clipboard2-pulse-fill me-1"></i> Request laboratory test
                </a>
            @endcan
            @can('create', [App\Models\Prescription::class, $consultation])
                    <a class="btn btn-sm btn-primary" href="{{ route('patients.consultations.prescriptions.create', [$patient, $consultation]) }}">
                        <i class="bi bi-plus-lg me-1"></i> Add prescription
                    </a>
                @endcan
            </div>
            <div class="diagnosis-list">
                @forelse($consultation->prescriptions as $prescription)
                    <article class="diagnosis-list-card">
                        <div class="diagnosis-list-main">
                            <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                                <span class="diagnosis-code">{{ $prescription->prescription_number }}</span>
                                <span class="prescription-status prescription-status--{{ $prescription->status }}">{{ config('pharmacy.prescription_statuses.'.$prescription->status, ucfirst($prescription->status)) }}</span>
                            </div>
                            <h3>{{ $prescription->drug_name }}</h3>
                            <p>{{ $prescription->dosage }} · {{ $prescription->frequency }} · {{ $prescription->duration }} · Qty {{ $prescription->quantity ?? '—' }}</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('patients.prescriptions.show', [$patient, $prescription]) }}">View</a>
                            @can('update', $prescription)
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('patients.prescriptions.edit', [$patient, $prescription]) }}">Edit</a>
                            @endcan
                        </div>
                    </article>
                @empty
                    <div class="empty-state empty-state--compact"><span><i class="bi bi-prescription2"></i></span><h3>No prescription recorded</h3><p>A medication order can be added while this consultation remains in draft.</p></div>
                @endforelse
            </div>
        </section>
    @endcan

@endsection
