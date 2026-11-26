@extends('layouts.panel')
@section('title', __('grading.submissions'))

@section('content')
<div class="page-top">
    <div>
        <h1>{{ $assignment->title }}</h1>
        <span class="text-secondary">{{ $assignment->course->title }} · {{ __('grading.out_of') }} {{ $assignment->max_marks }}</span>
    </div>
    <a href="{{ route('teacher.assignments.index') }}" class="btn btn-ghost">{{ __('student.back') }}</a>
</div>

@forelse ($subs as $s)
    <div class="panel-card p-4 mb-3">
        <div class="d-flex justify-content-between flex-wrap gap-2 mb-2">
            <div><strong>{{ $s->user->name }}</strong> <small class="text-secondary">{{ $s->user->email }}</small></div>
            <div>
                <small class="text-secondary">{{ __('grading.submitted_at') }}: {{ $s->updated_at->format('d M Y, h:i A') }}</small>
                <span class="badge {{ $s->marks !== null ? 'st-published' : 'st-draft' }} ms-2">{{ $s->marks !== null ? __('grading.graded') : __('grading.not_graded') }}</span>
            </div>
        </div>
        <div class="answer-box">{{ $s->answer }}</div>

        <form method="POST" action="{{ route('teacher.submissions.grade', $s) }}" class="row g-2 mt-2 align-items-end">
            @csrf @method('PUT')
            <div class="col-md-2">
                <label class="form-label">{{ __('grading.marks') }}</label>
                <input type="number" min="0" max="{{ $assignment->max_marks }}" name="marks" class="form-control" value="{{ old('marks', $s->marks) }}">
            </div>
            <div class="col-md-7">
                <label class="form-label">{{ __('grading.feedback') }}</label>
                <input type="text" name="feedback" class="form-control" value="{{ old('feedback', $s->feedback) }}">
            </div>
            <div class="col-md-3"><button class="btn btn-primary w-100">{{ __('grading.grade') }}</button></div>
        </form>
        @error('marks')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
@empty
    <div class="panel-card p-5 text-center text-secondary">{{ __('grading.no_submissions') }}</div>
@endforelse
@endsection
