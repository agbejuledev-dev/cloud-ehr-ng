@extends('layouts.authenticated')

@section('title', 'Appointments')
@section('page-title', 'Appointments')

@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Appointments</li>
        </ol>
    </nav>

    <div class="patient-page-header">
        <div><span class="section-kicker">Care coordination</span><h2>Appointment schedule</h2><p>Search, schedule, check in and coordinate hospital visits.</p></div>
        @can('create', App\Models\Appointment::class)
            <a class="btn btn-primary" href="{{ route('appointments.create') }}"><i class="bi bi-calendar-plus-fill me-1"></i> Schedule appointment</a>
        @endcan
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3"><article class="metric-card metric-card--primary"><span class="metric-icon"><i class="bi bi-calendar-event-fill"></i></span><div><span>Scheduled today</span><strong>{{ $scheduledToday }}</strong></div></article></div>
        <div class="col-sm-6 col-xl-3"><article class="metric-card metric-card--success"><span class="metric-icon"><i class="bi bi-person-check-fill"></i></span><div><span>Checked in today</span><strong>{{ $checkedInToday }}</strong></div></article></div>
        <div class="col-sm-6 col-xl-3"><article class="metric-card metric-card--info"><span class="metric-icon"><i class="bi bi-calendar2-week-fill"></i></span><div><span>Upcoming</span><strong>{{ $upcomingCount }}</strong></div></article></div>
    </div>

    <section class="content-card">
        <form class="row g-3 align-items-end" method="GET" action="{{ route('appointments.index') }}">
            <div class="col-lg-5">
                <label class="form-label" for="q">Search</label>
                <div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span><input class="form-control" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Appointment ID, patient ID, name or phone"></div>
            </div>
            <div class="col-md-4 col-lg-2">
                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">All statuses</option>
                    @foreach (config('appointments.statuses', []) as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-lg-3">
                <label class="form-label" for="date">Visit date</label>
                <input class="form-control" id="date" name="date" type="date" value="{{ $filters['date'] ?? '' }}">
            </div>
            <div class="col-md-4 col-lg-2 d-flex gap-2">
                <button class="btn btn-primary flex-grow-1" type="submit">Filter</button>
                <a class="btn btn-outline-secondary" href="{{ route('appointments.index') }}"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </section>

    <section class="content-card mt-4 p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table patient-table align-middle mb-0">
                <thead><tr><th>Time</th><th>Patient</th><th>Appointment</th><th>Doctor / Department</th><th>Status</th><th class="text-end">Action</th></tr></thead>
                <tbody>
                    @forelse ($appointments as $appointment)
                        <tr>
                            <td><strong>{{ $appointment->scheduled_at->format('d M Y') }}</strong><br><small>{{ $appointment->scheduled_at->format('H:i') }}–{{ $appointment->ends_at?->format('H:i') }}</small></td>
                            <td><strong>{{ $appointment->patient->full_name }}</strong><br><small>{{ $appointment->patient->patient_number }}</small></td>
                            <td><a class="patient-number-link" href="{{ route('appointments.show', $appointment) }}">{{ $appointment->appointment_number }}</a><br><small>{{ config('appointments.types.'.$appointment->appointment_type, ucfirst($appointment->appointment_type)) }}</small></td>
                            <td>{{ $appointment->assignedDoctor ? 'Dr. '.$appointment->assignedDoctor->first_name.' '.$appointment->assignedDoctor->last_name : 'Unassigned' }}<br><small>{{ $appointment->department?->name ?? 'No department' }}</small></td>
                            <td><span class="appointment-status appointment-status--{{ $appointment->status }}">{{ config('appointments.statuses.'.$appointment->status, ucfirst($appointment->status)) }}</span></td>
                            <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('appointments.show', $appointment) }}"><i class="bi bi-eye-fill"></i></a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="empty-state"><span><i class="bi bi-calendar-x"></i></span><h3>No appointments found</h3><p>Change the filters or schedule a new hospital visit.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($appointments->hasPages())
            <div class="p-3 border-top">{{ $appointments->links() }}</div>
        @endif
    </section>
@endsection
