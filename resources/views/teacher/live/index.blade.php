@extends('layouts.panel')
@section('title', __('teacher.live_title'))

@section('content')
<div class="page-top">
    <h1>{{ __('teacher.live_title') }}</h1>
    <a href="{{ route('teacher.live.create') }}" class="btn btn-accent"><i class="bi bi-broadcast"></i> {{ __('teacher.schedule_class') }}</a>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ __('teacher.class_title') }}</th>
                    <th>{{ __('teacher.starts_at') }}</th>
                    <th>{{ __('teacher.duration') }}</th>
                    <th class="text-end">{{ __('admin.actions') }}</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($classes as $l)
                <tr>
                    <td><strong>{{ $l->title }}</strong><br><small class="text-secondary">{{ $l->course->title }}</small></td>
                    <td>{{ $l->starts_at->format('d M Y, h:i A') }}</td>
                    <td>{{ $l->duration_minutes }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ $l->join_url }}" target="_blank" rel="noopener" class="btn btn-sm {{ $l->is_live ? 'btn-accent' : 'btn-primary' }}">
                            {{ $l->is_live ? __('teacher.live_now') : __('teacher.start_class') }}
                        </a>
                        <a href="{{ route('teacher.live.edit', $l) }}" class="btn btn-sm btn-outline-primary">{{ __('admin.edit') }}</a>
                        <form method="POST" action="{{ route('teacher.live.destroy', $l) }}" class="d-inline" onsubmit="return confirm(@js(__('admin.confirm_delete')))">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">{{ __('admin.delete') }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-secondary py-4">{{ __('teacher.no_live') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $classes->links() }}</div>
@endsection
