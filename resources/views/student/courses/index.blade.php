@extends('layouts.panel')
@section('title', __('messages.menu_my_courses'))

@section('content')
<div class="page-top">
    <h1>{{ __('messages.menu_my_courses') }}</h1>
    <a href="{{ route('courses') }}" class="btn btn-accent">{{ __('student.browse') }}</a>
</div>

<div class="row g-4">
@forelse ($courses as $c)
    <div class="col-md-6 col-xl-4">
        <div class="panel-card h-100 p-4 d-flex flex-column">
            <h2 class="h5">{{ $c->title }}</h2>
            <p class="text-secondary">{{ $c->category?->name ?? __('admin.level_' . $c->level) }} · {{ $c->lessons_count }} {{ __('student.lessons') }}</p>
            <div class="d-flex justify-content-between small mb-1"><span>{{ __('student.progress') }}</span><strong>{{ $progress[$c->id] }}%</strong></div>
            <div class="progress mb-4"><div class="progress-bar" style="width: {{ $progress[$c->id] }}%"></div></div>
            <a href="{{ route('student.courses.show', $c) }}" class="btn btn-primary mt-auto">
                {{ $progress[$c->id] === 100 ? __('student.completed') : ($progress[$c->id] > 0 ? __('student.continue') : __('student.start')) }}
            </a>
        </div>
    </div>
@empty
    <div class="col-12">
        <div class="panel-card p-5 text-center">
            <p class="text-secondary">{{ __('student.no_enrolled') }}</p>
            <a href="{{ route('courses') }}" class="btn btn-accent">{{ __('student.browse') }}</a>
        </div>
    </div>
@endforelse
</div>
@endsection
