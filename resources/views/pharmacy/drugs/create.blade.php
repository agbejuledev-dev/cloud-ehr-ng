@extends('layouts.authenticated')
@section('title', 'Add Medicine')
@section('page-title', 'Add Medicine')
@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li><li class="breadcrumb-item"><a href="{{ route('drugs.index') }}">Drug inventory</a></li><li class="breadcrumb-item active">Add medicine</li></ol></nav>
    <section class="content-card prescription-form-card">
        <div class="content-card-header"><div><span class="section-kicker">Pharmacy catalogue</span><h2>Add inventory item</h2><p>Record medicine identity, batch, expiry and stock controls.</p></div><span class="content-card-icon"><i class="bi bi-capsule-pill"></i></span></div>
        <form method="POST" action="{{ route('drugs.store') }}">@csrf @include('pharmacy.drugs.partials.form')<div class="d-flex justify-content-end gap-2 mt-4"><a class="btn btn-outline-secondary" href="{{ route('drugs.index') }}">Cancel</a><button class="btn btn-primary" type="submit"><i class="bi bi-plus-circle me-1"></i> Add medicine</button></div></form>
    </section>
@endsection
