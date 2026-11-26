@extends('layouts.panel')
@section('title', __('teacher.new_course'))

@section('content')
<div class="page-top"><h1>{{ __('teacher.new_course') }}</h1></div>
<div class="panel-card p-4">
    <form method="POST" action="{{ route('teacher.courses.store') }}">
        @csrf
        @include('teacher.courses._form')
    </form>
</div>
@endsection
