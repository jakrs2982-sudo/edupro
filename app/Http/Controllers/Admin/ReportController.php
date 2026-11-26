<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\Course;
use App\Models\User;

class ReportController extends AdminController
{
    public function index()
    {
        return view('admin.reports', [
            'roles' => [
                'admin' => User::where('role', 'admin')->count(),
                'teacher' => User::where('role', 'teacher')->count(),
                'student' => User::where('role', 'student')->count(),
            ],
            'status' => [
                'published' => Course::where('status', 'published')->count(),
                'draft' => Course::where('status', 'draft')->count(),
            ],
            'categories' => Category::withCount('courses')->orderByDesc('courses_count')->get(),
            'totalUsers' => User::count(),
            'totalCourses' => Course::count(),
        ]);
    }
}
