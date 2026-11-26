@extends('layouts.panel')
@section('title', __('teacher.students_title'))

@section('content')
<div class="page-top"><h1>{{ __('teacher.students_title') }}</h1></div>

@forelse ($courses as $c)
    <div class="panel-card mb-4">
        <div class="panel-head"><h2>{{ $c->title }}</h2><span class="text-secondary">{{ $c->students->count() }}</span></div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <tbody>
                @forelse ($c->students as $s)
                    <tr>
                        <td><strong>{{ $s->name }}</strong><br><small class="text-secondary">{{ $s->email }}</small></td>
                        <td>{{ $s->phone ?: '-' }}</td>
                        <td class="text-end">{{ __('teacher.enrolled_on') }}: {{ $s->pivot->created_at?->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td class="text-center text-secondary py-3">{{ __('teacher.no_students') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@empty
    <div class="panel-card p-5 text-center text-secondary">{{ __('teacher.need_course') }}</div>
@endforelse
@endsection
