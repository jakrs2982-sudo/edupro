@extends('layouts.panel')
@section('title', __('admin.categories_title'))

@section('content')
<div class="page-top"><h1>{{ __('admin.categories_title') }}</h1></div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="panel-card p-4">
            <h2 class="h5 mb-3">{{ __('admin.add_category') }}</h2>
            <form method="POST" action="{{ route('admin.categories.store') }}" class="d-grid gap-3">
                @csrf
                <div>
                    <label class="form-label">{{ __('admin.cat_name_en') }}</label>
                    <input type="text" name="name_en" class="form-control @error('name_en') is-invalid @enderror" value="{{ old('name_en') }}">
                    @error('name_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">{{ __('admin.cat_name_bn') }}</label>
                    <input type="text" name="name_bn" class="form-control" value="{{ old('name_bn') }}">
                </div>
                <button class="btn btn-primary">{{ __('admin.save') }}</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="panel-card">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr><th>{{ __('messages.name') }}</th><th>{{ __('admin.courses_count') }}</th><th class="text-end">{{ __('admin.actions') }}</th></tr>
                    </thead>
                    <tbody>
                    @forelse ($categories as $cat)
                        <tr>
                            <td><strong>{{ $cat->name }}</strong></td>
                            <td>{{ $cat->courses_count }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-sm btn-outline-primary">{{ __('admin.edit') }}</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" class="d-inline" onsubmit="return confirm(@js(__('admin.confirm_delete')))">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">{{ __('admin.delete') }}</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-secondary py-4">{{ __('admin.no_data') }}</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
