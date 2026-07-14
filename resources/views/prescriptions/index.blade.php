@extends('layouts.authenticated')

@section('title', 'Prescriptions')
@section('page-title', 'Prescription Queue')

@section('content')
    <div class="patient-page-header">
        <div><span class="section-kicker">Pharmacy workflow</span><h2>Prescription queue</h2><p>Review medication orders and complete safe dispensing with automatic stock deduction.</p></div>
        @can('viewAny', App\Models\Drug::class)
            <a class="btn btn-primary" href="{{ route('drugs.index') }}"><i class="bi bi-capsule-pill me-1"></i> Drug inventory</a>
        @endcan
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-4"><article class="metric-card metric-card--warning"><span class="metric-icon"><i class="bi bi-prescription2"></i></span><div><span>Pending prescriptions</span><strong>{{ $pendingCount }}</strong></div></article></div>
        <div class="col-sm-6 col-xl-4"><article class="metric-card metric-card--success"><span class="metric-icon"><i class="bi bi-bag-check-fill"></i></span><div><span>Dispensed today</span><strong>{{ $dispensedToday }}</strong></div></article></div>
        <div class="col-sm-6 col-xl-4"><article class="metric-card metric-card--danger"><span class="metric-icon"><i class="bi bi-exclamation-triangle-fill"></i></span><div><span>Low-stock medicines</span><strong>{{ $lowStockCount }}</strong></div></article></div>
    </div>

    <section class="content-card patient-search-card">
        <form method="GET" action="{{ route('prescriptions.index') }}" class="row g-3 align-items-end">
            <div class="col-lg-6"><label class="form-label" for="q">Search</label><input class="form-control" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Prescription number, medicine, patient ID, name or phone"></div>
            <div class="col-md-4 col-lg-2"><label class="form-label" for="status">Status</label><select class="form-select" id="status" name="status"><option value="">All statuses</option>@foreach(config('pharmacy.prescription_statuses', []) as $value => $label)<option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>@endforeach</select></div>
            <div class="col-md-4 col-lg-2"><label class="form-label" for="date">Date</label><input class="form-control" id="date" name="date" type="date" value="{{ $filters['date'] ?? '' }}"></div>
            <div class="col-lg-2 d-flex gap-2"><button class="btn btn-primary flex-grow-1" type="submit">Filter</button><a class="btn btn-outline-secondary" href="{{ route('prescriptions.index') }}"><i class="bi bi-x-lg"></i></a></div>
        </form>
    </section>

    <section class="content-card mt-4 p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table patient-table align-middle mb-0">
                <thead><tr><th>Prescription</th><th>Patient</th><th>Medicine</th><th>Quantity</th><th>Status</th><th>Prescribed</th><th class="text-end">Action</th></tr></thead>
                <tbody>
                    @forelse($prescriptions as $prescription)
                        <tr>
                            <td><strong>{{ $prescription->prescription_number }}</strong><br><small>Dr. {{ $prescription->doctor?->first_name }} {{ $prescription->doctor?->last_name }}</small></td>
                            <td>{{ $prescription->patient?->full_name }}<br><small>{{ $prescription->patient?->patient_number }}</small></td>
                            <td>{{ $prescription->drug_name }}<br><small>{{ $prescription->dosage }} · {{ $prescription->frequency }}</small></td>
                            <td>{{ $prescription->quantity ?? '—' }} {{ $prescription->drug?->unit ?? 'unit' }}(s)</td>
                            <td><span class="prescription-status prescription-status--{{ $prescription->status }}">{{ config('pharmacy.prescription_statuses.'.$prescription->status, ucfirst($prescription->status)) }}</span></td>
                            <td>{{ $prescription->prescribed_at->format('d M Y, H:i') }}</td>
                            <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('patients.prescriptions.show', [$prescription->patient, $prescription]) }}">Open</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="empty-state"><span><i class="bi bi-prescription2"></i></span><h3>No prescriptions found</h3><p>Adjust the filters or wait for a doctor to submit a medication order.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($prescriptions->hasPages())<div class="p-3 border-top">{{ $prescriptions->links() }}</div>@endif
    </section>
@endsection
