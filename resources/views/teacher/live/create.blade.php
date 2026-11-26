@extends('layouts.panel')
@section('title', __('teacher.schedule_class'))

@section('content')
<div class="page-top"><h1>{{ __('teacher.schedule_class') }}</h1></div>
<div class="panel-card p-4">
    <form method="POST" action="{{ route('teacher.live.store') }}">
        @csrf
        @include('teacher.live._form')
    </form>
</div>
@endsection
