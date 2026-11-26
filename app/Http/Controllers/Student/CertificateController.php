<?php

namespace App\Http\Controllers\Student;

use App\Models\Course;
use App\Models\LessonProgress;
use Illuminate\Support\Carbon;

class CertificateController extends StudentBaseController
{
    public function index()
    {
        return view('student.certificates.index', ['courses' => $this->completedCourses()]);
    }

    public function show(Course $course)
    {
        abort_unless($this->completedCourses()->contains('id', $course->id), 403);

        $last = LessonProgress::where('user_id', auth()->id())
            ->whereIn('lesson_id', $course->lessons()->pluck('id'))->max('created_at');

        return view('student.certificates.show', [
            'course' => $course->load('teacher'),
            'date' => $last ? Carbon::parse($last) : now(),
            'number' => sprintf('EP-%04d-%04d', $course->id, auth()->id()),
        ]);
    }
}
