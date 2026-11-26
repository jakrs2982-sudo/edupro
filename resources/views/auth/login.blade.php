<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    @include('partials.head')
    <title>{{ __('messages.login') }} | EduPro</title>
</head>
<body class="auth-body">
<div class="auth">
    <aside class="auth-side">
        <a href="{{ route('home') }}" class="logo"><i class="bi bi-mortarboard-fill"></i> EduPro</a>
        <h2>{{ __('messages.hero_title') }}</h2>
        <p>{{ __('messages.hero_sub') }}</p>
    </aside>
    <main class="auth-main">
        <div class="auth-top">@include('partials.lang')</div>
        <form method="POST" action="{{ route('login') }}" class="auth-form">
            @csrf
            <h1>{{ __('messages.login_title') }}</h1>
            <p class="muted">{{ __('messages.login_sub') }}</p>

            <label>{{ __('messages.email') }}
                <input type="email" name="email" value="{{ old('email') }}" required autofocus>
            </label>
            @error('email')<span class="err">{{ $message }}</span>@enderror

            <label>{{ __('messages.password') }}
                <input type="password" name="password" required>
            </label>
            @error('password')<span class="err">{{ $message }}</span>@enderror

            <label class="check"><input type="checkbox" name="remember"> {{ __('messages.remember') }}</label>

            <button class="btn btn-primary btn-block">{{ __('messages.login') }}</button>
            <p class="muted center">{{ __('messages.no_account') }} <a href="{{ route('register') }}">{{ __('messages.register') }}</a></p>
        </form>
    </main>
</div>
</body>
</html>
