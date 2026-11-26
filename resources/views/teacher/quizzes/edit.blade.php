@extends('layouts.panel')
@section('title', __('teacher.edit_quiz'))

@section('content')
<div class="page-top"><h1>{{ $quiz->title }}</h1></div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="panel-card mb-4">
            <div class="panel-head"><h2>{{ __('teacher.questions') }} ({{ $quiz->questions->count() }})</h2></div>
            <div class="p-3">
            @forelse ($quiz->questions as $i => $q)
                <div class="q-item">
                    <div class="d-flex justify-content-between gap-3">
                        <strong>{{ $i + 1 }}. {{ $q->question }}</strong>
                        <form method="POST" action="{{ route('teacher.questions.destroy', $q) }}" onsubmit="return confirm(@js(__('admin.confirm_delete')))">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">{{ __('admin.delete') }}</button>
                        </form>
                    </div>
                    <ul class="q-options">
                        @foreach (['a', 'b', 'c', 'd'] as $o)
                            @if ($q->{'option_' . $o})
                                <li class="{{ $q->correct === $o ? 'right' : '' }}">{{ strtoupper($o) }}. {{ $q->{'option_' . $o} }} @if ($q->correct === $o)<i class="bi bi-check-circle-fill"></i>@endif</li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            @empty
                <p class="text-center text-secondary py-3 mb-0">{{ __('teacher.no_questions') }}</p>
            @endforelse
            </div>
        </div>

        <div class="panel-card p-4">
            <form method="POST" action="{{ route('teacher.quizzes.update', $quiz) }}" class="row g-3">
                @csrf @method('PUT')
                <div class="col-md-6">
                    <label class="form-label">{{ __('teacher.course') }}</label>
                    <select name="course_id" class="form-select">
                        @foreach ($courses as $c)
                            <option value="{{ $c->id }}" @selected($quiz->course_id === $c->id)>{{ $c->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('teacher.quiz_title') }}</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $quiz->title) }}">
                </div>
                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-primary">{{ __('admin.save') }}</button>
                    <a href="{{ route('teacher.quizzes.index') }}" class="btn btn-ghost">{{ __('admin.cancel') }}</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="panel-card p-4">
            <h2 class="h5 mb-3">{{ __('teacher.add_question') }}</h2>
            <form method="POST" action="{{ route('teacher.quizzes.questions.store', $quiz) }}" class="d-grid gap-3">
                @csrf
                <div>
                    <label class="form-label">{{ __('teacher.question_text') }}</label>
                    <textarea name="question" rows="2" class="form-control @error('question') is-invalid @enderror">{{ old('question') }}</textarea>
                    @error('question')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                @foreach (['a', 'b', 'c', 'd'] as $o)
                    <div>
                        <label class="form-label">{{ __('teacher.option') }} {{ strtoupper($o) }}</label>
                        <input type="text" name="option_{{ $o }}" class="form-control @error('option_' . $o) is-invalid @enderror" value="{{ old('option_' . $o) }}">
                        @error('option_' . $o)<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                @endforeach
                <div>
                    <label class="form-label">{{ __('teacher.correct_answer') }}</label>
                    <select name="correct" class="form-select">
                        @foreach (['a', 'b', 'c', 'd'] as $o)
                            <option value="{{ $o }}" @selected(old('correct') === $o)>{{ strtoupper($o) }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-accent">{{ __('teacher.add_question') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
