<?php

namespace App\Http\Controllers\Student;

use App\Models\Course;
use App\Models\Payment;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentController extends StudentBaseController
{
    // যেসব পদ্ধতির নম্বর Admin সেট করেছেন
    private function methods(): array
    {
        $list = [];
        foreach (['bkash', 'nagad', 'rocket'] as $key) {
            if ($number = Setting::get($key . '_number')) {
                $list[$key] = $number;
            }
        }

        return $list;
    }

    // পেমেন্ট পেজে ঢোকার আগের পরীক্ষা। সমস্যা থাকলে কোথায় পাঠাবে সেটা ফেরত দেয়।
    private function guard(Course $course)
    {
        abort_unless($course->status === 'published', 404);

        if ($this->enrolledIds()->contains($course->id)) {
            return redirect()->route('student.courses.show', $course)->with('ok', __('pay.already_enrolled'));
        }
        if ($course->price <= 0) {
            return redirect()->route('courses.show', $course);
        }
        if (Payment::where('user_id', auth()->id())->where('course_id', $course->id)->where('status', 'pending')->exists()) {
            return redirect()->route('student.payments')->with('err', __('pay.already_pending'));
        }

        return null;
    }

    public function checkout(Course $course)
    {
        if ($redirect = $this->guard($course)) {
            return $redirect;
        }

        return view('student.payments.checkout', [
            'course' => $course,
            'methods' => $this->methods(),
            'note' => Setting::get('payment_note'),
        ]);
    }

    public function submit(Request $request, Course $course)
    {
        if ($redirect = $this->guard($course)) {
            return $redirect;
        }

        $methods = $this->methods();

        $data = $request->validate([
            'method' => ['required', Rule::in(array_keys($methods))],
            'sender_number' => ['required', 'regex:/^(\+?88)?01[3-9]\d{8}$/'],
            'trx_id' => ['required', 'alpha_num', 'min:6', 'max:30', 'unique:payments,trx_id'],
        ], [
            'required' => __('messages.v_required'),
            'in' => __('messages.v_required'),
            'sender_number.regex' => __('pay.v_phone'),
            'trx_id.alpha_num' => __('pay.v_trx'),
            'trx_id.min' => __('pay.v_trx'),
            'trx_id.max' => __('pay.v_trx'),
            'trx_id.unique' => __('pay.v_trx_used'),
        ]);

        Payment::create(array_merge($data, [
            'user_id' => auth()->id(),
            'course_id' => $course->id,
            'amount' => $course->price,
            'trx_id' => strtoupper($data['trx_id']),
        ]));

        return redirect()->route('student.payments')->with('ok', __('pay.submitted_ok'));
    }

    public function index()
    {
        $payments = Payment::with('course')->where('user_id', auth()->id())->latest()->get();

        return view('student.payments.index', compact('payments'));
    }
}
