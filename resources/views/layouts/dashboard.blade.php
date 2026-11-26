<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    @include('partials.head')
    <title>@yield('title', __('messages.dashboard')) | EduPro</title>
</head>
<body class="dash">
    @include('partials.sidebar')
    <div class="dash-main">
        <div class="topbar">
            <span class="who">{{ auth()->user()->name }} <small>{{ __('messages.' . auth()->user()->role) }}</small></span>
            @include('partials.lang')
        </div>
        <div class="dash-body">
            <section class="banner">
                <p>{{ __('messages.welcome_back') }}, {{ auth()->user()->name }}</p>
                <h1>@yield('banner')</h1>
            </section>
            <div class="stats">
                @yield('stats')
            </div>
            <p class="soon"><i class="bi bi-hammer"></i> {{ __('messages.coming_soon') }}</p>
        </div>
    </div>
</body>
</html>
