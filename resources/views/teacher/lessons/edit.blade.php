@extends('layouts.panel')
@section('title', __('teacher.edit_lesson'))

@section('content')
<div class="page-top"><h1>{{ __('teacher.edit_lesson') }}</h1></div>
<div class="panel-card p-4" style="max-width:640px">
    <form method="POST" action="{{ route('teacher.lessons.update', $lesson) }}" class="d-grid gap-3">
        @csrf @method('PUT')
        @include('teacher.lessons._fields')
        <div class="d-flex gap-2">
            <button class="btn btn-primary">{{ __('admin.save') }}</button>
            <a href="{{ route('teacher.courses.show', $lesson->course_id) }}" class="btn btn-ghost">{{ __('admin.cancel') }}</a>
        </div>
    </form>
</div>
@endsection
