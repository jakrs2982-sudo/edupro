@extends('layouts.app')
@section('title', $course->title . ' | EduPro')

@section('content')
<section class="page-head">
    <div class="container">
        <p class="hero-tag mb-1">{{ $course->category?->name }}</p>
        <h1>{{ $course->title }}</h1>
        <p>
            {{ __('student.level') }}: {{ __('admin.level_' . $course->level) }}
            @if ($course->teacher) · {{ __('student.taught_by') }}: {{ $course->teacher->name }} @endif
            · {{ $course->students_count }} {{ __('site.students') }}
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        @if (session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
        @if (session('err'))<div class="alert alert-danger">{{ session('err') }}</div>@endif

        <div class="row g-5">
            <div class="col-lg-8">
                @if ($course->description)
                    <p class="fs-5">{{ $course->description }}</p>
                @endif

                <h2 class="sec-title mt-4 mb-3">{{ __('student.lessons_inside') }}</h2>
                <div class="panel-card">
                    <ul class="list-group list-group-flush">
                        @forelse ($course->lessons as $lesson)
                            <li class="list-group-item d-flex align-items-center gap-3 py-3">
                                <span class="badge role-teacher">{{ $loop->iteration }}</span>
                                {{ $lesson->title }}
                            </li>
                        @empty
                            <li class="list-group-item text-secondary py-3">{{ __('student.no_lessons_public') }}</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="info-card text-center">
                    <div class="display-6 fw-bold text-primary mb-3">
                        {{ $course->price > 0 ? '৳' . number_format($course->price) : __('student.free') }}
                    </div>

                    @guest
                        <a href="{{ route('login') }}" class="btn btn-accent btn-lg w-100">{{ __('student.login_to_enroll') }}</a>
                    @else
                        @if (auth()->user()->role === 'student')
                            @if ($enrolled)
                                <a href="{{ route('student.courses.show', $course) }}" class="btn btn-primary btn-lg w-100">{{ __('student.go_to_course') }}</a>
                            @elseif ($pending)
                                <a href="{{ route('student.payments') }}" class="btn btn-outline-primary btn-lg w-100">{{ __('pay.under_review') }}</a>
                            @elseif ($course->price > 0)
                                <a href="{{ route('courses.pay', $course) }}" class="btn btn-accent btn-lg w-100">{{ __('pay.pay_and_enroll') }}</a>
                            @else
                                <form method="POST" action="{{ route('courses.enroll', $course) }}">
                                    @csrf
                                    <button class="btn btn-accent btn-lg w-100">{{ __('student.enroll_now') }}</button>
                                </form>
                            @endif
                        @else
                            <p class="text-secondary mb-0">{{ __('student.only_students') }}</p>
                        @endif
                    @endguest
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
