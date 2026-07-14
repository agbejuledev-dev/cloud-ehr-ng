@extends('layouts.authenticated')

@section('title', $appointment->appointment_number)
@section('page-title', 'Appointment Details')

@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('appointments.index') }}">Appointments</a></li>
            <li class="breadcrumb-item active">{{ $appointment->appointment_number }}</li>
        </ol>
    </nav>

    <section class="appointment-hero">
        <div>
            <span class="appointment-status appointment-status--{{ $appointment->status }}">{{ config('appointments.statuses.'.$appointment->status, ucfirst($appointment->status)) }}</span>
            <h2>{{ $appointment->patient->full_name }}</h2>
            <p>{{ $appointment->patient->patient_number }} · {{ $appointment->appointment_number }}</p>
        </div>
        <div class="appointment-hero-time">
            <span>{{ $appointment->scheduled_at->format('l, d F Y') }}</span>
            <strong>{{ $appointment->scheduled_at->format('H:i') }}–{{ $appointment->ends_at?->format('H:i') }}</strong>
        </div>
    </section>

    <div class="row g-4 mt-1">
        <div class="col-xl-8">
            <section class="content-card h-100">
                <div class="content-card-header"><div><span class="section-kicker">Visit information</span><h2>Appointment summary</h2></div></div>
                <dl class="patient-detail-grid">
                    <div><dt>Type</dt><dd>{{ config('appointments.types.'.$appointment->appointment_type, ucfirst($appointment->appointment_type)) }}</dd></div>
                    <div><dt>Status</dt><dd>{{ config('appointments.statuses.'.$appointment->status, ucfirst($appointment->status)) }}</dd></div>
                    <div><dt>Department</dt><dd>{{ $appointment->department?->name ?? 'Not assigned' }}</dd></div>
                    <div><dt>Assigned doctor</dt><dd>{{ $appointment->assignedDoctor ? 'Dr. '.$appointment->assignedDoctor->first_name.' '.$appointment->assignedDoctor->last_name : 'Not assigned' }}</dd></div>
                    <div class="wide"><dt>Reason</dt><dd>{{ $appointment->reason }}</dd></div>
                    <div class="wide"><dt>Administrative notes</dt><dd>{{ $appointment->notes ?: 'No notes recorded' }}</dd></div>
                    @if ($appointment->cancellation_reason)
                        <div class="wide"><dt>Cancellation reason</dt><dd>{{ $appointment->cancellation_reason }}</dd></div>
                    @endif
                </dl>
            </section>
        </div>
        <div class="col-xl-4">
            <section class="content-card h-100">
                <div class="content-card-header"><div><span class="section-kicker">Workflow</span><h2>Visit actions</h2></div></div>
                <div class="d-grid gap-2">
                    <a class="btn btn-outline-primary" href="{{ route('patients.show', $appointment->patient) }}"><i class="bi bi-person-vcard-fill me-1"></i> Patient record</a>
                    @can('update', $appointment)
                        <a class="btn btn-outline-secondary" href="{{ route('appointments.edit', $appointment) }}"><i class="bi bi-pencil-fill me-1"></i> Edit appointment</a>
                    @endcan
                    @can('checkIn', $appointment)
                        <form method="POST" action="{{ route('appointments.check-in', $appointment) }}">@csrf @method('PATCH')<button class="btn btn-success w-100" type="submit"><i class="bi bi-person-check-fill me-1"></i> Check in patient</button></form>
                    @endcan
                    @if ($appointment->assigned_doctor_id === auth()->id() && in_array($appointment->status, ['scheduled', 'checked_in'], true) && ! $appointment->consultation)
                        @can('create', App\Models\Consultation::class)
                            <a class="btn btn-primary" href="{{ route('patients.consultations.create', ['patient' => $appointment->patient, 'appointment' => $appointment->public_id]) }}"><i class="bi bi-clipboard2-pulse-fill me-1"></i> Start consultation</a>
                        @endcan
                    @endif
                    @if ($appointment->consultation)
                        @can('view', $appointment->consultation)
                            <a class="btn btn-primary" href="{{ route('patients.consultations.show', [$appointment->patient, $appointment->consultation]) }}"><i class="bi bi-file-medical-fill me-1"></i> Open consultation</a>
                        @endcan
                    @endif
                </div>
            </section>
        </div>
    </div>

    @can('cancel', $appointment)
        <section class="danger-zone mt-4">
            <div><strong>Cancel appointment</strong><p>The cancellation reason is mandatory and will remain in the audit trail.</p></div>
            <form class="d-flex gap-2 align-items-end" method="POST" action="{{ route('appointments.cancel', $appointment) }}">
                @csrf
                @method('PATCH')
                <div><label class="form-label" for="cancellation_reason">Reason</label><input class="form-control" id="cancellation_reason" name="cancellation_reason" required minlength="5"></div>
                <button class="btn btn-outline-danger" type="submit" onclick="return confirm('Cancel this appointment?');"><i class="bi bi-calendar-x-fill me-1"></i> Cancel</button>
            </form>
        </section>
    @endcan
@endsection
