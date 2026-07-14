@extends('layouts.authenticated')

@section('title', 'Global Search')
@section('page-title', 'Global Search')

@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Search</li>
        </ol>
    </nav>

    <section class="search-hero">
        <div>
            <span class="section-kicker text-white-50">Permission-aware retrieval</span>
            <h2>Search the hospital workspace</h2>
            <p>Results are limited to modules your role is authorized to view.</p>
        </div>
        <form method="GET" action="{{ route('search.index') }}" class="global-search-form global-search-form--hero">
            <i class="bi bi-search"></i>
            <input name="q" value="{{ $query }}" minlength="2" maxlength="100" aria-label="Search query" placeholder="Patient ID, name, appointment, medicine or test" required>
            <button type="submit">Search</button>
        </form>
    </section>

    @if ($query !== '')
        <div class="search-summary mt-4">
            <span>Showing secure results for</span>
            <strong>“{{ $query }}”</strong>
        </div>
    @endif

    <div class="row g-4 mt-1">
        @forelse ($groups as $group)
            <div class="col-xl-6">
                <section class="content-card h-100 search-result-group">
                    <div class="content-card-header">
                        <div><span class="section-kicker">Authorized module</span><h2>{{ $group['group'] }}</h2></div>
                        <span class="content-card-icon"><i class="bi {{ $group['icon'] }}"></i></span>
                    </div>
                    <div class="search-result-list">
                        @foreach ($group['results'] as $result)
                            <a href="{{ $result['url'] }}">
                                <span><strong>{{ $result['title'] }}</strong><small>{{ $result['meta'] }}</small></span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        @endforeach
                    </div>
                </section>
            </div>
        @empty
            <div class="col-12">
                <section class="content-card">
                    <div class="empty-state">
                        <span><i class="bi bi-search"></i></span>
                        <h3>{{ $query === '' ? 'Start a secure search' : 'No authorized results found' }}</h3>
                        <p>{{ $query === '' ? 'Enter at least two characters to search the modules available to your role.' : 'Check the spelling or try a patient ID, staff-facing reference number, name, medicine or laboratory test.' }}</p>
                    </div>
                </section>
            </div>
        @endforelse
    </div>
@endsection
