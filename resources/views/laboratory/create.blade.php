@extends('layouts.authenticated')
@section('title', 'Request Laboratory Test')
@section('page-title', 'New Laboratory Request')
@section('content')
<nav class="ehr-breadcrumb" aria-label="breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li><li class="breadcrumb-item"><a href="{{ route('patients.consultations.show', [$patient, $consultation]) }}">Consultation</a></li><li class="breadcrumb-item active">Laboratory request</li></ol></nav>
<section class="laboratory-hero"><div><span class="section-kicker text-white-50">Diagnostic investigation</span><h2>{{ $patient->full_name }}</h2><p>{{ $patient->patient_number }} · {{ $consultation->chief_complaint }}</p></div><span class="content-card-icon"><i class="bi bi-clipboard2-pulse-fill"></i></span></section>
<section class="content-card laboratory-form-card mt-4"><div class="content-card-header"><div><span class="section-kicker">Doctor request</span><h2>Order a laboratory investigation</h2><p>The request remains linked to this consultation and patient record.</p></div></div><form method="POST" action="{{ route('patients.consultations.laboratory-tests.store', [$patient, $consultation]) }}">@csrf @include('laboratory.partials.request-form')<div class="d-flex justify-content-end gap-2 mt-4"><a class="btn btn-outline-secondary" href="{{ route('patients.consultations.show', [$patient, $consultation]) }}">Cancel</a><button class="btn btn-primary" type="submit"><i class="bi bi-send-fill me-1"></i> Submit request</button></div></form></section>
@endsection
