@extends('layouts.panel')
@section('title', __('teacher.edit_course'))

@section('content')
<div class="page-top"><h1>{{ __('teacher.edit_course') }}</h1></div>
<div class="panel-card p-4">
    <form method="POST" action="{{ route('teacher.courses.update', $course) }}">
        @csrf @method('PUT')
        @include('teacher.courses._form')
    </form>
</div>
@endsection
