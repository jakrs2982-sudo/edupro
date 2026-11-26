@extends('layouts.panel')
@section('title', __('teacher.edit_live'))

@section('content')
<div class="page-top"><h1>{{ __('teacher.edit_live') }}</h1></div>
<div class="panel-card p-4">
    <form method="POST" action="{{ route('teacher.live.update', $liveClass) }}">
        @csrf @method('PUT')
        @include('teacher.live._form')
    </form>
</div>
@endsection
