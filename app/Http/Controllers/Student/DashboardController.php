<?php

namespace App\Http\Controllers\Student;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\LiveClass;

class DashboardController extends StudentBaseController
{
    public function index()
    {
        $user = auth()->user();
        $courses = $user->enrolledCourses()->withCount('lessons')->get();
        $ids = $courses->pluck('id');

        $progress = $courses->mapWithKeys(fn ($c) => [$c->id => $c->progressFor($user)]);

        $upcoming = LiveClass::with('course')->whereIn('course_id', $ids)
            ->where('starts_at', '>=', now()->subHours(3))->orderBy('starts_at')->take(4)->get();

        $submitted = AssignmentSubmission::where('user_id', $user->id)->pluck('assignment_id');
        $pending = Assignment::with('course')->whereIn('course_id', $ids)
            ->whereNotIn('id', $submitted)
            ->where(fn ($q) => $q->whereNull('due_at')->orWhere('due_at', '>=', now()))
            ->orderBy('due_at')->take(5)->get();

        $certCount = $courses->filter(fn ($c) => $c->lessons_count > 0 && $progress[$c->id] === 100)->count();

        return view('dashboard.student', compact('courses', 'progress', 'upcoming', 'pending', 'certCount'));
    }
}
