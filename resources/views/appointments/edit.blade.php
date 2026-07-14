@extends('layouts.authenticated')

@section('title', 'Edit '.$appointment->appointment_number)
@section('page-title', 'Update Appointment')

@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('appointments.index') }}">Appointments</a></li>
            <li class="breadcrumb-item"><a href="{{ route('appointments.show', $appointment) }}">{{ $appointment->appointment_number }}</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>

    <section class="content-card">
        <div class="content-card-header">
            <div><span class="section-kicker">Appointment maintenance</span><h2>Reschedule or reassign</h2><p>Doctor conflicts are checked automatically before the change is saved.</p></div>
            <span class="content-card-icon"><i class="bi bi-calendar2-week-fill"></i></span>
        </div>

        <form method="POST" action="{{ route('appointments.update', $appointment) }}">
            @csrf
            @method('PUT')
            @include('appointments.partials.form')
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a class="btn btn-outline-secondary" href="{{ route('appointments.show', $appointment) }}">Cancel</a>
                <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle me-1"></i> Save changes</button>
            </div>
        </form>
    </section>
@endsection
