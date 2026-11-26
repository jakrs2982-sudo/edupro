<?php

namespace App\Http\Controllers\Student;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;

class CourseController extends StudentBaseController
{
    public function index()
    {
        $user = auth()->user();
        $courses = $user->enrolledCourses()->with('category')->withCount('lessons')->get();
        $progress = $courses->mapWithKeys(fn ($c) => [$c->id => $c->progressFor($user)]);

        return view('student.courses.index', compact('courses', 'progress'));
    }

    public function show(Course $course)
    {
        $this->ensureEnrolled($course);
        $course->load('lessons');

        $done = LessonProgress::where('user_id', auth()->id())
            ->whereIn('lesson_id', $course->lessons->pluck('id'))->pluck('lesson_id');

        $current = $course->lessons->firstWhere('id', (int) request('lesson'))
            ?? $course->lessons->first(fn ($l) => ! $done->contains($l->id))
            ?? $course->lessons->first();

        $progress = $course->progressFor(auth()->user());

        return view('student.courses.show', compact('course', 'done', 'current', 'progress'));
    }

    public function complete(Lesson $lesson)
    {
        $course = $lesson->course;
        $this->ensureEnrolled($course);

        LessonProgress::firstOrCreate(['user_id' => auth()->id(), 'lesson_id' => $lesson->id]);

        if ($course->progressFor(auth()->user()) === 100) {
            return redirect()->route('student.certificates.index')->with('ok', __('student.course_done'));
        }

        $next = $course->lessons()->where('position', '>', $lesson->position)->first();
        $params = ['course' => $course->id];
        if ($next) {
            $params['lesson'] = $next->id;
        }

        return redirect()->route('student.courses.show', $params)->with('ok', __('student.lesson_done'));
    }
}
