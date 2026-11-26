@extends('layouts.panel')
@section('title', __('messages.dashboard'))

@section('content')
<section class="banner">
    <p>{{ __('messages.welcome_back') }}, {{ auth()->user()->name }}</p>
    <h1>{{ __('messages.student_banner') }}</h1>
</section>

<div class="stats">
    <div class="stat"><i class="bi bi-journal-bookmark-fill"></i><span>{{ __('messages.stat_enrolled') }}</span><b>{{ $courses->count() }}</b></div>
    <div class="stat"><i class="bi bi-broadcast"></i><span>{{ __('messages.stat_live') }}</span><b>{{ $upcoming->count() }}</b></div>
    <div class="stat"><i class="bi bi-clipboard-check-fill"></i><span>{{ __('student.stat_pending') }}</span><b>{{ $pending->count() }}</b></div>
    <div class="stat"><i class="bi bi-award-fill"></i><span>{{ __('messages.stat_certificates') }}</span><b>{{ $certCount }}</b></div>
</div>

<div class="row g-4 mt-1">
    <div class="col-xl-7">
        <div class="panel-card">
            <div class="panel-head"><h2>{{ __('student.continue_learning') }}</h2><a href="{{ route('student.courses.index') }}">{{ __('admin.view_all') }}</a></div>
            <div class="p-3">
            @forelse ($courses as $c)
                <a href="{{ route('student.courses.show', $c) }}" class="course-row">
                    <div class="flex-grow-1">
                        <strong>{{ $c->title }}</strong>
                        <div class="progress mt-2"><div class="progress-bar" style="width: {{ $progress[$c->id] }}%"></div></div>
                    </div>
                    <span class="pct">{{ $progress[$c->id] }}%</span>
                </a>
            @empty
                <div class="text-center py-4">
                    <p class="text-secondary">{{ __('student.no_enrolled') }}</p>
                    <a href="{{ route('courses') }}" class="btn btn-accent">{{ __('student.browse') }}</a>
                </div>
            @endforelse
            </div>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="panel-card mb-4">
            <div class="panel-head"><h2>{{ __('student.upcoming_live') }}</h2><a href="{{ route('student.live') }}">{{ __('admin.view_all') }}</a></div>
            <table class="table align-middle mb-0">
                <tbody>
                @forelse ($upcoming as $l)
                    <tr>
                        <td><strong>{{ $l->title }}</strong><br><small class="text-secondary">{{ $l->starts_at->format('d M, h:i A') }}</small></td>
                        <td class="text-end"><a href="{{ $l->join_url }}" target="_blank" rel="noopener" class="btn btn-sm {{ $l->is_live ? 'btn-accent' : 'btn-primary' }}">{{ $l->is_live ? __('student.live_now') : __('student.join') }}</a></td>
                    </tr>
                @empty
                    <tr><td class="text-center text-secondary py-3">{{ __('student.no_live') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="panel-card">
            <div class="panel-head"><h2>{{ __('student.pending_assignments') }}</h2><a href="{{ route('student.assignments.index') }}">{{ __('admin.view_all') }}</a></div>
            <table class="table align-middle mb-0">
                <tbody>
                @forelse ($pending as $a)
                    <tr>
                        <td><a href="{{ route('student.assignments.show', $a) }}"><strong>{{ $a->title }}</strong></a><br><small class="text-secondary">{{ $a->due_at ? __('student.due') . ': ' . $a->due_at->format('d M') : __('student.no_due') }}</small></td>
                    </tr>
                @empty
                    <tr><td class="text-center text-secondary py-3">{{ __('student.nothing_pending') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
