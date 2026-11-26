<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends TeacherController
{
    private function rules(): array
    {
        return [
            'title_en' => ['required', 'max:150'],
            'title_bn' => ['nullable', 'max:150'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'level' => ['required', 'in:beginner,intermediate,advanced'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:draft,published'],
            'description' => ['nullable', 'max:5000'],
        ];
    }

    public function index()
    {
        $courses = $this->myCourses()->with('category')->withCount(['lessons', 'students'])->latest()->get();

        return view('teacher.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('teacher.courses.create', ['categories' => Category::orderBy('name_en')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->msgs());
        $data['teacher_id'] = auth()->id();

        $course = Course::create($data);

        return redirect()->route('teacher.courses.show', $course)->with('ok', __('admin.saved'));
    }

    public function show(Course $course)
    {
        $this->ownCourse($course);
        $course->load('lessons')->loadCount('students');

        return view('teacher.courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        $this->ownCourse($course);

        return view('teacher.courses.edit', [
            'course' => $course,
            'categories' => Category::orderBy('name_en')->get(),
        ]);
    }

    public function update(Request $request, Course $course)
    {
        $this->ownCourse($course)->update($request->validate($this->rules(), $this->msgs()));

        return redirect()->route('teacher.courses.show', $course)->with('ok', __('admin.saved'));
    }

    public function destroy(Course $course)
    {
        $this->ownCourse($course)->delete();

        return redirect()->route('teacher.courses.index')->with('ok', __('admin.deleted'));
    }
}
