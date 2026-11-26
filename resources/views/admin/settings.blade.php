@extends('layouts.panel')
@section('title', __('pay.settings_title'))

@section('content')
<div class="page-top"><h1>{{ __('pay.settings_title') }}</h1></div>

<div class="panel-card p-4" style="max-width:640px">
    <p class="text-secondary">{{ __('pay.settings_hint') }}</p>
    <form method="POST" action="{{ route('admin.settings.update') }}" class="d-grid gap-3">
        @csrf @method('PUT')
        <div>
            <label class="form-label">{{ __('pay.bkash_number') }}</label>
            <input type="text" name="bkash_number" class="form-control" placeholder="01XXXXXXXXX" value="{{ old('bkash_number', $values['bkash_number']) }}">
        </div>
        <div>
            <label class="form-label">{{ __('pay.nagad_number') }}</label>
            <input type="text" name="nagad_number" class="form-control" placeholder="01XXXXXXXXX" value="{{ old('nagad_number', $values['nagad_number']) }}">
        </div>
        <div>
            <label class="form-label">{{ __('pay.rocket_number') }}</label>
            <input type="text" name="rocket_number" class="form-control" placeholder="01XXXXXXXXX" value="{{ old('rocket_number', $values['rocket_number']) }}">
        </div>
        <div>
            <label class="form-label">{{ __('pay.payment_note') }}</label>
            <textarea name="payment_note" rows="3" class="form-control">{{ old('payment_note', $values['payment_note']) }}</textarea>
        </div>
        <div><button class="btn btn-primary">{{ __('admin.save') }}</button></div>
    </form>
</div>
@endsection
