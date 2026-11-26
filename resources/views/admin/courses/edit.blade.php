@extends('layouts.panel')
@section('title', __('admin.edit_course'))

@section('content')
<div class="page-top"><h1>{{ __('admin.edit_course') }}</h1></div>
<div class="panel-card p-4">
    <form method="POST" action="{{ route('admin.courses.update', $course) }}">
        @csrf @method('PUT')
        @include('admin.courses._form')
    </form>
</div>
@endsection
