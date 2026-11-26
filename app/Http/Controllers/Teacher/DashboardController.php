<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Assignment;
use App\Models\LiveClass;

class DashboardController extends TeacherController
{
    public function index()
    {
        $courses = $this->myCourses()->withCount('students')->get();
        $ids = $courses->pluck('id');

        return view('dashboard.teacher', [
            'courseCount' => $courses->count(),
            'studentCount' => $courses->sum('students_count'),
            'upcoming' => LiveClass::with('course')->whereIn('course_id', $ids)
                ->where('starts_at', '>=', now()->subHours(3))->orderBy('starts_at')->take(5)->get(),
            'assignmentCount' => Assignment::whereIn('course_id', $ids)->count(),
            'liveCount' => LiveClass::whereIn('course_id', $ids)->where('starts_at', '>=', now())->count(),
        ]);
    }
}
