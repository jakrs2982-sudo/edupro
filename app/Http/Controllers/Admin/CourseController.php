<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;

class CourseController extends AdminController
{
    private function rules(): array
    {
        return [
            'title_en' => ['required', 'max:150'],
            'title_bn' => ['nullable', 'max:150'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'teacher_id' => ['nullable', 'exists:users,id'],
            'level' => ['required', 'in:beginner,intermediate,advanced'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:draft,published'],
            'description' => ['nullable', 'max:5000'],
        ];
    }

    private function formData(): array
    {
        return [
            'categories' => Category::orderBy('name_en')->get(),
            'teachers' => User::where('role', 'teacher')->orderBy('name')->get(),
        ];
    }

    public function index()
    {
        $courses = Course::with(['category', 'teacher'])->latest()->paginate(10);

        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('admin.courses.create', $this->formData());
    }

    public function store(Request $request)
    {
        Course::create($request->validate($this->rules(), $this->msgs()));

        return redirect()->route('admin.courses.index')->with('ok', __('admin.saved'));
    }

    public function edit(Course $course)
    {
        return view('admin.courses.edit', $this->formData() + ['course' => $course]);
    }

    public function update(Request $request, Course $course)
    {
        $course->update($request->validate($this->rules(), $this->msgs()));

        return redirect()->route('admin.courses.index')->with('ok', __('admin.saved'));
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return back()->with('ok', __('admin.deleted'));
    }
}
