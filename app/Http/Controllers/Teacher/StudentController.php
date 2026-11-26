<?php

namespace App\Http\Controllers\Teacher;

class StudentController extends TeacherController
{
    public function index()
    {
        $courses = $this->myCourses()->with('students')->orderBy('title_en')->get();

        return view('teacher.students', compact('courses'));
    }
}
