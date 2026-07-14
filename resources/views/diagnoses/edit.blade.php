@extends('layouts.authenticated')

@section('title', 'Edit Diagnosis · '.$patient->patient_number)
@section('page-title', 'Edit Diagnosis')

@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patients.show', $patient) }}">{{ $patient->patient_number }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patients.diagnoses.show', [$patient, $diagnosis]) }}">Diagnosis</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
    </nav>

    <section class="content-card">
        <div class="content-card-header">
            <div>
                <span class="section-kicker">Draft consultation</span>
                <h2>Update diagnosis</h2>
                <p>Edits are permitted only while the linked consultation remains unsigned.</p>
            </div>
            <span class="content-card-icon"><i class="bi bi-pencil-square"></i></span>
        </div>

        <form method="POST" action="{{ route('patients.diagnoses.update', [$patient, $diagnosis]) }}" novalidate>
            @csrf
            @method('PUT')
            @include('diagnoses.partials.form', ['submitLabel' => 'Save diagnosis'])
        </form>
    </section>
@endsection
