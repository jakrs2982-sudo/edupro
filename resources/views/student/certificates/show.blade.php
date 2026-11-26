<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    @include('partials.head')
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
    <title>{{ __('student.cert_title') }} | EduPro</title>
</head>
<body class="cert-body">
    <div class="cert-tools no-print">
        <a href="{{ route('student.certificates.index') }}" class="btn btn-ghost">{{ __('student.back') }}</a>
        <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> {{ __('student.print') }}</button>
    </div>

    <div class="certificate">
        <div class="cert-inner">
            <div class="cert-logo"><i class="bi bi-mortarboard-fill"></i> EduPro</div>
            <h1>{{ __('student.cert_title') }}</h1>
            <p class="cert-small">{{ __('student.cert_certify') }}</p>
            <div class="cert-name">{{ auth()->user()->name }}</div>
            <p class="cert-small">{{ __('student.cert_completed') }}</p>
            <div class="cert-course">{{ $course->title }}</div>

            <div class="cert-foot">
                <div><small>{{ __('student.cert_date') }}</small><strong>{{ $date->format('d M Y') }}</strong></div>
                <div class="cert-seal"><i class="bi bi-patch-check-fill"></i></div>
                <div><small>{{ __('student.cert_no') }}</small><strong>{{ $number }}</strong></div>
            </div>
            @if ($course->teacher)
                <p class="cert-teacher">{{ __('student.taught_by') }}: {{ $course->teacher->name }}</p>
            @endif
        </div>
    </div>
</body>
</html>
