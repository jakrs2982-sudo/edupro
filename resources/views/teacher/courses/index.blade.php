@extends('layouts.panel')
@section('title', __('messages.menu_my_courses'))

@section('content')
<div class="page-top">
    <h1>{{ __('messages.menu_my_courses') }}</h1>
    <a href="{{ route('teacher.courses.create') }}" class="btn btn-accent"><i class="bi bi-plus-circle"></i> {{ __('teacher.new_course') }}</a>
</div>

<div class="row g-4">
@forelse ($courses as $c)
    <div class="col-md-6 col-xl-4">
        <div class="panel-card h-100 p-4 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <h2 class="h5 mb-0">{{ $c->title }}</h2>
                <span class="badge st-{{ $c->status }}">{{ __('admin.status_' . $c->status) }}</span>
            </div>
            <p class="text-secondary mb-3">{{ $c->category?->name ?? __('admin.no_category') }} · {{ __('admin.level_' . $c->level) }}</p>
            <div class="d-flex gap-3 text-secondary mb-4">
                <span><i class="bi bi-play-circle"></i> {{ $c->lessons_count }} {{ __('teacher.lessons') }}</span>
                <span><i class="bi bi-people"></i> {{ $c->students_count }}</span>
            </div>
            <div class="mt-auto d-flex gap-2">
                <a href="{{ route('teacher.courses.show', $c) }}" class="btn btn-primary btn-sm">{{ __('teacher.manage') }}</a>
                <a href="{{ route('teacher.courses.edit', $c) }}" class="btn btn-outline-primary btn-sm">{{ __('admin.edit') }}</a>
                <form method="POST" action="{{ route('teacher.courses.destroy', $c) }}" onsubmit="return confirm(@js(__('admin.confirm_delete')))">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm">{{ __('admin.delete') }}</button>
                </form>
            </div>
        </div>
    </div>
@empty
    <div class="col-12"><div class="panel-card p-5 text-center text-secondary">{{ __('teacher.need_course') }}</div></div>
@endforelse
</div>
@endsection
