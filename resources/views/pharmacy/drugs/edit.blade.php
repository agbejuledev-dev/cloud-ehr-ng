@extends('layouts.authenticated')
@section('title', 'Edit '.$drug->display_name)
@section('page-title', 'Edit Medicine')
@section('content')
    <nav aria-label="breadcrumb" class="ehr-breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li><li class="breadcrumb-item"><a href="{{ route('drugs.index') }}">Drug inventory</a></li><li class="breadcrumb-item"><a href="{{ route('drugs.show', $drug) }}">{{ $drug->generic_name }}</a></li><li class="breadcrumb-item active">Edit</li></ol></nav>
    <section class="content-card prescription-form-card">
        <div class="content-card-header"><div><span class="section-kicker">Inventory maintenance</span><h2>Edit {{ $drug->display_name }}</h2><p>Stock changes are audited against the authenticated pharmacist account.</p></div><span class="content-card-icon"><i class="bi bi-pencil-square"></i></span></div>
        <form method="POST" action="{{ route('drugs.update', $drug) }}">@csrf @method('PUT') @include('pharmacy.drugs.partials.form')<div class="d-flex justify-content-end gap-2 mt-4"><a class="btn btn-outline-secondary" href="{{ route('drugs.show', $drug) }}">Cancel</a><button class="btn btn-primary" type="submit"><i class="bi bi-save2 me-1"></i> Save inventory</button></div></form>
    </section>
@endsection
