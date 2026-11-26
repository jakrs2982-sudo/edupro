@extends('layouts.panel')
@section('title', __('messages.dashboard'))

@section('content')
<section class="banner">
    <p>{{ __('messages.welcome_back') }}, {{ auth()->user()->name }}</p>
    <h1>{{ __('messages.teacher_banner') }}</h1>
</section>

<div class="stats">
    <div class="stat"><i class="bi bi-journal-bookmark-fill"></i><span>{{ __('messages.stat_courses') }}</span><b>{{ $courseCount }}</b></div>
    <div class="stat"><i class="bi bi-people-fill"></i><span>{{ __('messages.stat_students') }}</span><b>{{ $studentCount }}</b></div>
    <div class="stat"><i class="bi bi-broadcast"></i><span>{{ __('teacher.stat_upcoming') }}</span><b>{{ $liveCount }}</b></div>
    <div class="stat"><i class="bi bi-clipboard-check-fill"></i><span>{{ __('messages.stat_assignments') }}</span><b>{{ $assignmentCount }}</b></div>
</div>

<div class="d-flex flex-wrap gap-2 mt-4">
    <a href="{{ route('teacher.courses.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> {{ __('teacher.new_course') }}</a>
    <a href="{{ route('teacher.live.create') }}" class="btn btn-accent"><i class="bi bi-broadcast"></i> {{ __('teacher.schedule_class') }}</a>
    <a href="{{ route('teacher.assignments.create') }}" class="btn btn-outline-primary">{{ __('teacher.add_assignment') }}</a>
    <a href="{{ route('teacher.quizzes.create') }}" class="btn btn-outline-primary">{{ __('teacher.add_quiz') }}</a>
</div>

<div class="panel-card mt-4">
    <div class="panel-head"><h2>{{ __('teacher.upcoming_classes') }}</h2><a href="{{ route('teacher.live.index') }}">{{ __('admin.view_all') }}</a></div>
    <table class="table align-middle mb-0">
        <tbody>
        @forelse ($upcoming as $l)
            <tr>
                <td><strong>{{ $l->title }}</strong><br><small class="text-secondary">{{ $l->course->title }}</small></td>
                <td>{{ $l->starts_at->format('d M Y, h:i A') }}</td>
                <td class="text-end">
                    <a href="{{ $l->join_url }}" target="_blank" rel="noopener" class="btn btn-sm {{ $l->is_live ? 'btn-accent' : 'btn-primary' }}">
                        {{ $l->is_live ? __('teacher.live_now') : __('teacher.start_class') }}
                    </a>
                </td>
            </tr>
        @empty
            <tr><td class="text-secondary py-4 text-center">{{ __('teacher.no_live') }}</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
