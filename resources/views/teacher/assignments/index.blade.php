@extends('layouts.panel')
@section('title', __('teacher.assignments_title'))

@section('content')
<div class="page-top">
    <h1>{{ __('teacher.assignments_title') }}</h1>
    <a href="{{ route('teacher.assignments.create') }}" class="btn btn-accent"><i class="bi bi-plus-circle"></i> {{ __('teacher.add_assignment') }}</a>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ __('teacher.assignment_title') }}</th>
                    <th>{{ __('teacher.due_at') }}</th>
                    <th>{{ __('teacher.max_marks') }}</th>
                    <th class="text-end">{{ __('admin.actions') }}</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($assignments as $a)
                <tr>
                    <td><strong>{{ $a->title }}</strong><br><small class="text-secondary">{{ $a->course->title }}</small></td>
                    <td>{{ $a->due_at ? $a->due_at->format('d M Y, h:i A') : __('teacher.no_due') }}</td>
                    <td>{{ $a->max_marks }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('teacher.assignments.submissions', $a) }}" class="btn btn-sm btn-primary">{{ __('grading.submissions') }} ({{ $a->submissions_count }})</a>
                        <a href="{{ route('teacher.assignments.edit', $a) }}" class="btn btn-sm btn-outline-primary">{{ __('admin.edit') }}</a>
                        <form method="POST" action="{{ route('teacher.assignments.destroy', $a) }}" class="d-inline" onsubmit="return confirm(@js(__('admin.confirm_delete')))">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">{{ __('admin.delete') }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-secondary py-4">{{ __('admin.no_data') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $assignments->links() }}</div>
@endsection
