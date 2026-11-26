<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Validation\Rule;

abstract class TeacherController extends Controller
{
    // শুধু এই শিক্ষকের নিজের কোর্স
    protected function myCourses()
    {
        return Course::where('teacher_id', auth()->id());
    }

    // অন্যের কোর্সে হাত দিলে ৪০৩ (নিষিদ্ধ)
    protected function ownCourse(Course $course): Course
    {
        abort_unless($course->teacher_id === auth()->id(), 403);

        return $course;
    }

    protected function courseRule(): array
    {
        return ['required', Rule::exists('courses', 'id')->where('teacher_id', auth()->id())];
    }

    protected function msgs(): array
    {
        return [
            'required' => __('messages.v_required'),
            'exists' => __('messages.v_required'),
            'in' => __('messages.v_required'),
            'date' => __('messages.v_required'),
            'numeric' => __('admin.v_number'),
            'integer' => __('admin.v_number'),
            'min' => __('admin.v_number'),
            'max' => __('admin.v_max'),
            'url' => __('teacher.v_url'),
        ];
    }
}
