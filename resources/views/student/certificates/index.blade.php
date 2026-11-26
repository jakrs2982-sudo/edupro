@extends('layouts.panel')
@section('title', __('student.certificates_title'))

@section('content')
<div class="page-top"><h1>{{ __('student.certificates_title') }}</h1></div>

<div class="row g-4">
@forelse ($courses as $c)
    <div class="col-md-6 col-xl-4">
        <div class="panel-card p-4 text-center h-100">
            <i class="bi bi-award-fill cert-icon"></i>
            <h2 class="h5 mt-2">{{ $c->title }}</h2>
            <a href="{{ route('student.certificates.show', $c) }}" class="btn btn-primary mt-2">{{ __('student.view_certificate') }}</a>
        </div>
    </div>
@empty
    <div class="col-12"><div class="panel-card p-5 text-center text-secondary">{{ __('student.no_certs') }}</div></div>
@endforelse
</div>
@endsection
