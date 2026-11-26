@extends('layouts.panel')
@section('title', $course->title)

@section('content')
<div class="page-top">
    <div>
        <h1>{{ $course->title }}</h1>
        <span class="badge st-{{ $course->status }}">{{ __('admin.status_' . $course->status) }}</span>
        <span class="text-secondary ms-2"><i class="bi bi-people"></i> {{ $course->students_count }} {{ __('teacher.students_enrolled') }}</span>
    </div>
    <a href="{{ route('teacher.courses.edit', $course) }}" class="btn btn-outline-primary">{{ __('teacher.edit_course') }}</a>
</div>

<div class="d-flex flex-wrap gap-2 mb-4">
    <span class="text-secondary align-self-center">{{ __('teacher.add_to_course') }}:</span>
    <a href="{{ route('teacher.live.create', ['course' => $course->id]) }}" class="btn btn-sm btn-accent"><i class="bi bi-broadcast"></i> {{ __('teacher.schedule_class') }}</a>
    <a href="{{ route('teacher.assignments.create', ['course' => $course->id]) }}" class="btn btn-sm btn-outline-primary">{{ __('teacher.add_assignment') }}</a>
    <a href="{{ route('teacher.quizzes.create', ['course' => $course->id]) }}" class="btn btn-sm btn-outline-primary">{{ __('teacher.add_quiz') }}</a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="panel-card">
            <div class="panel-head"><h2>{{ __('teacher.lessons') }} ({{ $course->lessons->count() }})</h2></div>
            <table class="table align-middle mb-0">
                <tbody>
                @forelse ($course->lessons as $lesson)
                    <tr>
                        <td style="width:48px"><span class="badge role-teacher">{{ $lesson->position }}</span></td>
                        <td>
                            <strong>{{ $lesson->title }}</strong>
                            @if ($lesson->video_url)<br><a href="{{ $lesson->video_url }}" target="_blank" rel="noopener" class="small"><i class="bi bi-play-circle"></i> {{ __('teacher.open_video') }}</a>@endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('teacher.lessons.edit', $lesson) }}" class="btn btn-sm btn-outline-primary">{{ __('admin.edit') }}</a>
                            <form method="POST" action="{{ route('teacher.lessons.destroy', $lesson) }}" class="d-inline" onsubmit="return confirm(@js(__('admin.confirm_delete')))">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">{{ __('admin.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td class="text-center text-secondary py-4">{{ __('teacher.no_lessons') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="panel-card p-4">
            <h2 class="h5 mb-3">{{ __('teacher.add_lesson') }}</h2>
            <form method="POST" action="{{ route('teacher.courses.lessons.store', $course) }}" class="d-grid gap-3">
                @csrf
                @include('teacher.lessons._fields')
                <button class="btn btn-primary">{{ __('admin.save') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
