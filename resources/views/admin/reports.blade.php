@extends('layouts.panel')
@section('title', __('admin.reports_title'))

@section('content')
<div class="page-top"><h1>{{ __('admin.reports_title') }}</h1></div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="panel-card p-4 h-100">
            <h2 class="h5 mb-3">{{ __('admin.rep_roles') }}</h2>
            @foreach ($roles as $role => $n)
                @php $pct = $totalUsers ? round($n / $totalUsers * 100) : 0; @endphp
                <div class="mb-3">
                    <div class="d-flex justify-content-between"><span>{{ __('messages.' . $role) }}</span><strong>{{ $n }}</strong></div>
                    <div class="progress"><div class="progress-bar" style="width: {{ $pct }}%"></div></div>
                </div>
            @endforeach
            <div class="text-secondary">{{ __('admin.total') }}: {{ $totalUsers }}</div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="panel-card p-4 h-100">
            <h2 class="h5 mb-3">{{ __('admin.rep_status') }}</h2>
            @foreach ($status as $s => $n)
                @php $pct = $totalCourses ? round($n / $totalCourses * 100) : 0; @endphp
                <div class="mb-3">
                    <div class="d-flex justify-content-between"><span>{{ __('admin.status_' . $s) }}</span><strong>{{ $n }}</strong></div>
                    <div class="progress"><div class="progress-bar {{ $s === 'draft' ? 'bar-orange' : '' }}" style="width: {{ $pct }}%"></div></div>
                </div>
            @endforeach
            <div class="text-secondary">{{ __('admin.total') }}: {{ $totalCourses }}</div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="panel-card p-4 h-100">
            <h2 class="h5 mb-3">{{ __('admin.rep_categories') }}</h2>
            @forelse ($categories as $cat)
                @php $pct = $totalCourses ? round($cat->courses_count / $totalCourses * 100) : 0; @endphp
                <div class="mb-3">
                    <div class="d-flex justify-content-between"><span>{{ $cat->name }}</span><strong>{{ $cat->courses_count }}</strong></div>
                    <div class="progress"><div class="progress-bar" style="width: {{ $pct }}%"></div></div>
                </div>
            @empty
                <div class="text-secondary">{{ __('admin.no_data') }}</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
