@extends('layouts.authenticated')

@section('title', 'Clinical Records · '.$patient->patient_number)
@section('page-title', 'Clinical Records')

@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patients.index') }}">Patients</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patients.show', $patient) }}">{{ $patient->patient_number }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Clinical records</li>
        </ol>
    </nav>

    <section class="clinical-patient-banner">
        <div class="clinical-patient-avatar">{{ strtoupper(substr($patient->first_name, 0, 1).substr($patient->surname, 0, 1)) }}</div>
        <div>
            <span class="patient-id-badge">{{ $patient->patient_number }}</span>
            <h2>{{ $patient->full_name }}</h2>
            <p>{{ ucfirst($patient->gender) }} · {{ $patient->age }} years · {{ $patient->blood_group ?: 'Blood group unknown' }} · {{ $patient->genotype ?: 'Genotype unknown' }}</p>
        </div>
        <div class="clinical-patient-actions">
            <a class="btn btn-outline-secondary" href="{{ route('patients.show', $patient) }}"><i class="bi bi-person-vcard me-1"></i> Patient profile</a>
        </div>
    </section>

    <div class="clinical-section-nav" aria-label="Clinical record sections">
        <a href="#medical-history"><i class="bi bi-clipboard2-pulse"></i> Medical history</a>
        <a href="#vital-signs"><i class="bi bi-heart-pulse"></i> Vital signs</a>
        <a href="#nursing-notes"><i class="bi bi-journal-medical"></i> Nursing notes</a>
    </div>

    <section class="content-card clinical-module" id="medical-history">
        <div class="content-card-header">
            <div><span class="section-kicker">Longitudinal record</span><h2>Medical history</h2><p>The current version is displayed first while previous revisions remain preserved.</p></div>
            <span class="content-card-icon"><i class="bi bi-clipboard2-pulse-fill"></i></span>
        </div>

        @if ($currentHistory)
            <div class="clinical-history-summary">
                @foreach ([
                    'Current illness' => $currentHistory->current_illness,
                    'Past illnesses' => $currentHistory->past_illness,
                    'Allergies' => $currentHistory->allergies,
                    'Family history' => $currentHistory->family_history,
                    'Operations' => $currentHistory->operations,
                    'Drug history' => $currentHistory->drug_history,
                ] as $label => $value)
                    <div><span>{{ $label }}</span><strong>{{ $value ?: 'Not recorded' }}</strong></div>
                @endforeach
            </div>
            <div class="clinical-record-meta">
                <span><i class="bi bi-calendar-check"></i> Effective {{ $currentHistory->effective_from?->format('d M Y') ?? $currentHistory->created_at->format('d M Y') }}</span>
                <span><i class="bi bi-person-badge"></i> {{ trim(($currentHistory->recorder?->first_name ?? '').' '.($currentHistory->recorder?->last_name ?? '')) ?: 'System' }}</span>
                <span class="badge text-bg-success">Current revision</span>
            </div>
        @else
            <div class="empty-state empty-state--compact"><span><i class="bi bi-clipboard2-x"></i></span><h3>No medical history recorded</h3><p>An authorized clinician can create the first current record below.</p></div>
        @endif

        @if ($currentHistory)
            @can('update', $currentHistory)
                <details class="clinical-editor" @if ($errors->has('medical_history')) open @endif>
                    <summary><i class="bi bi-pencil-square"></i> Update medical history</summary>
                    @include('patients.clinical-records.partials.medical-history-form', ['history' => $currentHistory])
                </details>
            @endcan
        @else
            @can('create', App\Models\MedicalHistory::class)
                <details class="clinical-editor" @if ($errors->has('medical_history')) open @endif>
                    <summary><i class="bi bi-pencil-square"></i> Record medical history</summary>
                    @include('patients.clinical-records.partials.medical-history-form', ['history' => null])
                </details>
            @endcan
        @endif

        @if ($medicalHistories->count() > 1)
            <details class="clinical-revisions">
                <summary>View {{ $medicalHistories->count() - 1 }} previous revision(s)</summary>
                <div class="clinical-timeline">
                    @foreach ($medicalHistories->where('is_current', false) as $history)
                        <article>
                            <span class="clinical-timeline-dot"></span>
                            <div>
                                <strong>{{ $history->effective_from?->format('d M Y') ?? $history->created_at->format('d M Y') }}</strong>
                                <p>{{ $history->current_illness ?: $history->past_illness ?: $history->notes ?: 'Clinical revision' }}</p>
                                <small>Recorded by {{ trim(($history->recorder?->first_name ?? '').' '.($history->recorder?->last_name ?? '')) ?: 'System' }}</small>
                            </div>
                        </article>
                    @endforeach
                </div>
            </details>
        @endif
    </section>

    <section class="content-card clinical-module" id="vital-signs">
        <div class="content-card-header">
            <div><span class="section-kicker">Patient observations</span><h2>Vital signs</h2><p>Validated observations with automatic BMI calculation and accountable staff attribution.</p></div>
            <span class="content-card-icon"><i class="bi bi-heart-pulse-fill"></i></span>
        </div>

        @if ($latestVital)
            <div class="vital-metric-grid">
                @foreach ([
                    ['Blood pressure', $latestVital->blood_pressure, 'bi-activity'],
                    ['Pulse', $latestVital->pulse_rate ? $latestVital->pulse_rate.' bpm' : 'Not recorded', 'bi-heart-fill'],
                    ['Temperature', $latestVital->temperature_celsius ? $latestVital->temperature_celsius.' °C' : 'Not recorded', 'bi-thermometer-half'],
                    ['Oxygen', $latestVital->oxygen_saturation ? $latestVital->oxygen_saturation.'%' : 'Not recorded', 'bi-lungs-fill'],
                    ['BMI', $latestVital->bmi ? $latestVital->bmi.' · '.$latestVital->bmi_category : 'Not available', 'bi-person-standing'],
                    ['Pain score', $latestVital->pain_score !== null ? $latestVital->pain_score.'/10' : 'Not recorded', 'bi-bandaid-fill'],
                ] as [$label, $value, $icon])
                    <article><span><i class="bi {{ $icon }}"></i></span><div><small>{{ $label }}</small><strong>{{ $value }}</strong></div></article>
                @endforeach
            </div>
            <div class="clinical-record-meta"><span><i class="bi bi-clock"></i> Latest measurement: {{ $latestVital->measured_at->format('d M Y, H:i') }}</span></div>
        @else
            <div class="empty-state empty-state--compact"><span><i class="bi bi-heart-pulse"></i></span><h3>No vital signs recorded</h3></div>
        @endif

        @can('create', App\Models\VitalSign::class)
            <details class="clinical-editor" @if ($errors->has('vital_signs') || $errors->has('measured_at')) open @endif>
                <summary><i class="bi bi-plus-circle"></i> Record new vital signs</summary>
                @include('patients.clinical-records.partials.vital-form', ['vital' => null])
            </details>
        @endcan

        @if ($vitalSigns->isNotEmpty())
            <div class="table-responsive mt-4">
                <table class="table clinical-table align-middle mb-0">
                    <thead><tr><th>Measured</th><th>BP</th><th>Pulse / Resp.</th><th>Temp / SpO₂</th><th>Body metrics</th><th>Recorded by</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($vitalSigns as $vital)
                            <tr>
                                <td>{{ $vital->measured_at->format('d M Y') }}<br><small>{{ $vital->measured_at->format('H:i') }}</small></td>
                                <td><strong>{{ $vital->blood_pressure }}</strong></td>
                                <td>{{ $vital->pulse_rate ? $vital->pulse_rate.' bpm' : '—' }}<br><small>{{ $vital->respiratory_rate ? $vital->respiratory_rate.' breaths/min' : '—' }}</small></td>
                                <td>{{ $vital->temperature_celsius ? $vital->temperature_celsius.' °C' : '—' }}<br><small>{{ $vital->oxygen_saturation ? 'SpO₂ '.$vital->oxygen_saturation.'%' : '—' }}</small></td>
                                <td>{{ $vital->weight_kg ? $vital->weight_kg.' kg' : '—' }}<br><small>{{ $vital->bmi ? 'BMI '.$vital->bmi : 'BMI —' }}</small></td>
                                <td>{{ trim(($vital->recorder?->first_name ?? '').' '.($vital->recorder?->last_name ?? '')) ?: 'System' }}<br><small>{{ $vital->recorder?->staff_id }}</small></td>
                                <td class="text-end">
                                    @can('update', $vital)
                                        <details class="clinical-row-editor"><summary class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></summary><div class="clinical-row-editor-panel">@include('patients.clinical-records.partials.vital-form', ['vital' => $vital])</div></details>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $vitalSigns->fragment('vital-signs')->links() }}</div>
        @endif
    </section>

    <section class="content-card clinical-module" id="nursing-notes">
        <div class="content-card-header">
            <div><span class="section-kicker">Continuity of care</span><h2>Nursing notes</h2><p>Chronological observations and care documentation entered by authorized nursing staff.</p></div>
            <span class="content-card-icon"><i class="bi bi-journal-medical"></i></span>
        </div>

        @can('create', App\Models\NursingNote::class)
            <details class="clinical-editor" @if ($errors->has('note') || $errors->has('note_type')) open @endif>
                <summary><i class="bi bi-journal-plus"></i> Record nursing note</summary>
                @include('patients.clinical-records.partials.nursing-note-form', ['nursingNote' => null])
            </details>
        @endcan

        <div class="nursing-note-list">
            @forelse ($nursingNotes as $note)
                <article class="nursing-note-card">
                    <div class="nursing-note-card-header">
                        <div><span class="badge text-bg-light">{{ config('clinical.nursing_note_types.'.$note->note_type, str($note->note_type)->headline()) }}</span><strong>{{ $note->observed_at->format('d M Y, H:i') }}</strong></div>
                        <small>{{ trim(($note->nurse?->first_name ?? '').' '.($note->nurse?->last_name ?? '')) ?: 'System' }} · {{ $note->nurse?->staff_id }}</small>
                    </div>
                    <p>{{ $note->note }}</p>
                    @can('update', $note)
                        <details class="clinical-editor clinical-editor--nested"><summary><i class="bi bi-pencil"></i> Edit note</summary>@include('patients.clinical-records.partials.nursing-note-form', ['nursingNote' => $note])</details>
                    @endcan
                </article>
            @empty
                <div class="empty-state empty-state--compact"><span><i class="bi bi-journal-x"></i></span><h3>No nursing notes recorded</h3></div>
            @endforelse
        </div>
        <div class="mt-3">{{ $nursingNotes->fragment('nursing-notes')->links() }}</div>
    </section>
@endsection
