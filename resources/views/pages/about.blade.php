@extends('layouts.app')
@section('title', __('messages.about') . ' | EduPro')

@section('content')
<section class="page-head">
    <div class="container">
        <h1>{{ __('site.about_page_title') }}</h1>
        <p>{{ __('site.about_page_sub') }}</p>
    </div>
</section>
<section class="section">
    <div class="container">
        <div class="row g-4">
            @foreach ([['bi-bullseye', 'mission'], ['bi-collection-play-fill', 'vision'], ['bi-lightbulb-fill', 'values']] as [$icon, $k])
                <div class="col-md-4">
                    <div class="info-card h-100">
                        <i class="bi {{ $icon }}"></i>
                        <h3>{{ __('site.' . $k . '_t') }}</h3>
                        <p>{{ __('site.' . $k . '_d') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
<section class="stats-band">
    <div class="container">
        <div class="row text-center g-4">
            @foreach ([['50K+', 'st_students'], ['1K+', 'st_courses'], ['95%', 'st_success'], ['4.8/5', 'st_rating']] as [$n, $l])
                <div class="col-6 col-lg-3"><div class="num">{{ $n }}</div><div>{{ __('site.' . $l) }}</div></div>
            @endforeach
        </div>
    </div>
</section>
@endsection
