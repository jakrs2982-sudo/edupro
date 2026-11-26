@extends('layouts.app')
@section('title', 'EduPro')

@section('content')
<section class="hero">
    <div class="wrap hero-in">
        <p class="tag">{{ __('messages.tagline') }}</p>
        <h1>{{ __('messages.hero_title') }}</h1>
        <p class="sub">{{ __('messages.hero_sub') }}</p>
        <a href="{{ route('register') }}" class="btn btn-accent btn-lg">{{ __('messages.start_free') }}</a>
    </div>
</section>
@endsection
