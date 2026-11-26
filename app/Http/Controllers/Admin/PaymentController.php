<?php

namespace App\Http\Controllers\Admin;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends AdminController
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'pending');

        $payments = Payment::with(['user', 'course'])
            ->when(in_array($status, ['pending', 'approved', 'rejected']), fn ($q) => $q->where('status', $status))
            ->latest()->paginate(15)->withQueryString();

        $counts = Payment::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status');

        return view('admin.payments.index', compact('payments', 'status', 'counts'));
    }

    public function approve(Payment $payment)
    {
        if ($payment->status !== 'pending') {
            return back()->with('err', __('pay.not_pending'));
        }

        DB::transaction(function () use ($payment) {
            $payment->update(['status' => 'approved']);
            // টাকা যাচাই হলে শিক্ষার্থী কোর্সে ভর্তি হয়ে যাবে
            $payment->course->students()->syncWithoutDetaching([$payment->user_id]);
        });

        return back()->with('ok', __('pay.approved_ok'));
    }

    public function reject(Request $request, Payment $payment)
    {
        if ($payment->status !== 'pending') {
            return back()->with('err', __('pay.not_pending'));
        }

        $data = $request->validate(['admin_note' => ['nullable', 'max:200']], $this->msgs());
        $payment->update(['status' => 'rejected', 'admin_note' => $data['admin_note'] ?? null]);

        return back()->with('ok', __('pay.rejected_ok'));
    }
}
