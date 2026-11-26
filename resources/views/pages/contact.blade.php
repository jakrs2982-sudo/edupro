@extends('layouts.app')
@section('title', __('messages.contact') . ' | EduPro')

@section('content')
<section class="page-head">
    <div class="container">
        <h1>{{ __('site.contact_title') }}</h1>
        <p>{{ __('site.contact_sub') }}</p>
    </div>
</section>
<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7">
                @if (session('sent'))
                    <div class="alert alert-success">{{ __('site.c_sent') }}</div>
                @endif
                <form method="POST" action="{{ route('contact.send') }}" class="row g-3">
                    @csrf
                    <div class="col-md-6">
                        <label class="form-label">{{ __('site.c_name') }}</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('messages.email') }}</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">{{ __('site.c_message') }}</label>
                        <textarea name="message" rows="5" class="form-control @error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12"><button class="btn btn-primary btn-lg">{{ __('site.c_send') }}</button></div>
                </form>
            </div>
            <div class="col-lg-5">
                <div class="info-card">
                    <h3>{{ __('site.c_info') }}</h3>
                    <p><i class="bi bi-envelope"></i> support@edupro.com</p>
                    <p><i class="bi bi-telephone"></i> +880 1234 567890</p>
                    <p class="mb-0"><i class="bi bi-geo-alt"></i> {{ __('site.address') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
