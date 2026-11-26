<?php

namespace App\Http\Controllers\Admin;

use App\Models\Course;
use App\Models\User;

class DashboardController extends AdminController
{
    public function index()
    {
        return view('dashboard.admin', [
            'totalUsers' => User::count(),
            'teachers' => User::where('role', 'teacher')->count(),
            'students' => User::where('role', 'student')->count(),
            'courses' => Course::count(),
            'latestUsers' => User::latest()->take(5)->get(),
            'latestCourses' => Course::with('teacher')->latest()->take(5)->get(),
        ]);
    }
}
