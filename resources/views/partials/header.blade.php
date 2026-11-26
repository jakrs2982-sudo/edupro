<nav class="navbar navbar-expand-lg navbar-pub sticky-top">
    <div class="container">
        <a class="logo navbar-brand" href="{{ route('home') }}"><i class="bi bi-mortarboard-fill"></i> EduPro</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto ms-lg-4">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">{{ __('messages.home') }}</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('courses') ? 'active' : '' }}" href="{{ route('courses') }}">{{ __('messages.courses') }}</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">{{ __('messages.about') }}</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">{{ __('messages.contact') }}</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                @include('partials.lang')
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">{{ __('messages.dashboard') }}</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost">{{ __('messages.login') }}</a>
                    <a href="{{ route('register') }}" class="btn btn-accent">{{ __('messages.register') }}</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
