@extends('layouts.panel')
@section('title', $quiz->title)

@section('content')
@php $answers = session('answers'); @endphp
<div class="page-top">
    <div>
        <h1>{{ $quiz->title }}</h1>
        <span class="text-secondary">{{ $quiz->course->title }}</span>
    </div>
    <a href="{{ route('student.quizzes.index') }}" class="btn btn-ghost">{{ __('student.back') }}</a>
</div>

@if (session()->has('score'))
    <div class="alert alert-success fs-5">{{ __('student.your_score') }}: <strong>{{ session('score') }} / {{ $quiz->questions->count() }}</strong></div>
@endif

<form method="POST" action="{{ route('student.quizzes.submit', $quiz) }}">
    @csrf
    @foreach ($quiz->questions as $i => $q)
        @php $chosen = $answers[$q->id] ?? null; @endphp
        <div class="panel-card p-4 mb-3">
            <strong class="d-block mb-3">{{ $i + 1 }}. {{ $q->question }}</strong>
            @foreach (['a', 'b', 'c', 'd'] as $o)
                @if ($q->{'option_' . $o})
                    @php
                        $cls = '';
                        if ($answers !== null) {
                            if ($o === $q->correct) { $cls = 'opt-right'; }
                            elseif ($o === $chosen) { $cls = 'opt-wrong'; }
                        }
                    @endphp
                    <label class="quiz-opt {{ $cls }}">
                        <input type="radio" name="answers[{{ $q->id }}]" value="{{ $o }}" class="form-check-input" @checked($chosen === $o)>
                        <span>{{ strtoupper($o) }}. {{ $q->{'option_' . $o} }}</span>
                    </label>
                @endif
            @endforeach
        </div>
    @endforeach

    @if ($quiz->questions->isNotEmpty())
        <button class="btn btn-accent btn-lg">{{ $answers !== null ? __('student.retake') : __('student.submit_quiz') }}</button>
    @else
        <div class="panel-card p-5 text-center text-secondary">{{ __('admin.no_data') }}</div>
    @endif
</form>
@endsection
