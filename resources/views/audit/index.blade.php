@extends('layouts.authenticated')

@section('title', 'Audit & Activity')
@section('page-title', 'Audit Trail & Activity Monitoring')

@section('content')
    @php
        $chartMax = max(1, (int) collect($dailySeries)->max('total'));
    @endphp

    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Audit & Activity</li>
        </ol>
    </nav>

    <section class="audit-hero">
        <div>
            <span class="section-kicker text-white-50">Security governance</span>
            <h2>Trace every significant system action</h2>
            <p>Review append-only activity records, investigate access patterns and export a controlled compliance record.</p>
        </div>
        <div class="audit-period-badge">
            <span>Current monitoring period</span>
            <strong>{{ $start->format('d M Y') }} — {{ $end->format('d M Y') }}</strong>
        </div>
    </section>

    <div class="row g-3 my-1">
        <div class="col-sm-6 col-xl-2">
            <article class="metric-card metric-card--primary">
                <span class="metric-icon"><i class="bi bi-list-check"></i></span>
                <div><span>Total events</span><strong>{{ number_format($summary['total']) }}</strong></div>
            </article>
        </div>
        <div class="col-sm-6 col-xl-2">
            <article class="metric-card metric-card--success">
                <span class="metric-icon"><i class="bi bi-check2-circle"></i></span>
                <div><span>Successful</span><strong>{{ number_format($summary['successful']) }}</strong></div>
            </article>
        </div>
        <div class="col-sm-6 col-xl-2">
            <article class="metric-card metric-card--danger">
                <span class="metric-icon"><i class="bi bi-exclamation-octagon-fill"></i></span>
                <div><span>Failed / denied</span><strong>{{ number_format($summary['failed']) }}</strong></div>
            </article>
        </div>
        <div class="col-sm-6 col-xl-2">
            <article class="metric-card metric-card--warning">
                <span class="metric-icon"><i class="bi bi-pencil-square"></i></span>
                <div><span>Data changes</span><strong>{{ number_format($summary['changes']) }}</strong></div>
            </article>
        </div>
        <div class="col-sm-6 col-xl-2">
            <article class="metric-card metric-card--info">
                <span class="metric-icon"><i class="bi bi-people-fill"></i></span>
                <div><span>Active users</span><strong>{{ number_format($summary['unique_users']) }}</strong></div>
            </article>
        </div>
        <div class="col-sm-6 col-xl-2">
            <article class="metric-card metric-card--neutral">
                <span class="metric-icon"><i class="bi bi-router-fill"></i></span>
                <div><span>Unique IPs</span><strong>{{ number_format($summary['unique_ips']) }}</strong></div>
            </article>
        </div>
    </div>

    <section class="content-card audit-filter-card mt-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
            <div>
                <span class="section-kicker">Investigation filters</span>
                <h3 class="h5 mb-0">Narrow the audit trail</h3>
            </div>
            <a class="btn btn-outline-success" href="{{ route('audit-logs.export', request()->query()) }}">
                <i class="bi bi-file-earmark-spreadsheet-fill me-1"></i> Export filtered CSV
            </a>
        </div>

        <form method="GET" action="{{ route('audit-logs.index') }}" class="row g-3">
            <div class="col-lg-4">
                <label class="form-label" for="q">Search activity</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input class="form-control" id="q" name="q" value="{{ request('q') }}" minlength="2" maxlength="100" placeholder="Action, actor, IP, route or public ID">
                </div>
            </div>
            <div class="col-md-6 col-lg-2">
                <label class="form-label" for="start_date">Start date</label>
                <input class="form-control" id="start_date" name="start_date" type="date" value="{{ request('start_date', $start->toDateString()) }}">
            </div>
            <div class="col-md-6 col-lg-2">
                <label class="form-label" for="end_date">End date</label>
                <input class="form-control" id="end_date" name="end_date" type="date" value="{{ request('end_date', $end->toDateString()) }}">
            </div>
            <div class="col-md-6 col-lg-2">
                <label class="form-label" for="user">Actor</label>
                <select class="form-select" id="user" name="user">
                    <option value="">All actors</option>
                    @foreach ($users as $actor)
                        <option value="{{ $actor->public_id }}" @selected(request('user') === $actor->public_id)>{{ $actor->name }} · {{ $actor->staff_id }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 col-lg-2">
                <label class="form-label" for="event">Event group</label>
                <select class="form-select" id="event" name="event">
                    <option value="">All groups</option>
                    @foreach ($events as $event)
                        <option value="{{ $event }}" @selected(request('event') === $event)>{{ str($event)->headline() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 col-lg-4">
                <label class="form-label" for="action">Action</label>
                <select class="form-select" id="action" name="action">
                    <option value="">All actions</option>
                    @foreach ($actions as $action)
                        <option value="{{ $action }}" @selected(request('action') === $action)>{{ $action }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 col-lg-2">
                <label class="form-label" for="method">HTTP method</label>
                <select class="form-select" id="method" name="method">
                    <option value="">All methods</option>
                    @foreach (['GET', 'POST', 'PUT', 'PATCH', 'DELETE'] as $method)
                        <option value="{{ $method }}" @selected(request('method') === $method)>{{ $method }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 col-lg-3">
                <label class="form-label" for="status_group">Response status</label>
                <select class="form-select" id="status_group" name="status_group">
                    <option value="">All statuses</option>
                    <option value="success" @selected(request('status_group') === 'success')>Successful</option>
                    <option value="client_error" @selected(request('status_group') === 'client_error')>Denied / client error</option>
                    <option value="server_error" @selected(request('status_group') === 'server_error')>Server error</option>
                </select>
            </div>
            <div class="col-md-6 col-lg-3 d-flex align-items-end gap-2">
                <button class="btn btn-primary flex-grow-1" type="submit"><i class="bi bi-funnel-fill me-1"></i> Apply filters</button>
                <a class="btn btn-outline-secondary" href="{{ route('audit-logs.index') }}" aria-label="Clear filters"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </section>

    <div class="row g-4 mt-1">
        <div class="col-xl-8">
            <section class="content-card h-100">
                <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
                    <div>
                        <span class="section-kicker">Fourteen-day activity</span>
                        <h3 class="h5 mb-0">System events and failures</h3>
                    </div>
                    <div class="d-flex gap-3 small text-secondary">
                        <span><i class="bi bi-square-fill text-primary me-1"></i>Total</span>
                        <span><i class="bi bi-square-fill text-danger me-1"></i>Failed</span>
                    </div>
                </div>
                <div class="audit-activity-chart" aria-label="Fourteen day audit activity chart">
                    @foreach ($dailySeries as $day)
                        <div class="audit-chart-day" title="{{ $day['label'] }}: {{ $day['total'] }} total, {{ $day['failed'] }} failed">
                            <div class="audit-chart-bars">
                                <i class="audit-chart-total" style="height: {{ max(4, round(($day['total'] / $chartMax) * 100)) }}%"></i>
                                <i class="audit-chart-failed" style="height: {{ max(4, round(($day['failed'] / $chartMax) * 100)) }}%"></i>
                            </div>
                            <small>{{ $day['label'] }}</small>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
        <div class="col-xl-4">
            <section class="content-card h-100">
                <span class="section-kicker">Most frequent</span>
                <h3 class="h5 mb-3">Top actions in this period</h3>
                <div class="audit-breakdown-list">
                    @forelse ($topActions as $item)
                        <div><span>{{ $item->action }}</span><strong>{{ number_format($item->total) }}</strong></div>
                    @empty
                        <p class="text-secondary mb-0">No activity is available for this period.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>

    <section class="content-card mt-4 p-0 overflow-hidden">
        <div class="p-4 pb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <span class="section-kicker">Append-only event register</span>
                <h3 class="h5 mb-0">Audit records</h3>
            </div>
            <span class="badge text-bg-light border">{{ number_format($logs->total()) }} matching events</span>
        </div>
        <div class="table-responsive">
            <table class="table audit-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Actor</th>
                        <th>Action</th>
                        <th>Context</th>
                        <th>Status</th>
                        <th class="text-end">Details</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        @php
                            $status = $log->status_code;
                            $statusClass = $status === null ? 'neutral' : ($status >= 500 ? 'danger' : ($status >= 400 ? 'warning' : 'success'));
                        @endphp
                        <tr>
                            <td><strong>{{ $log->created_at?->format('d M Y') }}</strong><br><small class="text-secondary">{{ $log->created_at?->format('H:i:s') }}</small></td>
                            <td>
                                <div class="audit-actor">
                                    <strong>{{ $log->user?->name ?? 'System / unauthenticated' }}</strong>
                                    <small>{{ $log->user?->staff_id ?? 'No staff ID' }} · {{ $log->ip_address ?? 'IP unavailable' }}</small>
                                </div>
                            </td>
                            <td><span class="audit-action-code">{{ $log->action }}</span><br><small class="text-secondary">{{ str($log->event)->headline() }}</small></td>
                            <td>{{ str($log->description ?: 'No description recorded')->limit(95) }}<br><small class="text-secondary">{{ $log->http_method }} {{ $log->route_name ?? 'Unresolved route' }}</small></td>
                            <td><span class="audit-status audit-status--{{ $statusClass }}">{{ $status ?? 'N/A' }}</span></td>
                            <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('audit-logs.show', $log) }}" aria-label="View audit event"><i class="bi bi-eye-fill"></i></a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-5 text-secondary"><i class="bi bi-inbox fs-2 d-block mb-2"></i>No audit records match these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($logs->hasPages())
            <div class="p-3 border-top">{{ $logs->links() }}</div>
        @endif
    </section>

    <section class="content-card mt-4">
        <span class="section-kicker">Attention queue</span>
        <h3 class="h5 mb-3">Recent security-relevant activity</h3>
        <div class="audit-alert-list">
            @forelse ($securityAlerts as $alert)
                <a href="{{ route('audit-logs.show', $alert) }}">
                    <div>
                        <strong>{{ $alert->action }}</strong>
                        <small>{{ $alert->user?->name ?? 'System / unauthenticated' }} · {{ $alert->created_at?->diffForHumans() }}</small>
                    </div>
                    <i class="bi bi-chevron-right"></i>
                </a>
            @empty
                <p class="text-secondary mb-0">No recent security alerts were detected.</p>
            @endforelse
        </div>
    </section>
@endsection
