@extends('layouts.authenticated')
@section('title', 'Edit Staff Account')
@section('page-title', 'Edit Staff Account')
@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.staff.index') }}">Staff management</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.staff.show', $staffUser) }}">{{ $staffUser->staff_id }}</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>

    <section class="content-card prescription-form-card">
        <div class="content-card-header">
            <div>
                <span class="section-kicker">Staff governance</span>
                <h2>Update {{ $staffUser->name }}</h2>
                <p>Change approved demographic, department and role information. Account status is managed separately.</p>
            </div>
            <span class="content-card-icon"><i class="bi bi-person-gear"></i></span>
        </div>

        <form method="POST" action="{{ route('admin.staff.update', $staffUser) }}">
            @csrf
            @method('PUT')
            @include('admin.staff.partials.form')
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a class="btn btn-outline-secondary" href="{{ route('admin.staff.show', $staffUser) }}">Cancel</a>
                <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle me-1"></i> Save changes</button>
            </div>
        </form>
    </section>
@endsection
