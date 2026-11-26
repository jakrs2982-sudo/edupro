@extends('layouts.panel')
@section('title', __('admin.edit_user'))

@section('content')
<div class="page-top"><h1>{{ __('admin.edit_user') }}</h1></div>
<div class="panel-card p-4">
    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf @method('PUT')
        @include('admin.users._form')
    </form>
</div>
@endsection
