@extends('layouts.panel')
@section('title', __('student.quizzes_title'))

@section('content')
<div class="page-top"><h1>{{ __('student.quizzes_title') }}</h1></div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <tbody>
            @forelse ($quizzes as $q)
                @php $b = $best->get($q->id); @endphp
                <tr>
                    <td><strong>{{ $q->title }}</strong><br><small class="text-secondary">{{ $q->course->title }} · {{ $q->questions_count }} {{ __('student.questions') }}</small></td>
                    <td>
                        @if ($b)
                            {{ __('student.best_score') }}: <strong>{{ $b->best }}/{{ $b->total }}</strong>
                        @else
                            <span class="text-secondary">{{ __('student.not_attempted') }}</span>
                        @endif
                    </td>
                    <td class="text-end"><a href="{{ route('student.quizzes.show', $q) }}" class="btn btn-sm btn-primary">{{ $b ? __('student.retake') : __('student.start_quiz') }}</a></td>
                </tr>
            @empty
                <tr><td class="text-center text-secondary py-4">{{ __('admin.no_data') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
