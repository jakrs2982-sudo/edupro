<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use Illuminate\Http\Request;

class AssignmentController extends TeacherController
{
    private function rules(): array
    {
        return [
            'course_id' => $this->courseRule(),
            'title' => ['required', 'max:150'],
            'description' => ['nullable', 'max:5000'],
            'due_at' => ['nullable', 'date'],
            'max_marks' => ['required', 'integer', 'min:1', 'max:1000'],
        ];
    }

    public function index()
    {
        $ids = $this->myCourses()->pluck('id');
        $assignments = Assignment::with('course')->withCount('submissions')
            ->whereIn('course_id', $ids)->latest()->paginate(10);

        return view('teacher.assignments.index', compact('assignments'));
    }

    public function create()
    {
        return view('teacher.assignments.create', ['courses' => $this->myCourses()->orderBy('title_en')->get()]);
    }

    public function store(Request $request)
    {
        Assignment::create($request->validate($this->rules(), $this->msgs()));

        return redirect()->route('teacher.assignments.index')->with('ok', __('admin.saved'));
    }

    public function edit(Assignment $assignment)
    {
        $this->ownCourse($assignment->course);

        return view('teacher.assignments.edit', [
            'assignment' => $assignment,
            'courses' => $this->myCourses()->orderBy('title_en')->get(),
        ]);
    }

    public function update(Request $request, Assignment $assignment)
    {
        $this->ownCourse($assignment->course);
        $assignment->update($request->validate($this->rules(), $this->msgs()));

        return redirect()->route('teacher.assignments.index')->with('ok', __('admin.saved'));
    }

    public function destroy(Assignment $assignment)
    {
        $this->ownCourse($assignment->course);
        $assignment->delete();

        return back()->with('ok', __('admin.deleted'));
    }

    // শিক্ষার্থীদের জমা দেওয়া কাজ
    public function submissions(Assignment $assignment)
    {
        $this->ownCourse($assignment->course);
        $subs = $assignment->submissions()->with('user')->latest()->get();

        return view('teacher.assignments.submissions', compact('assignment', 'subs'));
    }

    // নম্বর ও মন্তব্য দেওয়া
    public function grade(Request $request, AssignmentSubmission $submission)
    {
        $assignment = $submission->assignment;
        $this->ownCourse($assignment->course);

        $data = $request->validate([
            'marks' => ['required', 'integer', 'min:0', 'max:' . $assignment->max_marks],
            'feedback' => ['nullable', 'max:2000'],
        ], $this->msgs() + [
            'marks.max' => __('grading.v_marks', ['max' => $assignment->max_marks]),
            'marks.min' => __('grading.v_marks', ['max' => $assignment->max_marks]),
        ]);

        $submission->update($data);

        return back()->with('ok', __('admin.saved'));
    }
}
