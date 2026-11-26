<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends TeacherController
{
    private function rules(): array
    {
        return [
            'title' => ['required', 'max:150'],
            'video_url' => ['nullable', 'url', 'max:255'],
            'content' => ['nullable', 'max:10000'],
            'position' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function store(Request $request, Course $course)
    {
        $this->ownCourse($course);
        $data = $request->validate($this->rules(), $this->msgs());
        $data['position'] = $data['position'] ?? (($course->lessons()->max('position') ?? 0) + 1);

        $course->lessons()->create($data);

        return redirect()->route('teacher.courses.show', $course)->with('ok', __('admin.saved'));
    }

    public function edit(Lesson $lesson)
    {
        $this->ownCourse($lesson->course);

        return view('teacher.lessons.edit', compact('lesson'));
    }

    public function update(Request $request, Lesson $lesson)
    {
        $this->ownCourse($lesson->course);
        $data = $request->validate($this->rules(), $this->msgs());
        $data['position'] = $data['position'] ?? $lesson->position;

        $lesson->update($data);

        return redirect()->route('teacher.courses.show', $lesson->course_id)->with('ok', __('admin.saved'));
    }

    public function destroy(Lesson $lesson)
    {
        $this->ownCourse($lesson->course);
        $courseId = $lesson->course_id;
        $lesson->delete();

        return redirect()->route('teacher.courses.show', $courseId)->with('ok', __('admin.deleted'));
    }
}
