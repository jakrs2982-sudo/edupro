@extends('layouts.panel')
@section('title', __('teacher.add_quiz'))

@section('content')
<div class="page-top"><h1>{{ __('teacher.add_quiz') }}</h1></div>
<div class="panel-card p-4" style="max-width:640px">
    @if ($courses->isEmpty())
        <div class="alert alert-warning mb-0">{{ __('teacher.need_course') }}
            <a href="{{ route('teacher.courses.create') }}">{{ __('teacher.new_course') }}</a></div>
    @else
        <form method="POST" action="{{ route('teacher.quizzes.store') }}" class="d-grid gap-3">
            @csrf
            <div>
                <label class="form-label">{{ __('teacher.course') }}</label>
                <select name="course_id" class="form-select @error('course_id') is-invalid @enderror">
                    <option value="">{{ __('teacher.select_course') }}</option>
                    @foreach ($courses as $c)
                        <option value="{{ $c->id }}" @selected((string) old('course_id', request('course')) === (string) $c->id)>{{ $c->title }}</option>
                    @endforeach
                </select>
                @error('course_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div>
                <label class="form-label">{{ __('teacher.quiz_title') }}</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}">
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <p class="text-secondary mb-0">{{ __('teacher.create_then_add') }}</p>
            <div class="d-flex gap-2">
                <button class="btn btn-primary">{{ __('admin.save') }}</button>
                <a href="{{ route('teacher.quizzes.index') }}" class="btn btn-ghost">{{ __('admin.cancel') }}</a>
            </div>
        </form>
    @endif
</div>
@endsection
