<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    @include('partials.head')
    <title>{{ __('messages.register') }} | EduPro</title>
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
        <form method="POST" action="{{ route('register') }}" class="auth-form">
            @csrf
            <h1>{{ __('messages.register_title') }}</h1>
            <p class="muted">{{ __('messages.register_sub') }}</p>

            <label>{{ __('messages.name') }}
                <input type="text" name="name" value="{{ old('name') }}" required>
            </label>
            @error('name')<span class="err">{{ $message }}</span>@enderror

            <label>{{ __('messages.email') }}
                <input type="email" name="email" value="{{ old('email') }}" required>
            </label>
            @error('email')<span class="err">{{ $message }}</span>@enderror

            <label>{{ __('messages.phone') }}
                <input type="text" name="phone" value="{{ old('phone') }}">
            </label>

            <div class="role-pick">
                <span>{{ __('messages.role') }}</span>
                <label><input type="radio" name="role" value="student" {{ old('role', 'student') === 'student' ? 'checked' : '' }}> {{ __('messages.student') }}</label>
                <label><input type="radio" name="role" value="teacher" {{ old('role') === 'teacher' ? 'checked' : '' }}> {{ __('messages.teacher') }}</label>
            </div>

            <label>{{ __('messages.password') }}
                <input type="password" name="password" required>
            </label>
            @error('password')<span class="err">{{ $message }}</span>@enderror

            <label>{{ __('messages.password_confirm') }}
                <input type="password" name="password_confirmation" required>
            </label>

            <button class="btn btn-primary btn-block">{{ __('messages.register') }}</button>
            <p class="muted center">{{ __('messages.have_account') }} <a href="{{ route('login') }}">{{ __('messages.login') }}</a></p>
        </form>
    </main>
</div>
</body>
</html>
