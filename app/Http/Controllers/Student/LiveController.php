<?php

namespace App\Http\Controllers\Student;

use App\Models\LiveClass;

class LiveController extends StudentBaseController
{
    public function index()
    {
        $ids = $this->enrolledIds();

        $upcoming = LiveClass::with('course')->whereIn('course_id', $ids)
            ->where('starts_at', '>=', now()->subHours(3))->orderBy('starts_at')->get();

        $past = LiveClass::with('course')->whereIn('course_id', $ids)
            ->where('starts_at', '<', now()->subHours(3))->orderByDesc('starts_at')->take(10)->get();

        return view('student.live', compact('upcoming', 'past'));
    }
}
