@extends('layouts.authenticated')

@section('title', $dashboard['role_name'].' Dashboard')
@section('page-title', $dashboard['role_name'].' Dashboard')

@section('content')
    <section class="dashboard-welcome dashboard-welcome--{{ $dashboard['role_slug'] }}">
        <div>
            <span class="dashboard-kicker">
                <i class="bi bi-calendar2-check-fill"></i>
                {{ now()->format('l, j F Y') }}
            </span>
            <p class="dashboard-eyebrow">{{ $dashboard['eyebrow'] }}</p>
            <h2>
                Welcome,
                @if ($dashboard['role_slug'] === 'doctor')
                    Dr. {{ $user->first_name }}.
                @else
                    {{ $user->first_name }}.
                @endif
            </h2>
            <p><strong>{{ $dashboard['headline'] }}</strong></p>
            <p>{{ $dashboard['description'] }}</p>
        </div>

        <div class="role-display">
            <span>Signed in as</span>
            <strong>
                @if ($dashboard['role_slug'] === 'doctor')
                    Dr. {{ $user->first_name }} {{ $user->last_name }}
                @else
                    {{ $user->first_name }} {{ $user->last_name }}
                @endif
            </strong>
            <small>
                {{ $dashboard['role_name'] }} · {{ $user->staff_id }} ·
                {{ $user->department?->name ?? 'Department not assigned' }}
            </small>
        </div>
    </section>

    <div class="row g-4 mt-1">
        @foreach ($dashboard['metrics'] as $metric)
            <div class="col-sm-6 col-xl-3">
                <article class="metric-card metric-card--{{ $metric['tone'] }}">
                    <span class="metric-icon"><i class="bi {{ $metric['icon'] }}"></i></span>
                    <div>
                        <span>{{ $metric['label'] }}</span>
                        <strong>{{ $metric['value'] }}</strong>
                    </div>
                </article>
            </div>
        @endforeach
    </div>

    @php $trendMax = max(1, ...$trend['values']); @endphp
    <section class="content-card mt-4 dashboard-trend-card">
        <div class="content-card-header">
            <div>
                <span class="section-kicker">Seven-day trend</span>
                <h2>{{ $trend['title'] }}</h2>
                <p>{{ $trend['description'] }}</p>
            </div>
            <div class="dashboard-trend-total"><span>7-day total</span><strong>{{ number_format($trend['total']) }}</strong></div>
        </div>
        <div class="dashboard-trend-chart" role="img" aria-label="{{ $trend['title'] }} seven-day chart">
            @foreach ($trend['labels'] as $index => $label)
                @php $trendHeight = max(6, (int) round(($trend['values'][$index] / $trendMax) * 100)); @endphp
                <div class="dashboard-trend-column">
                    <span class="dashboard-trend-value">{{ $trend['values'][$index] }}</span>
                    <div><i style="height: {{ $trendHeight }}%"></i></div>
                    <small>{{ $label }}</small>
                </div>
            @endforeach
        </div>
    </section>

    <div class="row g-4 mt-1">
        <div class="col-xl-8">
            <section class="content-card h-100">
                <div class="content-card-header">
                    <div>
                        <span class="section-kicker">Role workspace</span>
                        <h2>{{ $dashboard['role_name'] }} access scope</h2>
                        <p>Only workflows authorized for this hospital role are represented here.</p>
                    </div>
                    <span class="content-card-icon"><i class="bi bi-person-check-fill"></i></span>
                </div>

                <div class="capability-grid">
                    @foreach ($dashboard['capabilities'] as $capability)
                        <article class="capability-card">
                            <div class="capability-card-icon"><i class="bi {{ $capability['icon'] }}"></i></div>
                            <div>
                                <div class="capability-card-heading">
                                    <h3>{{ $capability['title'] }}</h3>
                                    <span>{{ $capability['status'] }}</span>
                                </div>
                                <p>{{ $capability['description'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        </div>

        <div class="col-xl-4">
            <section class="content-card h-100">
                <div class="content-card-header">
                    <div>
                        <span class="section-kicker">Account</span>
                        <h2>Quick actions</h2>
                        <p>Manage your secure CloudEHR NG account.</p>
                    </div>
                </div>

                <div class="quick-action-list">
                    <a href="{{ route('profile.edit') }}">
                        <i class="bi bi-person-lines-fill"></i>
                        <span>Edit profile</span>
                        <i class="bi bi-chevron-right"></i>
                    </a>
                    <a href="{{ route('password.change.edit') }}">
                        <i class="bi bi-key-fill"></i>
                        <span>Change password</span>
                        <i class="bi bi-chevron-right"></i>
                    </a>
                    @if ($dashboard['show_system_health'])
                        <a href="{{ route('health') }}" target="_blank" rel="noopener">
                            <i class="bi bi-activity"></i>
                            <span>System health</span>
                            <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                    @endif
                </div>

                <div class="access-summary mt-4">
                    <div><span>Role</span><strong>{{ $dashboard['role_name'] }}</strong></div>
                    <div><span>Department</span><strong>{{ $user->department?->name ?? 'Not assigned' }}</strong></div>
                    <div><span>Account status</span><strong class="text-success">Active</strong></div>
                    <div><span>Last login</span><strong>{{ $user->last_login_at?->format('d M Y, H:i') ?? 'First login' }}</strong></div>
                </div>
            </section>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="{{ $dashboard['show_security_overview'] ? 'col-xl-8' : 'col-12' }}">
            <section class="content-card h-100">
                <div class="content-card-header">
                    <div>
                        <span class="section-kicker">Operational activity</span>
                        <h2>Recent workspace activity</h2>
                        <p>Latest records relevant to your assigned role and account.</p>
                    </div>
                    <span class="content-card-icon"><i class="bi bi-clock-history"></i></span>
                </div>

                <div class="activity-list">
                    @forelse ($dashboard['activities'] as $activity)
                        <article class="activity-item">
                            <span class="activity-icon"><i class="bi {{ $activity['icon'] }}"></i></span>
                            <div>
                                <strong>{{ $activity['title'] }}</strong>
                                <span>{{ $activity['meta'] }}</span>
                            </div>
                            <time>{{ $activity['time'] }}</time>
                        </article>
                    @empty
                        <div class="empty-state">
                            <span><i class="bi bi-inbox"></i></span>
                            <h3>No role activity yet</h3>
                            <p>Relevant clinical or administrative activity will appear here as records are created.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        @if ($dashboard['show_security_overview'])
            <div class="col-xl-4">
                <section class="content-card h-100">
                    <div class="content-card-header">
                        <div>
                            <span class="section-kicker">Administrator controls</span>
                            <h2>Security posture</h2>
                            <p>Core controls protecting staff sessions and access.</p>
                        </div>
                        <span class="content-card-icon"><i class="bi bi-shield-lock-fill"></i></span>
                    </div>

                    <div class="security-control-list security-control-list--compact">
                        <div><i class="bi bi-check2-circle"></i><span><strong>Rate-limited login</strong><small>Failed attempts are blocked and audited.</small></span></div>
                        <div><i class="bi bi-check2-circle"></i><span><strong>Encrypted sessions</strong><small>Database sessions expire after inactivity.</small></span></div>
                        <div><i class="bi bi-check2-circle"></i><span><strong>Role authorization</strong><small>Least-privilege access is enforced.</small></span></div>
                        <div><i class="bi bi-check2-circle"></i><span><strong>Audit trail</strong><small>Authentication events are attributable.</small></span></div>
                    </div>
                </section>
            </div>
        @endif
    </div>
@endsection
