@extends('layouts.panel')
@section('title', __('teacher.add_assignment'))

@section('content')
<div class="page-top"><h1>{{ __('teacher.add_assignment') }}</h1></div>
<div class="panel-card p-4">
    <form method="POST" action="{{ route('teacher.assignments.store') }}">
        @csrf
        @include('teacher.assignments._form')
    </form>
</div>
@endsection
