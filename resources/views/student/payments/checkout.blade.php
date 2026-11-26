@extends('layouts.panel')
@section('title', __('pay.checkout_title'))

@section('content')
@php $names = ['bkash' => 'bKash', 'nagad' => 'Nagad', 'rocket' => 'Rocket']; @endphp
<div class="page-top">
    <div>
        <h1>{{ __('pay.checkout_title') }}</h1>
        <span class="text-secondary">{{ $course->title }}</span>
    </div>
    <a href="{{ route('courses.show', $course) }}" class="btn btn-ghost">{{ __('student.back') }}</a>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="panel-card p-4 h-100">
            <div class="text-secondary">{{ __('pay.amount') }}</div>
            <div class="display-6 fw-bold text-primary mb-3">৳{{ number_format($course->price) }}</div>

            <h2 class="h6">{{ __('pay.how_to') }}</h2>
            <ol class="pay-steps">
                <li>{{ __('pay.step1') }}</li>
                <li>{{ __('pay.step2') }}</li>
                <li>{{ __('pay.step3') }}</li>
            </ol>

            @if ($methods)
                <div class="mt-3">
                    @foreach ($methods as $key => $number)
                        <div class="mb-2"><strong>{{ $names[$key] }}</strong> ({{ __('pay.send_to') }}): <span class="pay-num">{{ $number }}</span></div>
                    @endforeach
                </div>
            @endif
            @if ($note)<div class="alert alert-warning mt-3 mb-0">{{ $note }}</div>@endif
        </div>
    </div>

    <div class="col-lg-7">
        <div class="panel-card p-4">
            @if (! $methods)
                <div class="alert alert-warning mb-0">{{ __('pay.no_methods') }}</div>
            @else
                <form method="POST" action="{{ route('courses.pay.submit', $course) }}" class="d-grid gap-3">
                    @csrf
                    <div>
                        <label class="form-label">{{ __('pay.method') }}</label>
                        @foreach ($methods as $key => $number)
                            <label class="pay-method">
                                <input type="radio" name="method" value="{{ $key }}" @checked(old('method', array_key_first($methods)) === $key)>
                                <strong>{{ $names[$key] }}</strong>
                                <span class="text-secondary">{{ $number }}</span>
                            </label>
                        @endforeach
                        @error('method')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="form-label">{{ __('pay.sender_number') }}</label>
                        <input type="text" name="sender_number" class="form-control @error('sender_number') is-invalid @enderror" placeholder="01XXXXXXXXX" value="{{ old('sender_number', auth()->user()->phone) }}">
                        @error('sender_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="form-label">{{ __('pay.trx_id') }}</label>
                        <input type="text" name="trx_id" class="form-control @error('trx_id') is-invalid @enderror" value="{{ old('trx_id') }}" autocomplete="off">
                        @error('trx_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div><button class="btn btn-accent btn-lg">{{ __('pay.submit') }}</button></div>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
