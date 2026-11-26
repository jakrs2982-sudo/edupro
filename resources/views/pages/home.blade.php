@extends('layouts.app')
@section('title', 'EduPro')

@section('content')
{{-- হিরো --}}
<section class="pub-hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <p class="hero-tag">{{ __('site.hero_tag') }}</p>
                <h1>{{ __('messages.hero_title') }}</h1>
                <p class="hero-sub">{{ __('messages.hero_sub') }}</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('register') }}" class="btn btn-accent btn-lg">{{ __('messages.start_free') }}</a>
                    <a href="{{ route('courses') }}" class="btn btn-outline-light btn-lg">{{ __('site.browse_courses') }}</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="live-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <strong>{{ __('messages.menu_live') }}</strong>
                        <span class="live-badge"><i class="bi bi-broadcast"></i> {{ __('site.live') }}</span>
                    </div>
                    <div class="live-thumb"><i class="bi bi-code-slash"></i></div>
                    <h5 class="mt-3 mb-1">{{ __('site.live_title') }}</h5>
                    <p class="text-secondary mb-3"><i class="bi bi-calendar-event"></i> 8:00 PM</p>
                    <a href="{{ route('login') }}" class="btn btn-primary w-100">{{ __('site.join_now') }}</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ফিচার স্ট্রিপ --}}
<section class="feature-strip">
    <div class="container">
        <div class="box row g-3 m-0">
            @foreach ([['bi-play-circle-fill', 'f1'], ['bi-person-workspace', 'f2'], ['bi-infinity', 'f3'], ['bi-award-fill', 'f4'], ['bi-headset', 'f5']] as [$icon, $f])
                <div class="col-6 col-md-4 col-lg feat">
                    <i class="bi {{ $icon }}"></i>
                    <div><strong>{{ __('site.' . $f . '_t') }}</strong><small>{{ __('site.' . $f . '_d') }}</small></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- জনপ্রিয় কোর্স --}}
<section class="section">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <h2 class="sec-title">{{ __('site.popular_title') }}</h2>
                <p class="text-secondary mb-0">{{ __('site.popular_sub') }}</p>
            </div>
            <a href="{{ route('courses') }}" class="btn btn-outline-primary">{{ __('site.view_all') }}</a>
        </div>
        <div class="row g-4">
            @foreach ($courses as $c)
                <div class="col-sm-6 col-lg-3">@include('partials.course-card', ['c' => $c])</div>
            @endforeach
        </div>
    </div>
</section>

{{-- পরিসংখ্যান (নমুনা সংখ্যা, নিজের আসল সংখ্যা বসাবেন) --}}
<section class="stats-band">
    <div class="container">
        <div class="row text-center g-4">
            @foreach ([['50K+', 'st_students'], ['1K+', 'st_courses'], ['95%', 'st_success'], ['4.8/5', 'st_rating']] as [$n, $l])
                <div class="col-6 col-lg-3"><div class="num">{{ $n }}</div><div>{{ __('site.' . $l) }}</div></div>
            @endforeach
        </div>
    </div>
</section>

{{-- আমাদের সম্পর্কে --}}
<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h2 class="sec-title">{{ __('site.about_title') }}</h2>
                <p class="text-secondary fs-5">{{ __('site.about_text') }}</p>
                <a href="{{ route('about') }}" class="btn btn-primary">{{ __('site.learn_more') }}</a>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    @foreach (['p1', 'p2', 'p3', 'p4'] as $p)
                        <div class="col-6"><div class="point"><i class="bi bi-check-circle-fill"></i> {{ __('site.' . $p) }}</div></div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- শিক্ষার্থীদের মতামত (নমুনা) --}}
<section class="section bg-mint">
    <div class="container">
        <h2 class="sec-title">{{ __('site.test_title') }}</h2>
        <p class="text-secondary mb-4">{{ __('site.test_sub') }}</p>
        <div class="row g-4">
            @foreach ([['tq1', 'Rahat Islam'], ['tq2', 'Tasnim Akter'], ['tq3', 'Mehedi Hasan']] as [$q, $name])
                <div class="col-md-4">
                    <div class="quote h-100">
                        <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                        <p>{{ __('site.' . $q) }}</p>
                        <div class="who"><span class="avatar">{{ mb_substr($name, 0, 1) }}</span> {{ $name }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- সাধারণ প্রশ্ন --}}
<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <h2 class="sec-title">{{ __('site.faq_title') }}</h2>
                <p class="text-secondary">{{ __('site.faq_sub') }}</p>
            </div>
            <div class="col-lg-8">
                <div class="accordion" id="faq">
                    @foreach ([1, 2, 3, 4] as $i)
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button {{ $i > 1 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}">{{ __('site.q' . $i) }}</button>
                            </h2>
                            <div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i === 1 ? 'show' : '' }}" data-bs-parent="#faq">
                                <div class="accordion-body">{{ __('site.a' . $i) }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- শেষ আহ্বান --}}
<section class="cta-band">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h2 class="mb-1">{{ __('site.cta_title') }}</h2>
            <p class="mb-0">{{ __('site.cta_sub') }}</p>
        </div>
        <a href="{{ route('register') }}" class="btn btn-accent btn-lg">{{ __('messages.register') }}</a>
    </div>
</section>
@endsection
