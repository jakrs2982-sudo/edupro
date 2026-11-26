@extends('layouts.app')
@section('title', __('messages.courses') . ' | EduPro')

@section('content')
<section class="page-head">
    <div class="container">
        <h1>{{ __('site.courses_page_title') }}</h1>
        <p>{{ __('site.courses_page_sub') }}</p>
    </div>
</section>
<section class="section">
    <div class="container">
        <div class="row g-4">
            @forelse ($courses as $c)
                <div class="col-sm-6 col-lg-4">@include('partials.course-card', ['c' => $c])</div>
            @empty
                <div class="col-12 text-center text-secondary py-5">{{ __('student.no_courses') }}</div>
            @endforelse
        </div>
    </div>
</section>
@endsection
