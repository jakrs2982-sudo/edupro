@extends('layouts.panel')
@section('title', __('teacher.quizzes_title'))

@section('content')
<div class="page-top">
    <h1>{{ __('teacher.quizzes_title') }}</h1>
    <a href="{{ route('teacher.quizzes.create') }}" class="btn btn-accent"><i class="bi bi-plus-circle"></i> {{ __('teacher.add_quiz') }}</a>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ __('teacher.quiz_title') }}</th>
                    <th>{{ __('teacher.questions') }}</th>
                    <th class="text-end">{{ __('admin.actions') }}</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($quizzes as $q)
                <tr>
                    <td><strong>{{ $q->title }}</strong><br><small class="text-secondary">{{ $q->course->title }}</small></td>
                    <td>{{ $q->questions_count }} {{ __('teacher.questions_count') }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('teacher.quizzes.edit', $q) }}" class="btn btn-sm btn-primary">{{ __('teacher.manage') }}</a>
                        <form method="POST" action="{{ route('teacher.quizzes.destroy', $q) }}" class="d-inline" onsubmit="return confirm(@js(__('admin.confirm_delete')))">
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
<div class="mt-3">{{ $quizzes->links() }}</div>
@endsection
