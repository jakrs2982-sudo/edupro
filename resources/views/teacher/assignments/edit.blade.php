@extends('layouts.panel')
@section('title', __('teacher.edit_assignment'))

@section('content')
<div class="page-top"><h1>{{ __('teacher.edit_assignment') }}</h1></div>
<div class="panel-card p-4">
    <form method="POST" action="{{ route('teacher.assignments.update', $assignment) }}">
        @csrf @method('PUT')
        @include('teacher.assignments._form')
    </form>
</div>
@endsection
