@extends('layouts.authenticated')

@section('title', 'Edit Consultation')
@section('page-title', 'Edit Consultation')

@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patients.show', $patient) }}">{{ $patient->patient_number }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patients.consultations.show', [$patient, $consultation]) }}">Consultation</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>

    <section class="content-card">
        <div class="content-card-header">
            <div><span class="section-kicker">Draft consultation</span><h2>Update clinical documentation</h2><p>Signed consultations are locked against further editing.</p></div>
            <span class="content-card-icon"><i class="bi bi-pencil-square"></i></span>
        </div>

        <form method="POST" action="{{ route('patients.consultations.update', [$patient, $consultation]) }}">
            @csrf
            @method('PUT')
            @include('consultations.partials.form')
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a class="btn btn-outline-secondary" href="{{ route('patients.consultations.show', [$patient, $consultation]) }}">Cancel</a>
                <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle me-1"></i> Save changes</button>
            </div>
        </form>
    </section>
@endsection
