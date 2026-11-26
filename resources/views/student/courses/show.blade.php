@extends('layouts.panel')
@section('title', $course->title)

@section('content')
<div class="page-top">
    <div>
        <h1>{{ $course->title }}</h1>
        <span class="text-secondary">{{ __('student.progress') }}: {{ $progress }}%</span>
    </div>
    <a href="{{ route('student.courses.index') }}" class="btn btn-ghost">{{ __('student.back') }}</a>
</div>
<div class="progress mb-4"><div class="progress-bar" style="width: {{ $progress }}%"></div></div>

<div class="row g-4">
    <div class="col-lg-8">
        @if ($current)
            <div class="panel-card p-4">
                <h2 class="h4 mb-3">{{ $current->position }}. {{ $current->title }}</h2>

                @if ($current->embed_url)
                    <div class="video-frame mb-2">
                        <iframe src="{{ $current->embed_url }}" title="{{ $current->title }}" loading="lazy" allowfullscreen
                                allow="accelerometer; autoplay; encrypted-media; picture-in-picture"></iframe>
                    </div>
                    <p class="small mb-3"><a href="{{ $current->video_url }}" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i> {{ __('student.open_new_tab') }}</a></p>
                @endif

                @if ($current->content)
                    <div class="lesson-notes">{{ $current->content }}</div>
                @endif

                <div class="mt-4">
                    @if ($done->contains($current->id))
                        <span class="badge st-published fs-6"><i class="bi bi-check-circle-fill"></i> {{ __('student.done') }}</span>
                    @else
                        <form method="POST" action="{{ route('student.lessons.complete', $current) }}">
                            @csrf
                            <button class="btn btn-accent"><i class="bi bi-check2-circle"></i> {{ __('student.mark_done') }}</button>
                        </form>
                    @endif
                </div>
            </div>
        @else
            <div class="panel-card p-5 text-center text-secondary">{{ __('student.no_lessons') }}</div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="panel-card">
            <div class="panel-head"><h2>{{ __('student.lessons') }}</h2></div>
            <div class="lesson-list">
                @foreach ($course->lessons as $l)
                    <a href="{{ route('student.courses.show', ['course' => $course->id, 'lesson' => $l->id]) }}"
                       class="lesson-item {{ $current && $current->id === $l->id ? 'active' : '' }}">
                        <i class="bi {{ $done->contains($l->id) ? 'bi-check-circle-fill text-done' : 'bi-circle' }}"></i>
                        <span>{{ $l->position }}. {{ $l->title }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
