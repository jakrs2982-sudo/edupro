@extends('layouts.panel')
@section('title', __('admin.edit_category'))

@section('content')
<div class="page-top"><h1>{{ __('admin.edit_category') }}</h1></div>
<div class="panel-card p-4" style="max-width:560px">
    <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="d-grid gap-3">
        @csrf @method('PUT')
        <div>
            <label class="form-label">{{ __('admin.cat_name_en') }}</label>
            <input type="text" name="name_en" class="form-control @error('name_en') is-invalid @enderror" value="{{ old('name_en', $category->name_en) }}">
            @error('name_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label">{{ __('admin.cat_name_bn') }}</label>
            <input type="text" name="name_bn" class="form-control" value="{{ old('name_bn', $category->name_bn) }}">
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary">{{ __('admin.save') }}</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost">{{ __('admin.cancel') }}</a>
        </div>
    </form>
</div>
@endsection
