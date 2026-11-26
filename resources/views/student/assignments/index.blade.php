@extends('layouts.panel')
@section('title', __('student.assignments_title'))

@section('content')
<div class="page-top"><h1>{{ __('student.assignments_title') }}</h1></div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <tbody>
            @forelse ($assignments as $a)
                @php
                    $s = $subs->get($a->id);
                    if ($s && $s->marks !== null) { $st = 'graded'; }
                    elseif ($s) { $st = 'submitted'; }
                    elseif ($a->due_at && $a->due_at->isPast()) { $st = 'overdue'; }
                    else { $st = 'pending'; }
                @endphp
                <tr>
                    <td><a href="{{ route('student.assignments.show', $a) }}"><strong>{{ $a->title }}</strong></a><br><small class="text-secondary">{{ $a->course->title }}</small></td>
                    <td>{{ $a->due_at ? __('student.due') . ': ' . $a->due_at->format('d M Y, h:i A') : __('student.no_due') }}</td>
                    <td>
                        <span class="badge {{ in_array($st, ['graded', 'submitted']) ? 'st-published' : ($st === 'overdue' ? 'bg-danger' : 'st-draft') }}">{{ __('student.status_' . $st) }}</span>
                        @if ($st === 'graded')<strong class="ms-2">{{ $s->marks }}/{{ $a->max_marks }}</strong>@endif
                    </td>
                </tr>
            @empty
                <tr><td class="text-center text-secondary py-4">{{ __('admin.no_data') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
