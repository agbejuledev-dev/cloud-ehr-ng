@extends('layouts.authenticated')

@section('title', 'Patients')
@section('page-title', 'Patient Records')

@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Patients</li>
        </ol>
    </nav>

    <div class="patient-page-header">
        <div>
            <span class="section-kicker">Electronic patient index</span>
            <h2>Search and manage patient records</h2>
            <p>Search by patient ID, name, phone number or email address.</p>
        </div>
        @can('create', App\Models\Patient::class)
            <a class="btn btn-primary" href="{{ route('patients.create') }}"><i class="bi bi-person-plus-fill me-1"></i> Register patient</a>
        @endcan
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card metric-card--primary">
                <span class="metric-icon"><i class="bi bi-person-vcard-fill"></i></span>
                <div><span>Total patient records</span><strong>{{ number_format($totalPatients) }}</strong></div>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card metric-card--success">
                <span class="metric-icon"><i class="bi bi-person-plus-fill"></i></span>
                <div><span>Registered today</span><strong>{{ number_format($registeredToday) }}</strong></div>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card metric-card--info">
                <span class="metric-icon"><i class="bi bi-filter-circle-fill"></i></span>
                <div><span>Current result</span><strong>{{ number_format($patients->total()) }}</strong></div>
            </article>
        </div>
    </div>

    <section class="content-card patient-search-card">
        <form method="GET" action="{{ route('patients.index') }}" class="row g-3 align-items-end">
            <div class="col-lg-5">
                <label class="form-label" for="q">Patient search</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input class="form-control" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Patient ID, name, phone or email">
                </div>
            </div>
            <div class="col-md-4 col-lg-2">
                <label class="form-label" for="gender">Gender</label>
                <select class="form-select" id="gender" name="gender">
                    <option value="">All genders</option>
                    @foreach (config('nigeria.genders') as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['gender'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-lg-2">
                <label class="form-label" for="state">State</label>
                <select class="form-select" id="state" name="state">
                    <option value="">All states</option>
                    @foreach (config('nigeria.states') as $state)
                        <option value="{{ $state }}" @selected(($filters['state'] ?? '') === $state)>{{ $state }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-lg-1">
                <label class="form-label" for="blood_group">Blood</label>
                <select class="form-select" id="blood_group" name="blood_group">
                    <option value="">All</option>
                    @foreach (config('nigeria.blood_groups') as $value)
                        <option value="{{ $value }}" @selected(($filters['blood_group'] ?? '') === $value)>{{ $value }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2 d-flex gap-2">
                <button class="btn btn-primary flex-grow-1" type="submit">Search</button>
                <a class="btn btn-outline-secondary" href="{{ route('patients.index') }}" aria-label="Clear search"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </section>

    <section class="content-card mt-4 p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table patient-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Patient ID</th>
                        <th>Demographics</th>
                        <th>Contact</th>
                        <th>Registered</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($patients as $patient)
                        <tr>
                            <td>
                                <div class="patient-table-person">
                                    <span>{{ strtoupper(substr($patient->first_name, 0, 1).substr($patient->surname, 0, 1)) }}</span>
                                    <div><strong>{{ $patient->full_name }}</strong><small>{{ $patient->state }}, {{ $patient->local_government }}</small></div>
                                </div>
                            </td>
                            <td><a class="patient-number-link" href="{{ route('patients.show', $patient) }}">{{ $patient->patient_number }}</a></td>
                            <td>{{ ucfirst($patient->gender) }} · {{ $patient->age }} years<br><small>{{ $patient->blood_group ?: 'Blood group unknown' }}</small></td>
                            <td>{{ $patient->phone ?: 'No phone' }}<br><small>{{ $patient->email ?: 'No email' }}</small></td>
                            <td>{{ $patient->registration_date->format('d M Y') }}<br><small>{{ $patient->registeredBy?->staff_id ?? 'System' }}</small></td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a class="btn btn-outline-primary" href="{{ route('patients.show', $patient) }}" title="View record"><i class="bi bi-eye-fill"></i></a>
                                    @can('update', $patient)
                                        <a class="btn btn-outline-secondary" href="{{ route('patients.edit', $patient) }}" title="Edit demographics"><i class="bi bi-pencil-fill"></i></a>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="empty-state py-5"><span><i class="bi bi-person-x"></i></span><h3>No patient records found</h3><p>Adjust the search filters or register a new patient.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($patients->hasPages())
            <div class="p-3 border-top">{{ $patients->links() }}</div>
        @endif
    </section>
@endsection
