@extends('layouts.authenticated')

@section('title', 'Schedule Appointment')
@section('page-title', 'Schedule Appointment')

@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('appointments.index') }}">Appointments</a></li>
            <li class="breadcrumb-item active">Schedule</li>
        </ol>
    </nav>

    <section class="content-card">
        <div class="content-card-header">
            <div><span class="section-kicker">Care coordination</span><h2>Create an appointment</h2><p>Assign the patient, department, doctor and protected clinical time slot.</p></div>
            <span class="content-card-icon"><i class="bi bi-calendar-plus-fill"></i></span>
        </div>

        <form method="POST" action="{{ route('appointments.store') }}">
            @csrf
            @include('appointments.partials.form')
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a class="btn btn-outline-secondary" href="{{ route('appointments.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit"><i class="bi bi-calendar-check-fill me-1"></i> Schedule appointment</button>
            </div>
        </form>
    </section>
@endsection
