@extends('layouts.panel')
@section('title', __('admin.courses_title'))

@section('content')
<div class="page-top">
    <h1>{{ __('admin.courses_title') }}</h1>
    <a href="{{ route('admin.courses.create') }}" class="btn btn-accent"><i class="bi bi-plus-circle"></i> {{ __('admin.add_course') }}</a>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ __('admin.courses_title') }}</th>
                    <th>{{ __('admin.category') }}</th>
                    <th>{{ __('admin.teacher') }}</th>
                    <th>{{ __('admin.price') }}</th>
                    <th>{{ __('admin.status') }}</th>
                    <th class="text-end">{{ __('admin.actions') }}</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($courses as $c)
                <tr>
                    <td><strong>{{ $c->title }}</strong><br><small class="text-secondary">{{ __('admin.level_' . $c->level) }}</small></td>
                    <td>{{ $c->category?->name ?? '-' }}</td>
                    <td>{{ $c->teacher?->name ?? '-' }}</td>
                    <td>{{ $c->price > 0 ? '৳' . number_format($c->price) : __('admin.free') }}</td>
                    <td><span class="badge st-{{ $c->status }}">{{ __('admin.status_' . $c->status) }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('admin.courses.edit', $c) }}" class="btn btn-sm btn-outline-primary">{{ __('admin.edit') }}</a>
                        <form method="POST" action="{{ route('admin.courses.destroy', $c) }}" class="d-inline" onsubmit="return confirm(@js(__('admin.confirm_delete')))">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">{{ __('admin.delete') }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">{{ __('admin.no_data') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $courses->links() }}</div>
@endsection
