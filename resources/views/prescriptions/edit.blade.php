@extends('layouts.authenticated')

@section('title', 'Edit '.$prescription->prescription_number)
@section('page-title', 'Edit Prescription')

@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patients.show', $patient) }}">{{ $patient->patient_number }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patients.prescriptions.show', [$patient, $prescription]) }}">{{ $prescription->prescription_number }}</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>

    <section class="content-card prescription-form-card">
        <div class="content-card-header">
            <div><span class="section-kicker">Draft medication order</span><h2>Edit {{ $prescription->prescription_number }}</h2><p>Only pending prescriptions in an unsigned consultation can be changed.</p></div>
            <span class="content-card-icon"><i class="bi bi-pencil-square"></i></span>
        </div>
        <form method="POST" action="{{ route('patients.prescriptions.update', [$patient, $prescription]) }}">
            @csrf
            @method('PUT')
            @include('prescriptions.partials.form')
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a class="btn btn-outline-secondary" href="{{ route('patients.prescriptions.show', [$patient, $prescription]) }}">Cancel</a>
                <button class="btn btn-primary" type="submit"><i class="bi bi-save2 me-1"></i> Save changes</button>
            </div>
        </form>
    </section>
@endsection
