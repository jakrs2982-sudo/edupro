@extends('layouts.panel')
@section('title', __('pay.payments_title'))

@section('content')
@php $names = ['bkash' => 'bKash', 'nagad' => 'Nagad', 'rocket' => 'Rocket']; @endphp
<div class="page-top"><h1>{{ __('pay.payments_title') }}</h1></div>

<ul class="nav nav-pills mb-3 gap-2">
    @foreach (['pending', 'approved', 'rejected', 'all'] as $s)
        <li class="nav-item">
            <a class="btn btn-sm {{ $status === $s ? 'btn-primary' : 'btn-outline-primary' }}" href="{{ route('admin.payments.index', ['status' => $s]) }}">
                {{ $s === 'all' ? __('pay.all') : __('pay.status_' . $s) }}
                @if ($s !== 'all')({{ $counts[$s] ?? 0 }})@endif
            </a>
        </li>
    @endforeach
</ul>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ __('pay.student') }}</th>
                    <th>{{ __('pay.course') }}</th>
                    <th>{{ __('pay.method') }}</th>
                    <th>{{ __('pay.trx') }}</th>
                    <th>{{ __('pay.amount') }}</th>
                    <th>{{ __('admin.status') }}</th>
                    <th class="text-end">{{ __('admin.actions') }}</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($payments as $p)
                <tr>
                    <td><strong>{{ $p->user->name }}</strong><br><small class="text-secondary">{{ $p->user->email }}</small></td>
                    <td>{{ $p->course->title }}<br><small class="text-secondary">{{ $p->created_at->format('d M Y, h:i A') }}</small></td>
                    <td>{{ $names[$p->method] ?? $p->method }}<br><small class="text-secondary">{{ $p->sender_number }}</small></td>
                    <td><code>{{ $p->trx_id }}</code></td>
                    <td>৳{{ number_format($p->amount) }}</td>
                    <td>
                        <span class="badge {{ $p->status === 'approved' ? 'st-published' : ($p->status === 'rejected' ? 'bg-rejected' : 'bg-pending') }}">{{ __('pay.status_' . $p->status) }}</span>
                        @if ($p->admin_note)<br><small class="text-secondary">{{ $p->admin_note }}</small>@endif
                    </td>
                    <td class="text-end" style="min-width:230px">
                        @if ($p->status === 'pending')
                            <form method="POST" action="{{ route('admin.payments.approve', $p) }}" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-primary">{{ __('pay.approve') }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.payments.reject', $p) }}" class="d-flex gap-1 mt-2">
                                @csrf
                                <input type="text" name="admin_note" class="form-control form-control-sm" placeholder="{{ __('pay.reject_note') }}">
                                <button class="btn btn-sm btn-outline-danger">{{ __('pay.reject') }}</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-secondary py-4">{{ __('pay.no_payments_admin') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $payments->links() }}</div>
@endsection
