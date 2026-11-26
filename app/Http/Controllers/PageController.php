<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Payment;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $courses = Course::published()->with('category')->withCount(['lessons', 'students'])
            ->latest()->take(4)->get();

        return view('pages.home', compact('courses'));
    }

    public function courses()
    {
        $courses = Course::published()->with('category')->withCount(['lessons', 'students'])
            ->latest()->get();

        return view('pages.courses', compact('courses'));
    }

    public function courseShow(Course $course)
    {
        abort_unless($course->status === 'published', 404);
        $course->load(['category', 'teacher', 'lessons'])->loadCount('students');

        $user = auth()->user();
        $isStudent = $user && $user->role === 'student';
        $enrolled = $isStudent && $user->enrolledCourses()->where('courses.id', $course->id)->exists();
        $pending = $isStudent && Payment::where('user_id', $user->id)
            ->where('course_id', $course->id)->where('status', 'pending')->exists();

        return view('pages.course-show', compact('course', 'enrolled', 'pending'));
    }

    // ফ্রি কোর্সে সরাসরি ভর্তি। দামি কোর্স হলে পেমেন্ট পেজে যাবে।
    public function enroll(Course $course)
    {
        abort_unless($course->status === 'published', 404);

        if ($course->price > 0) {
            return redirect()->route('courses.pay', $course);
        }

        auth()->user()->enrolledCourses()->syncWithoutDetaching([$course->id]);

        return redirect()->route('student.courses.show', $course)->with('ok', __('student.enrolled_ok'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function contactSend(Request $request)
    {
        $request->validate([
            'name' => ['required', 'max:100'],
            'email' => ['required', 'email'],
            'message' => ['required', 'max:2000'],
        ], [
            'required' => __('messages.v_required'),
            'email' => __('messages.v_email'),
        ]);

        return back()->with('sent', true);
    }
}
