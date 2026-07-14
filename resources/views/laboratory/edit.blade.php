@extends('layouts.authenticated')
@section('title', 'Edit '.$test->request_number)
@section('page-title', 'Edit Laboratory Request')
@section('content')
<nav class="ehr-breadcrumb" aria-label="breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="{{ route('laboratory.index') }}">Laboratory</a></li><li class="breadcrumb-item"><a href="{{ route('laboratory.show', $test) }}">{{ $test->request_number }}</a></li><li class="breadcrumb-item active">Edit</li></ol></nav>
<section class="content-card laboratory-form-card"><div class="content-card-header"><div><span class="section-kicker">Request correction</span><h2>{{ $test->test_name }}</h2><p>Only unprocessed requests can be changed.</p></div></div><form method="POST" action="{{ route('laboratory.update', $test) }}">@csrf @method('PUT') @include('laboratory.partials.request-form')<div class="d-flex justify-content-end gap-2 mt-4"><a class="btn btn-outline-secondary" href="{{ route('laboratory.show', $test) }}">Cancel</a><button class="btn btn-primary" type="submit">Save changes</button></div></form></section>
@endsection
