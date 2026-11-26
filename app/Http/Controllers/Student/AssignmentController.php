<?php

namespace App\Http\Controllers\Student;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use Illuminate\Http\Request;

class AssignmentController extends StudentBaseController
{
    public function index()
    {
        $assignments = Assignment::with('course')->whereIn('course_id', $this->enrolledIds())
            ->orderByRaw('due_at is null, due_at asc')->get();

        $subs = AssignmentSubmission::where('user_id', auth()->id())->get()->keyBy('assignment_id');

        return view('student.assignments.index', compact('assignments', 'subs'));
    }

    public function show(Assignment $assignment)
    {
        $this->ensureEnrolled($assignment->course);
        $submission = AssignmentSubmission::where('assignment_id', $assignment->id)
            ->where('user_id', auth()->id())->first();

        return view('student.assignments.show', compact('assignment', 'submission'));
    }

    public function submit(Request $request, Assignment $assignment)
    {
        $this->ensureEnrolled($assignment->course);

        $existing = AssignmentSubmission::where('assignment_id', $assignment->id)
            ->where('user_id', auth()->id())->first();

        if ($existing && $existing->marks !== null) {
            return back()->with('err', __('student.already_graded'));
        }
        if ($assignment->due_at && $assignment->due_at->isPast()) {
            return back()->with('err', __('student.deadline_passed'));
        }

        $data = $request->validate(['answer' => ['required', 'max:10000']], [
            'required' => __('messages.v_required'),
            'max' => __('admin.v_max'),
        ]);

        AssignmentSubmission::updateOrCreate(
            ['assignment_id' => $assignment->id, 'user_id' => auth()->id()],
            ['answer' => $data['answer']]
        );

        return redirect()->route('student.assignments.show', $assignment)->with('ok', __('student.submitted_ok'));
    }
}
