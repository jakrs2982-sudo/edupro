@extends('layouts.panel')
@section('title', __('messages.dashboard'))

@section('content')
<section class="banner">
    <p>{{ __('messages.welcome_back') }}, {{ auth()->user()->name }}</p>
    <h1>{{ __('messages.admin_banner') }}</h1>
</section>

<div class="stats">
    <div class="stat"><i class="bi bi-people-fill"></i><span>{{ __('messages.stat_users') }}</span><b>{{ $totalUsers }}</b></div>
    <div class="stat"><i class="bi bi-person-workspace"></i><span>{{ __('messages.stat_teachers') }}</span><b>{{ $teachers }}</b></div>
    <div class="stat"><i class="bi bi-person-fill"></i><span>{{ __('messages.stat_students') }}</span><b>{{ $students }}</b></div>
    <div class="stat"><i class="bi bi-journal-bookmark-fill"></i><span>{{ __('messages.stat_courses') }}</span><b>{{ $courses }}</b></div>
</div>

<div class="d-flex flex-wrap gap-2 mt-4">
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="bi bi-person-plus"></i> {{ __('admin.add_user') }}</a>
    <a href="{{ route('admin.courses.create') }}" class="btn btn-accent"><i class="bi bi-plus-circle"></i> {{ __('admin.add_course') }}</a>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-primary"><i class="bi bi-tags"></i> {{ __('admin.add_category') }}</a>
</div>

<div class="row g-4 mt-1">
    <div class="col-xl-6">
        <div class="panel-card">
            <div class="panel-head"><h2>{{ __('admin.recent_users') }}</h2><a href="{{ route('admin.users.index') }}">{{ __('admin.view_all') }}</a></div>
            <table class="table align-middle mb-0">
                <tbody>
                @forelse ($latestUsers as $u)
                    <tr>
                        <td><strong>{{ $u->name }}</strong><br><small class="text-secondary">{{ $u->email }}</small></td>
                        <td class="text-end"><span class="badge role-{{ $u->role }}">{{ __('messages.' . $u->role) }}</span></td>
                    </tr>
                @empty
                    <tr><td class="text-secondary">{{ __('admin.no_data') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="panel-card">
            <div class="panel-head"><h2>{{ __('admin.recent_courses') }}</h2><a href="{{ route('admin.courses.index') }}">{{ __('admin.view_all') }}</a></div>
            <table class="table align-middle mb-0">
                <tbody>
                @forelse ($latestCourses as $c)
                    <tr>
                        <td><strong>{{ $c->title }}</strong><br><small class="text-secondary">{{ $c->teacher?->name ?? __('admin.no_teacher') }}</small></td>
                        <td class="text-end"><span class="badge st-{{ $c->status }}">{{ __('admin.status_' . $c->status) }}</span></td>
                    </tr>
                @empty
                    <tr><td class="text-secondary">{{ __('admin.no_data') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
