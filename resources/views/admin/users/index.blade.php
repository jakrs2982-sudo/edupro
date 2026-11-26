@extends('layouts.panel')
@section('title', __('admin.users_title'))

@section('content')
<div class="page-top">
    <h1>{{ __('admin.users_title') }}</h1>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="bi bi-person-plus"></i> {{ __('admin.add_user') }}</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-5"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('admin.search_users') }}"></div>
    <div class="col-md-3">
        <select name="role" class="form-select">
            <option value="">{{ __('admin.all_roles') }}</option>
            @foreach (['admin', 'teacher', 'student'] as $r)
                <option value="{{ $r }}" @selected(request('role') === $r)>{{ __('messages.' . $r) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-primary w-100">{{ __('admin.search') }}</button></div>
</form>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ __('messages.name') }}</th>
                    <th>{{ __('messages.phone') }}</th>
                    <th>{{ __('messages.role') }}</th>
                    <th>{{ __('admin.joined') }}</th>
                    <th class="text-end">{{ __('admin.actions') }}</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($users as $u)
                <tr>
                    <td><strong>{{ $u->name }}</strong><br><small class="text-secondary">{{ $u->email }}</small></td>
                    <td>{{ $u->phone ?: '-' }}</td>
                    <td><span class="badge role-{{ $u->role }}">{{ __('messages.' . $u->role) }}</span></td>
                    <td>{{ $u->created_at?->format('d M Y') }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-outline-primary">{{ __('admin.edit') }}</a>
                        @if ($u->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="d-inline" onsubmit="return confirm(@js(__('admin.confirm_delete')))">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">{{ __('admin.delete') }}</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-secondary py-4">{{ __('admin.no_data') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
