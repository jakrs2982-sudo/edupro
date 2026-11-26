@extends('layouts.panel')
@section('title', __('student.live_title'))

@section('content')
<div class="page-top"><h1>{{ __('student.live_title') }}</h1></div>

<div class="panel-card mb-4">
    <div class="panel-head"><h2>{{ __('student.upcoming') }}</h2></div>
    <table class="table align-middle mb-0">
        <tbody>
        @forelse ($upcoming as $l)
            <tr>
                <td><strong>{{ $l->title }}</strong><br><small class="text-secondary">{{ $l->course->title }}</small></td>
                <td>{{ $l->starts_at->format('d M Y, h:i A') }}<br><small class="text-secondary">{{ $l->duration_minutes }} min</small></td>
                <td class="text-end"><a href="{{ $l->join_url }}" target="_blank" rel="noopener" class="btn btn-sm {{ $l->is_live ? 'btn-accent' : 'btn-primary' }}">{{ $l->is_live ? __('student.live_now') : __('student.join') }}</a></td>
            </tr>
        @empty
            <tr><td class="text-center text-secondary py-4">{{ __('student.no_live') }}</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

@if ($past->isNotEmpty())
<div class="panel-card">
    <div class="panel-head"><h2>{{ __('student.past') }}</h2></div>
    <table class="table align-middle mb-0">
        <tbody>
        @foreach ($past as $l)
            <tr>
                <td><strong>{{ $l->title }}</strong><br><small class="text-secondary">{{ $l->course->title }}</small></td>
                <td class="text-end text-secondary">{{ $l->starts_at->format('d M Y, h:i A') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
