@extends('layouts.authenticated')

@section('title', 'Operational Reports')
@section('page-title', 'Operational Reports')

@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Reports</li>
        </ol>
    </nav>

    <section class="report-hero">
        <div>
            <span class="section-kicker text-white-50">Administrator analytics</span>
            <h2>Hospital operations at a glance</h2>
            <p>Review patient activity, clinical workload, pharmacy operations and laboratory throughput without exposing internal database identifiers.</p>
        </div>
        <div class="report-period-badge">
            <span>Reporting period</span>
            <strong>{{ $report['period']['label'] }}</strong>
        </div>
    </section>

    <section class="content-card mt-4">
        <form method="GET" action="{{ route('reports.index') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label" for="preset">Quick period</label>
                <select class="form-select" id="preset" name="preset">
                    <option value="" @selected((string) $filters['preset'] === '')>Custom dates</option>
                    @foreach (['7' => 'Last 7 days', '30' => 'Last 30 days', '90' => 'Last 90 days', '365' => 'Last 365 days'] as $value => $label)
                        <option value="{{ $value }}" @selected((string) $filters['preset'] === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="start_date">Start date</label>
                <input class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" type="date" value="{{ $filters['start_date'] }}">
                @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label" for="end_date">End date</label>
                <input class="form-control @error('end_date') is-invalid @enderror" id="end_date" name="end_date" type="date" value="{{ $filters['end_date'] }}">
                @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary w-100" type="submit"><i class="bi bi-funnel-fill me-1"></i> Apply period</button>
            </div>
        </form>
    </section>

    <div class="row g-3 mt-1">
        @foreach ($report['metrics'] as $metric)
            <div class="col-sm-6 col-xl-3">
                <article class="metric-card metric-card--{{ $metric['tone'] }} h-100">
                    <span class="metric-icon"><i class="bi {{ $metric['icon'] }}"></i></span>
                    <div><span>{{ $metric['label'] }}</span><strong>{{ number_format($metric['value']) }}</strong></div>
                </article>
            </div>
        @endforeach
    </div>

    @php
        $chartMax = max(1, ...collect($report['activity_trend']['series'])->flatMap(fn ($series) => $series['values'])->all());
    @endphp
    <div class="row g-4 mt-1">
        <div class="col-xl-8">
            <section class="content-card h-100">
                <div class="content-card-header">
                    <div>
                        <span class="section-kicker">Activity trend</span>
                        <h2>Daily hospital workload</h2>
                        <p>Patient registrations, appointments and consultations in the selected period.</p>
                    </div>
                    <span class="content-card-icon"><i class="bi bi-bar-chart-line-fill"></i></span>
                </div>

                <div class="report-chart-legend">
                    @foreach ($report['activity_trend']['series'] as $series)
                        <span><i class="report-legend-dot report-legend-dot--{{ $series['tone'] }}"></i>{{ $series['name'] }}</span>
                    @endforeach
                </div>
                <div class="report-chart" role="img" aria-label="Daily activity chart">
                    @foreach ($report['activity_trend']['labels'] as $index => $label)
                        <div class="report-chart-day">
                            <div class="report-chart-bars">
                                @foreach ($report['activity_trend']['series'] as $series)
                                    @php $height = max(4, (int) round(($series['values'][$index] / $chartMax) * 100)); @endphp
                                    <span class="report-chart-bar report-chart-bar--{{ $series['tone'] }}" style="height: {{ $height }}%" title="{{ $series['name'] }}: {{ $series['values'][$index] }}"></span>
                                @endforeach
                            </div>
                            <small>{{ $label }}</small>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        <div class="col-xl-4">
            <section class="content-card h-100">
                <div class="content-card-header">
                    <div>
                        <span class="section-kicker">Pharmacy inventory</span>
                        <h2>Stock readiness</h2>
                        <p>Current medicine inventory indicators.</p>
                    </div>
                    <span class="content-card-icon"><i class="bi bi-capsule-pill"></i></span>
                </div>
                <div class="report-inventory-grid">
                    <div><span>Active medicines</span><strong>{{ number_format($report['inventory']['active']) }}</strong></div>
                    <div><span>Low stock</span><strong class="text-warning">{{ number_format($report['inventory']['low_stock']) }}</strong></div>
                    <div><span>Expired</span><strong class="text-danger">{{ number_format($report['inventory']['expired']) }}</strong></div>
                </div>
            </section>
        </div>
    </div>

    <div class="row g-4 mt-1">
        @foreach ([
            ['title' => 'Appointment status', 'items' => $report['appointment_statuses'], 'icon' => 'bi-calendar2-check-fill'],
            ['title' => 'Prescription status', 'items' => $report['prescription_statuses'], 'icon' => 'bi-prescription2'],
            ['title' => 'Laboratory status', 'items' => $report['laboratory_statuses'], 'icon' => 'bi-test-tube'],
        ] as $breakdown)
            <div class="col-lg-4">
                <section class="content-card h-100">
                    <div class="content-card-header">
                        <div><span class="section-kicker">Workflow distribution</span><h2>{{ $breakdown['title'] }}</h2></div>
                        <span class="content-card-icon"><i class="bi {{ $breakdown['icon'] }}"></i></span>
                    </div>
                    <div class="report-breakdown-list">
                        @forelse ($breakdown['items'] as $item)
                            <div><span>{{ $item['label'] }}</span><strong>{{ number_format($item['value']) }}</strong></div>
                        @empty
                            <p class="text-muted mb-0">No records in this period.</p>
                        @endforelse
                    </div>
                </section>
            </div>
        @endforeach
    </div>

    <div class="row g-4 mt-1">
        <div class="col-xl-7">
            <section class="content-card h-100">
                <div class="content-card-header">
                    <div><span class="section-kicker">Clinical intelligence</span><h2>Most recorded diagnoses</h2><p>Grouped by diagnosis code and description.</p></div>
                    <span class="content-card-icon"><i class="bi bi-clipboard2-data-fill"></i></span>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Code</th><th>Diagnosis</th><th class="text-end">Count</th></tr></thead>
                        <tbody>
                            @forelse ($report['top_diagnoses'] as $diagnosis)
                                <tr><td><span class="diagnosis-code">{{ $diagnosis['code'] ?: '—' }}</span></td><td>{{ $diagnosis['description'] }}</td><td class="text-end fw-bold">{{ $diagnosis['count'] }}</td></tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-4">No diagnoses recorded in this period.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <div class="col-xl-5">
            <section class="content-card h-100">
                <div class="content-card-header">
                    <div><span class="section-kicker">Secure exports</span><h2>Download CSV reports</h2><p>Exports are audited and protected against spreadsheet formula injection.</p></div>
                    <span class="content-card-icon"><i class="bi bi-file-earmark-arrow-down-fill"></i></span>
                </div>
                <div class="report-export-list">
                    @foreach ($exports as $key => $label)
                        <a href="{{ route('reports.export', ['report' => $key, 'start_date' => $filters['start_date'], 'end_date' => $filters['end_date']]) }}">
                            <span><i class="bi bi-filetype-csv"></i><strong>{{ $label }}</strong></span>
                            <i class="bi bi-download"></i>
                        </a>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
@endsection
