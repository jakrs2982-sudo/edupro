@extends('layouts.panel')
@section('title', __('admin.add_user'))

@section('content')
<div class="page-top"><h1>{{ __('admin.add_user') }}</h1></div>
<div class="panel-card p-4">
    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf
        @include('admin.users._form')
    </form>
</div>
@endsection
