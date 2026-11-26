@extends('layouts.panel')
@section('title', __('admin.add_course'))

@section('content')
<div class="page-top"><h1>{{ __('admin.add_course') }}</h1></div>
<div class="panel-card p-4">
    <form method="POST" action="{{ route('admin.courses.store') }}">
        @csrf
        @include('admin.courses._form')
    </form>
</div>
@endsection
