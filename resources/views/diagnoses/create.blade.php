@extends('layouts.authenticated')

@section('title', 'Record Diagnosis · '.$patient->patient_number)
@section('page-title', 'Record Diagnosis')

@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patients.show', $patient) }}">{{ $patient->patient_number }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patients.consultations.show', [$patient, $consultation]) }}">Consultation</a></li>
            <li class="breadcrumb-item active" aria-current="page">Record diagnosis</li>
        </ol>
    </nav>

    <section class="content-card">
        <div class="content-card-header">
            <div>
                <span class="section-kicker">Clinical decision</span>
                <h2>Record a diagnosis</h2>
                <p>Link the diagnosis to this consultation and preserve clinical accountability.</p>
            </div>
            <span class="content-card-icon"><i class="bi bi-clipboard2-check-fill"></i></span>
        </div>

        <form method="POST" action="{{ route('patients.consultations.diagnoses.store', [$patient, $consultation]) }}" novalidate>
            @csrf
            @include('diagnoses.partials.form', ['submitLabel' => 'Record diagnosis'])
        </form>
    </section>
@endsection
