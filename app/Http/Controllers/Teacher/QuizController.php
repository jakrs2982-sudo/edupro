<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Quiz;
use App\Models\QuizQuestion;
use Illuminate\Http\Request;

class QuizController extends TeacherController
{
    public function index()
    {
        $ids = $this->myCourses()->pluck('id');
        $quizzes = Quiz::with('course')->withCount('questions')->whereIn('course_id', $ids)->latest()->paginate(10);

        return view('teacher.quizzes.index', compact('quizzes'));
    }

    public function create()
    {
        return view('teacher.quizzes.create', ['courses' => $this->myCourses()->orderBy('title_en')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id' => $this->courseRule(),
            'title' => ['required', 'max:150'],
        ], $this->msgs());

        $quiz = Quiz::create($data);

        // কুইজ বানিয়েই প্রশ্ন যোগ করার পেজে যাবে
        return redirect()->route('teacher.quizzes.edit', $quiz)->with('ok', __('admin.saved'));
    }

    public function edit(Quiz $quiz)
    {
        $this->ownCourse($quiz->course);
        $quiz->load('questions');

        return view('teacher.quizzes.edit', [
            'quiz' => $quiz,
            'courses' => $this->myCourses()->orderBy('title_en')->get(),
        ]);
    }

    public function update(Request $request, Quiz $quiz)
    {
        $this->ownCourse($quiz->course);
        $quiz->update($request->validate([
            'course_id' => $this->courseRule(),
            'title' => ['required', 'max:150'],
        ], $this->msgs()));

        return redirect()->route('teacher.quizzes.edit', $quiz)->with('ok', __('admin.saved'));
    }

    public function destroy(Quiz $quiz)
    {
        $this->ownCourse($quiz->course);
        $quiz->delete();

        return redirect()->route('teacher.quizzes.index')->with('ok', __('admin.deleted'));
    }

    public function addQuestion(Request $request, Quiz $quiz)
    {
        $this->ownCourse($quiz->course);

        $data = $request->validate([
            'question' => ['required', 'max:1000'],
            'option_a' => ['required', 'max:255'],
            'option_b' => ['required', 'max:255'],
            'option_c' => ['nullable', 'max:255'],
            'option_d' => ['nullable', 'max:255'],
            'correct' => ['required', 'in:a,b,c,d'],
        ], $this->msgs());

        $quiz->questions()->create($data);

        return redirect()->route('teacher.quizzes.edit', $quiz)->with('ok', __('admin.saved'));
    }

    public function deleteQuestion(QuizQuestion $question)
    {
        $this->ownCourse($question->quiz->course);
        $quizId = $question->quiz_id;
        $question->delete();

        return redirect()->route('teacher.quizzes.edit', $quizId)->with('ok', __('admin.deleted'));
    }
}
