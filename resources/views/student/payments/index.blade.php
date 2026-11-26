@extends('layouts.panel')
@section('title', __('pay.my_payments_title'))

@section('content')
@php $names = ['bkash' => 'bKash', 'nagad' => 'Nagad', 'rocket' => 'Rocket']; @endphp
<div class="page-top"><h1>{{ __('pay.my_payments_title') }}</h1></div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ __('pay.course') }}</th>
                    <th>{{ __('pay.method') }}</th>
                    <th>{{ __('pay.trx') }}</th>
                    <th>{{ __('pay.amount') }}</th>
                    <th>{{ __('admin.status') }}</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($payments as $p)
                <tr>
                    <td><strong>{{ $p->course->title }}</strong><br><small class="text-secondary">{{ $p->created_at->format('d M Y, h:i A') }}</small></td>
                    <td>{{ $names[$p->method] ?? $p->method }}</td>
                    <td><code>{{ $p->trx_id }}</code></td>
                    <td>৳{{ number_format($p->amount) }}</td>
                    <td>
                        <span class="badge {{ $p->status === 'approved' ? 'st-published' : ($p->status === 'rejected' ? 'bg-rejected' : 'bg-pending') }}">{{ __('pay.status_' . $p->status) }}</span>
                        @if ($p->status === 'rejected' && $p->admin_note)<br><small class="text-danger">{{ $p->admin_note }}</small>@endif
                        @if ($p->status === 'approved')<br><a href="{{ route('student.courses.show', $p->course_id) }}" class="small">{{ __('student.go_to_course') }}</a>@endif
                        @if ($p->status === 'rejected')<br><a href="{{ route('courses.pay', $p->course_id) }}" class="small">{{ __('pay.pay_and_enroll') }}</a>@endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-secondary py-4">{{ __('pay.no_payments') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
