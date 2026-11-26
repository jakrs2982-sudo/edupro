<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;

abstract class StudentBaseController extends Controller
{
    // এই শিক্ষার্থীর ভর্তি হওয়া কোর্সের আইডি
    protected function enrolledIds()
    {
        return auth()->user()->enrolledCourses()->pluck('courses.id');
    }

    // ভর্তি না হলে ঢুকতে দেবে না
    protected function ensureEnrolled(Course $course): void
    {
        abort_unless($this->enrolledIds()->contains($course->id), 403);
    }

    // যেসব কোর্সের সব লেসন শেষ
    protected function completedCourses()
    {
        $user = auth()->user();

        return $user->enrolledCourses()->get()->filter(
            fn ($c) => $c->lessons()->count() > 0 && $c->progressFor($user) === 100
        );
    }
}
