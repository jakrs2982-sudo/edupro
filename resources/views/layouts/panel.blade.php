<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    @include('partials.head')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/teacher.css') }}">
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
    <link rel="stylesheet" href="{{ asset('css/payment.css') }}">
    <title>@yield('title', __('messages.dashboard')) | EduPro</title>
</head>
<body class="dash">
    @include('partials.sidebar')
    <div class="dash-main">
        <div class="topbar">
            <span class="who">{{ auth()->user()->name }} <small>{{ __('messages.' . auth()->user()->role) }}</small></span>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('home') }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-house-door-fill"></i> {{ __('messages.home') }}
                </a>
                @include('partials.lang')
            </div>
        </div>
        <div class="dash-body">
            @if (session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
            @if (session('err'))<div class="alert alert-danger">{{ session('err') }}</div>@endif
            @yield('content')
        </div>
    </div>
</body>
</html>
