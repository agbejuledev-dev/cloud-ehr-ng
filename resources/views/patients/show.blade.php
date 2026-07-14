@extends('layouts.authenticated')

@section('title', $patient->patient_number)
@section('page-title', 'Patient Record')

@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patients.index') }}">Patients</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $patient->patient_number }}</li>
        </ol>
    </nav>

    <section class="patient-profile-hero">
        <div class="patient-profile-photo">
            @if ($patient->passport_path)
                <img src="{{ route('patients.passport', $patient) }}" alt="Passport photograph for {{ $patient->full_name }}">
            @else
                <span>{{ strtoupper(substr($patient->first_name, 0, 1).substr($patient->surname, 0, 1)) }}</span>
            @endif
        </div>
        <div class="patient-profile-copy">
            <span class="patient-id-badge">{{ $patient->patient_number }}</span>
            <h2>{{ $patient->full_name }}</h2>
            <p>{{ ucfirst($patient->gender) }} · {{ $patient->age }} years · Born {{ $patient->date_of_birth->format('d M Y') }}</p>
            <div class="patient-profile-tags">
                <span><i class="bi bi-geo-alt-fill"></i> {{ $patient->state }}, {{ $patient->local_government }}</span>
                <span><i class="bi bi-droplet-fill"></i> {{ $patient->blood_group ?: 'Blood group unknown' }}</span>
                <span><i class="bi bi-shield-check"></i> Registered {{ $patient->registration_date->format('d M Y') }}</span>
            </div>
        </div>
        <div class="patient-profile-actions">
            @can('create', App\Models\Appointment::class)
                <a class="btn btn-primary" href="{{ route('appointments.create', ['patient' => $patient->public_id]) }}"><i class="bi bi-calendar-plus-fill me-1"></i> Schedule appointment</a>
            @endcan
            @can('create', App\Models\Consultation::class)
                <a class="btn btn-primary" href="{{ route('patients.consultations.create', $patient) }}"><i class="bi bi-clipboard2-pulse-fill me-1"></i> New consultation</a>
            @endcan
            @can('viewAny', App\Models\MedicalHistory::class)
                <a class="btn btn-primary" href="{{ route('patients.clinical-records.index', $patient) }}"><i class="bi bi-clipboard2-pulse-fill me-1"></i> Clinical records</a>
            @endcan
            @can('update', $patient)
                <a class="btn btn-outline-primary" href="{{ route('patients.edit', $patient) }}"><i class="bi bi-pencil-fill me-1"></i> Edit demographics</a>
            @endcan
            <a class="btn btn-outline-secondary" href="{{ route('patients.index') }}"><i class="bi bi-arrow-left me-1"></i> Patient list</a>
        </div>
    </section>

    <div class="row g-4 mt-1">
        <div class="col-xl-8">
            <section class="content-card h-100">
                <div class="content-card-header"><div><span class="section-kicker">Demographics</span><h2>Patient information</h2><p>Core identity and contact information.</p></div></div>
                <dl class="patient-detail-grid">
                    <div><dt>Full name</dt><dd>{{ $patient->full_name }}</dd></div>
                    <div><dt>Patient ID</dt><dd>{{ $patient->patient_number }}</dd></div>
                    <div><dt>Gender</dt><dd>{{ ucfirst($patient->gender) }}</dd></div>
                    <div><dt>Date of birth</dt><dd>{{ $patient->date_of_birth->format('d F Y') }} ({{ $patient->age }} years)</dd></div>
                    <div><dt>Phone</dt><dd>{{ $patient->phone ?: 'Not provided' }}</dd></div>
                    <div><dt>Email</dt><dd>{{ $patient->email ?: 'Not provided' }}</dd></div>
                    <div class="wide"><dt>Address</dt><dd>{{ $patient->address }}</dd></div>
                    <div><dt>State</dt><dd>{{ $patient->state }}</dd></div>
                    <div><dt>Local government</dt><dd>{{ $patient->local_government }}</dd></div>
                    <div><dt>Marital status</dt><dd>{{ $patient->marital_status ? ucfirst($patient->marital_status) : 'Not provided' }}</dd></div>
                    <div><dt>Occupation</dt><dd>{{ $patient->occupation ?: 'Not provided' }}</dd></div>
                    <div><dt>Religion</dt><dd>{{ $patient->religion ?: 'Not provided' }}</dd></div>
                    <div><dt>Nationality</dt><dd>{{ $patient->nationality }}</dd></div>
                    <div><dt>Blood group</dt><dd>{{ $patient->blood_group ?: 'Unknown' }}</dd></div>
                    <div><dt>Genotype</dt><dd>{{ $patient->genotype ?: 'Unknown' }}</dd></div>
                </dl>
            </section>
        </div>

        <div class="col-xl-4">
            <section class="content-card h-100">
                <div class="content-card-header"><div><span class="section-kicker">Record summary</span><h2>Clinical activity</h2><p>Linked clinical records created across modules.</p></div></div>
                <div class="patient-record-counts">
                    <div><span>Appointments</span><strong>{{ $patient->appointments_count }}</strong></div>
                    <div><span>Medical histories</span><strong>{{ $patient->medical_histories_count }}</strong></div>
                    <div><span>Vital-sign entries</span><strong>{{ $patient->vital_signs_count }}</strong></div>
                    <div><span>Nursing notes</span><strong>{{ $patient->nursing_notes_count }}</strong></div>
                    <div><span>Consultations</span><strong>{{ $patient->consultations_count }}</strong></div>
                    <div><span>Diagnoses</span><strong>{{ $patient->diagnoses_count }}</strong></div>
                    <div><span>Prescriptions</span><strong>{{ $patient->prescriptions_count }}</strong></div>
                    <div><span>Laboratory tests</span><strong>{{ $patient->laboratory_tests_count }}</strong></div>
                </div>
                <div class="access-summary mt-4">
                    <div><span>Registered by</span><strong>{{ $patient->registeredBy?->first_name }} {{ $patient->registeredBy?->last_name }}</strong></div>
                    <div><span>Staff ID</span><strong>{{ $patient->registeredBy?->staff_id ?? 'System' }}</strong></div>
                    <div><span>Last updated</span><strong>{{ $patient->updated_at->format('d M Y, H:i') }}</strong></div>
                </div>
            </section>
        </div>
    </div>

    @if ($recentAppointments->isNotEmpty() || $recentConsultations->isNotEmpty() || $recentDiagnoses->isNotEmpty())
        <div class="row g-4 mt-1">
            @can('viewAny', App\Models\Appointment::class)
                <div class="col-xl-6">
                    <section class="content-card h-100">
                        <div class="content-card-header">
                            <div><span class="section-kicker">Care coordination</span><h2>Recent appointments</h2><p>The five most recent scheduled visits.</p></div>
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('appointments.index', ['q' => $patient->patient_number]) }}">View schedule</a>
                        </div>
                        <div class="patient-activity-list">
                            @forelse ($recentAppointments as $appointment)
                                <a href="{{ route('appointments.show', $appointment) }}">
                                    <span class="patient-activity-icon"><i class="bi bi-calendar-event-fill"></i></span>
                                    <span>
                                        <strong>{{ $appointment->scheduled_at->format('d M Y, H:i') }}</strong>
                                        <small>{{ config('appointments.types.'.$appointment->appointment_type, ucfirst($appointment->appointment_type)) }} · {{ $appointment->assignedDoctor ? 'Dr. '.$appointment->assignedDoctor->first_name.' '.$appointment->assignedDoctor->last_name : 'Unassigned' }}</small>
                                    </span>
                                    <span class="appointment-status appointment-status--{{ $appointment->status }}">{{ config('appointments.statuses.'.$appointment->status, ucfirst($appointment->status)) }}</span>
                                </a>
                            @empty
                                <div class="empty-state empty-state--compact"><span><i class="bi bi-calendar-x"></i></span><h3>No appointments recorded</h3></div>
                            @endforelse
                        </div>
                    </section>
                </div>
            @endcan

            @can('viewAny', App\Models\Consultation::class)
                <div class="col-xl-6">
                    <section class="content-card h-100">
                        <div class="content-card-header">
                            <div><span class="section-kicker">Clinical encounters</span><h2>Recent consultations</h2><p>Draft and signed doctor encounters.</p></div>
                        </div>
                        <div class="patient-activity-list">
                            @forelse ($recentConsultations as $consultation)
                                <a href="{{ route('patients.consultations.show', [$patient, $consultation]) }}">
                                    <span class="patient-activity-icon"><i class="bi bi-clipboard2-pulse-fill"></i></span>
                                    <span>
                                        <strong>{{ $consultation->consulted_at->format('d M Y, H:i') }}</strong>
                                        <small>Dr. {{ $consultation->doctor?->first_name }} {{ $consultation->doctor?->last_name }} · {{ \Illuminate\Support\Str::limit($consultation->chief_complaint, 60) }}</small>
                                    </span>
                                    <span class="appointment-status appointment-status--{{ $consultation->status === 'completed' ? 'completed' : 'scheduled' }}">{{ ucfirst($consultation->status) }}</span>
                                </a>
                            @empty
                                <div class="empty-state empty-state--compact"><span><i class="bi bi-clipboard-x"></i></span><h3>No consultations recorded</h3></div>
                            @endforelse
                        </div>
                    </section>
                </div>
            @endcan

            @can('viewAny', App\Models\Diagnosis::class)
                <div class="col-12">
                    <section class="content-card">
                        <div class="content-card-header">
                            <div><span class="section-kicker">Diagnostic history</span><h2>Recent diagnoses</h2><p>The five most recent diagnoses recorded for this patient.</p></div>
                        </div>
                        <div class="diagnosis-list">
                            @forelse ($recentDiagnoses as $diagnosis)
                                <article class="diagnosis-list-card">
                                    <div class="diagnosis-list-main">
                                        <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                                            <span class="diagnosis-code">{{ $diagnosis->diagnosis_code ?: 'No code' }}</span>
                                            <span class="diagnosis-badge diagnosis-badge--{{ $diagnosis->diagnosis_type }}">{{ config('diagnoses.types.'.$diagnosis->diagnosis_type, ucfirst($diagnosis->diagnosis_type)) }}</span>
                                            <span class="diagnosis-severity diagnosis-severity--{{ $diagnosis->severity }}">{{ config('diagnoses.severities.'.$diagnosis->severity, ucfirst($diagnosis->severity)) }}</span>
                                        </div>
                                        <h3>{{ $diagnosis->diagnosis_description }}</h3>
                                        <p>Dr. {{ $diagnosis->doctor?->first_name }} {{ $diagnosis->doctor?->last_name }} · {{ $diagnosis->diagnosed_at->format('d M Y, H:i') }}</p>
                                    </div>
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('patients.diagnoses.show', [$patient, $diagnosis]) }}">View diagnosis</a>
                                </article>
                            @empty
                                <div class="empty-state empty-state--compact"><span><i class="bi bi-clipboard2-x"></i></span><h3>No diagnoses recorded</h3></div>
                            @endforelse
                        </div>
                    </section>
                </div>
            @endcan
        </div>
    @endif

    @can('viewAny', App\Models\Prescription::class)
        <section class="content-card mt-4">
            <div class="content-card-header">
                <div><span class="section-kicker">Medication history</span><h2>Recent prescriptions</h2><p>The five most recent medication orders for this patient.</p></div>
                <a class="btn btn-sm btn-outline-primary" href="{{ route('prescriptions.index', ['q' => $patient->patient_number]) }}">Open prescription queue</a>
            </div>
            <div class="diagnosis-list">
                @forelse($recentPrescriptions as $prescription)
                    <article class="diagnosis-list-card">
                        <div class="diagnosis-list-main">
                            <div class="d-flex flex-wrap gap-2 align-items-center mb-2"><span class="diagnosis-code">{{ $prescription->prescription_number }}</span><span class="prescription-status prescription-status--{{ $prescription->status }}">{{ config('pharmacy.prescription_statuses.'.$prescription->status, ucfirst($prescription->status)) }}</span></div>
                            <h3>{{ $prescription->drug_name }}</h3>
                            <p>Dr. {{ $prescription->doctor?->first_name }} {{ $prescription->doctor?->last_name }} · {{ $prescription->prescribed_at->format('d M Y, H:i') }} · {{ $prescription->dosage }} {{ $prescription->frequency }}</p>
                        </div>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('patients.prescriptions.show', [$patient, $prescription]) }}">View prescription</a>
                    </article>
                @empty
                    <div class="empty-state empty-state--compact"><span><i class="bi bi-prescription2"></i></span><h3>No prescriptions recorded</h3></div>
                @endforelse
            </div>
        </section>
    @endcan


    @can('viewAny', App\Models\LaboratoryTest::class)
        <section class="content-card mt-4">
            <div class="content-card-header"><div><span class="section-kicker">Diagnostic history</span><h2>Recent laboratory requests</h2><p>The five most recent investigations for this patient.</p></div><a class="btn btn-sm btn-outline-primary" href="{{ route('laboratory.index', ['q' => $patient->patient_number]) }}">Open laboratory queue</a></div>
            <div class="diagnosis-list">@forelse($recentLaboratoryTests as $test)<article class="diagnosis-list-card"><div class="diagnosis-list-main"><div class="d-flex flex-wrap gap-2 align-items-center mb-2"><span class="diagnosis-code">{{ $test->request_number }}</span><span class="laboratory-status laboratory-status--{{ $test->status }}">{{ config('laboratory.statuses.'.$test->status, ucfirst($test->status)) }}</span></div><h3>{{ $test->test_name }}</h3><p>{{ $test->requested_at->format('d M Y, H:i') }} · {{ config('laboratory.priorities.'.$test->priority, ucfirst($test->priority)) }}</p></div><a class="btn btn-sm btn-outline-primary" href="{{ route('laboratory.show',$test) }}">View request</a></article>@empty<div class="empty-state empty-state--compact"><span><i class="bi bi-clipboard2-x"></i></span><h3>No laboratory requests recorded</h3></div>@endforelse</div>
        </section>
    @endcan

    <div class="row g-4 mt-1">
        @foreach ([
            ['Next of kin', $patient->nextOfKin(), 'bi-people-fill'],
            ['Emergency contact', $patient->emergencyContact(), 'bi-telephone-fill'],
        ] as [$label, $contact, $icon])
            <div class="col-lg-6">
                <section class="content-card h-100">
                    <div class="content-card-header"><div><span class="section-kicker">Contact</span><h2>{{ $label }}</h2></div><span class="content-card-icon"><i class="bi {{ $icon }}"></i></span></div>
                    @if ($contact)
                        <dl class="patient-detail-grid patient-detail-grid--compact">
                            <div><dt>Full name</dt><dd>{{ $contact->full_name }}</dd></div>
                            <div><dt>Relationship</dt><dd>{{ $contact->relationship ?: 'Not provided' }}</dd></div>
                            <div><dt>Phone</dt><dd>{{ $contact->phone }}</dd></div>
                            <div><dt>Alternate phone</dt><dd>{{ $contact->alternate_phone ?: 'Not provided' }}</dd></div>
                            <div class="wide"><dt>Address</dt><dd>{{ $contact->address ?: 'Not provided' }}</dd></div>
                        </dl>
                    @else
                        <div class="empty-state"><span><i class="bi bi-person-x"></i></span><h3>Contact not recorded</h3></div>
                    @endif
                </section>
            </div>
        @endforeach
    </div>

    @can('delete', $patient)
        <section class="danger-zone mt-4">
            <div><strong>Archive patient record</strong><p>Soft deletion preserves the audit trail and related clinical data.</p></div>
            <form method="POST" action="{{ route('patients.destroy', $patient) }}" onsubmit="return confirm('Archive this patient record?');">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger" type="submit"><i class="bi bi-archive-fill me-1"></i> Archive record</button>
            </form>
        </section>
    @endcan
@endsection
