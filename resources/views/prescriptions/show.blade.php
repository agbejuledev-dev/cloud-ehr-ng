@extends('layouts.authenticated')

@section('title', $prescription->prescription_number)
@section('page-title', 'Prescription Record')

@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li><li class="breadcrumb-item"><a href="{{ route('prescriptions.index') }}">Prescriptions</a></li><li class="breadcrumb-item active">{{ $prescription->prescription_number }}</li></ol></nav>

    <section class="prescription-hero">
        <div><span class="prescription-status prescription-status--{{ $prescription->status }}">{{ config('pharmacy.prescription_statuses.'.$prescription->status, ucfirst($prescription->status)) }}</span><h2>{{ $prescription->drug_name }}</h2><p>{{ $prescription->prescription_number }} · {{ $patient->full_name }} · {{ $patient->patient_number }}</p></div>
        <div class="d-flex flex-wrap gap-2">
            @can('update', $prescription)<a class="btn btn-outline-light" href="{{ route('patients.prescriptions.edit', [$patient, $prescription]) }}"><i class="bi bi-pencil-fill me-1"></i> Edit pending order</a>@endcan
            <a class="btn btn-light" href="{{ route('patients.show', $patient) }}"><i class="bi bi-person-vcard-fill me-1"></i> Patient record</a>
        </div>
    </section>

    @if($errors->any())<div class="alert alert-danger mt-4"><strong>Dispensing could not be completed.</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <div class="row g-4 mt-1">
        <div class="col-xl-8">
            <section class="content-card h-100">
                <div class="content-card-header"><div><span class="section-kicker">Medication order</span><h2>Administration details</h2></div><span class="content-card-icon"><i class="bi bi-capsule-pill"></i></span></div>
                <dl class="patient-detail-grid">
                    <div><dt>Medicine</dt><dd>{{ $prescription->drug_name }}</dd></div>
                    <div><dt>Quantity</dt><dd>{{ $prescription->quantity ?? 'Not specified' }} {{ $prescription->drug?->unit ?? 'unit' }}(s)</dd></div>
                    <div><dt>Dosage</dt><dd>{{ $prescription->dosage }}</dd></div>
                    <div><dt>Frequency</dt><dd>{{ $prescription->frequency }}</dd></div>
                    <div><dt>Duration</dt><dd>{{ $prescription->duration }}</dd></div>
                    <div><dt>Route</dt><dd>{{ $prescription->drug?->route ?? 'Not available' }}</dd></div>
                    <div class="wide"><dt>Instructions</dt><dd>{!! nl2br(e($prescription->instructions ?: 'No additional instructions')) !!}</dd></div>
                </dl>
            </section>
        </div>
        <div class="col-xl-4">
            <section class="content-card h-100">
                <div class="content-card-header"><div><span class="section-kicker">Accountability</span><h2>Workflow details</h2></div></div>
                <div class="access-summary">
                    <div><span>Prescriber</span><strong>Dr. {{ $prescription->doctor?->first_name }} {{ $prescription->doctor?->last_name }}</strong></div>
                    <div><span>Prescribed</span><strong>{{ $prescription->prescribed_at->format('d M Y, H:i') }}</strong></div>
                    <div><span>Consultation</span><strong>{{ $prescription->consultation?->consulted_at?->format('d M Y, H:i') ?? 'Unavailable' }}</strong></div>
                    <div><span>Dispensed by</span><strong>{{ $prescription->dispenser ? $prescription->dispenser->first_name.' '.$prescription->dispenser->last_name : 'Pending' }}</strong></div>
                    <div><span>Dispensed at</span><strong>{{ $prescription->dispensed_at?->format('d M Y, H:i') ?? 'Pending' }}</strong></div>
                </div>
            </section>
        </div>
    </div>

    @if($prescription->drug)
        <section class="content-card mt-4">
            <div class="content-card-header"><div><span class="section-kicker">Inventory safety</span><h2>Current medicine stock</h2><p>Inventory is checked again inside a locked database transaction during dispensing.</p></div>@can('view', $prescription->drug)<a class="btn btn-sm btn-outline-primary" href="{{ route('drugs.show', $prescription->drug) }}">Open inventory item</a>@endcan</div>
            <div class="row g-3">
                <div class="col-md-3"><div class="inventory-stat"><span>Available</span><strong>{{ $prescription->drug->stock_quantity }} {{ $prescription->drug->unit }}(s)</strong></div></div>
                <div class="col-md-3"><div class="inventory-stat"><span>Reorder level</span><strong>{{ $prescription->drug->reorder_level }}</strong></div></div>
                <div class="col-md-3"><div class="inventory-stat"><span>Batch</span><strong>{{ $prescription->drug->batch_number ?: 'Not recorded' }}</strong></div></div>
                <div class="col-md-3"><div class="inventory-stat"><span>Expiry</span><strong>{{ $prescription->drug->expiry_date?->format('d M Y') ?? 'Not recorded' }}</strong></div></div>
            </div>
        </section>
    @endif

    @can('dispense', $prescription)
        <section class="content-card mt-4 dispense-card">
            <div class="content-card-header"><div><span class="section-kicker">Pharmacist verification</span><h2>Dispense prescription</h2><p>Confirm the correct patient, medicine, strength, dose and quantity before completing this action.</p></div><span class="content-card-icon"><i class="bi bi-bag-check-fill"></i></span></div>
            <form method="POST" action="{{ route('patients.prescriptions.dispense', [$patient, $prescription]) }}" onsubmit="return confirm('Confirm dispensing? Inventory will be deducted and this action cannot be repeated.');">
                @csrf
                @method('PATCH')
                <label class="form-label" for="dispensing_notes">Dispensing and counselling notes</label>
                <textarea class="form-control" id="dispensing_notes" name="dispensing_notes" rows="3" placeholder="Optional counselling, substitution or collection notes">{{ old('dispensing_notes') }}</textarea>
                <div class="d-flex justify-content-end mt-3"><button class="btn btn-success" type="submit"><i class="bi bi-check2-circle me-1"></i> Confirm dispensing</button></div>
            </form>
        </section>
    @endcan

    @if($prescription->status === 'dispensed' && $prescription->dispensing_notes)
        <section class="content-card mt-4"><div class="content-card-header"><div><span class="section-kicker">Dispensing record</span><h2>Pharmacy notes</h2></div></div><p class="mb-0">{!! nl2br(e($prescription->dispensing_notes)) !!}</p></section>
    @endif
@endsection
