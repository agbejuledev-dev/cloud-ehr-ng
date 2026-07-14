@extends('layouts.authenticated')

@section('title', 'Audit Event')
@section('page-title', 'Audit Event Details')

@section('content')
    @php
        $status = $auditLog->status_code;
        $statusClass = $status === null ? 'neutral' : ($status >= 500 ? 'danger' : ($status >= 400 ? 'warning' : 'success'));
        $subjectType = $auditLog->subject_type ? class_basename($auditLog->subject_type) : 'None';
    @endphp

    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('audit-logs.index') }}">Audit & Activity</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $auditLog->public_id }}</li>
        </ol>
    </nav>

    <section class="audit-hero">
        <div>
            <span class="section-kicker text-white-50">Immutable audit record</span>
            <h2>{{ $auditLog->action }}</h2>
            <p>{{ $auditLog->description ?: 'No additional description was recorded for this event.' }}</p>
        </div>
        <div class="audit-period-badge">
            <span>Recorded at</span>
            <strong>{{ $auditLog->created_at?->format('d M Y, H:i:s') }}</strong>
        </div>
    </section>

    <section class="content-card mt-4">
        <div class="d-flex align-items-center justify-content-between gap-3 mb-4">
            <div>
                <span class="section-kicker">Event identity</span>
                <h3 class="h5 mb-0">Request and actor context</h3>
            </div>
            <span class="audit-status audit-status--{{ $statusClass }}">HTTP {{ $status ?? 'N/A' }}</span>
        </div>

        <div class="audit-detail-grid">
            <div class="audit-detail-item"><span>Audit public ID</span><strong>{{ $auditLog->public_id }}</strong></div>
            <div class="audit-detail-item"><span>Event group</span><strong>{{ str($auditLog->event)->headline() }}</strong></div>
            <div class="audit-detail-item"><span>Action</span><strong>{{ $auditLog->action }}</strong></div>
            <div class="audit-detail-item"><span>Actor</span><strong>{{ $auditLog->user?->name ?? 'System / unauthenticated' }}</strong></div>
            <div class="audit-detail-item"><span>Staff ID</span><strong>{{ $auditLog->user?->staff_id ?? 'Not available' }}</strong></div>
            <div class="audit-detail-item"><span>Actor email</span><strong>{{ $auditLog->user?->email ?? 'Not available' }}</strong></div>
            <div class="audit-detail-item"><span>IP address</span><strong>{{ $auditLog->ip_address ?? 'Not available' }}</strong></div>
            <div class="audit-detail-item"><span>Browser</span><strong>{{ $auditLog->browser ?? 'Not detected' }}</strong></div>
            <div class="audit-detail-item"><span>HTTP request</span><strong>{{ $auditLog->http_method ?? 'N/A' }} · {{ $auditLog->route_name ?? 'Unresolved route' }}</strong></div>
            <div class="audit-detail-item"><span>Subject type</span><strong>{{ $subjectType }}</strong></div>
            <div class="audit-detail-item"><span>Subject public ID</span><strong>{{ $auditLog->subject_public_id ?? 'Not linked' }}</strong></div>
            <div class="audit-detail-item"><span>Recorded timestamp</span><strong>{{ $auditLog->created_at?->toIso8601String() }}</strong></div>
        </div>
    </section>

    <div class="row g-4 mt-1">
        <div class="col-lg-6">
            <section class="content-card h-100">
                <span class="section-kicker">Before state</span>
                <h3 class="h5 mb-3">Previous values</h3>
                <pre class="audit-json mb-0">{{ json_encode($auditLog->old_values ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}</pre>
            </section>
        </div>
        <div class="col-lg-6">
            <section class="content-card h-100">
                <span class="section-kicker">After state</span>
                <h3 class="h5 mb-3">New values</h3>
                <pre class="audit-json mb-0">{{ json_encode($auditLog->new_values ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}</pre>
            </section>
        </div>
    </div>

    <section class="content-card mt-4">
        <span class="section-kicker">Client context</span>
        <h3 class="h5 mb-3">User agent</h3>
        <p class="mb-0 text-break">{{ $auditLog->user_agent ?? 'No user-agent string was recorded.' }}</p>
    </section>
@endsection
