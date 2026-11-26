<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    @include('partials.head')
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <title>@yield('title', 'EduPro')</title>
</head>
<body>
    @include('partials.header')
    @yield('content')
    @include('partials.footer')
</body>
</html>
