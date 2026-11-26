@extends('layouts.panel')
@section('title', $assignment->title)

@section('content')
@php
    $graded = $submission && $submission->marks !== null;
    $closed = $assignment->due_at && $assignment->due_at->isPast();
@endphp
<div class="page-top">
    <div>
        <h1>{{ $assignment->title }}</h1>
        <span class="text-secondary">{{ $assignment->course->title }} · {{ __('student.due') }}: {{ $assignment->due_at ? $assignment->due_at->format('d M Y, h:i A') : __('student.no_due') }} · {{ __('student.marks') }}: {{ $assignment->max_marks }}</span>
    </div>
    <a href="{{ route('student.assignments.index') }}" class="btn btn-ghost">{{ __('student.back') }}</a>
</div>

<div class="panel-card p-4 mb-4">
    <h2 class="h6 text-secondary">{{ __('student.instructions') }}</h2>
    <div class="lesson-notes">{{ $assignment->description ?: '-' }}</div>
</div>

@if ($graded)
    <div class="panel-card p-4 mb-4 border-success">
        <h2 class="h5">{{ __('student.marks') }}: {{ $submission->marks }} / {{ $assignment->max_marks }}</h2>
        @if ($submission->feedback)
            <p class="mb-0"><strong>{{ __('student.feedback') }}:</strong> {{ $submission->feedback }}</p>
        @endif
    </div>
@endif

<div class="panel-card p-4">
    <h2 class="h5 mb-3">{{ __('student.your_answer') }}</h2>
    @if ($graded || ($closed && ! $submission))
        <div class="answer-box">{{ $submission->answer ?? '-' }}</div>
        @if ($closed && ! $submission)<p class="text-danger mt-2 mb-0">{{ __('student.deadline_passed') }}</p>@endif
    @else
        <form method="POST" action="{{ route('student.assignments.submit', $assignment) }}" class="d-grid gap-3">
            @csrf
            <div>
                <textarea name="answer" rows="8" class="form-control @error('answer') is-invalid @enderror" @disabled($closed)>{{ old('answer', $submission->answer ?? '') }}</textarea>
                @error('answer')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            @unless ($closed)
                <div><button class="btn btn-primary">{{ $submission ? __('student.update_answer') : __('student.submit_answer') }}</button></div>
            @else
                <p class="text-danger mb-0">{{ __('student.deadline_passed') }}</p>
            @endunless
        </form>
    @endif
</div>
@endsection
