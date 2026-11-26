<?php

namespace App\Http\Controllers\Student;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;

class QuizController extends StudentBaseController
{
    public function index()
    {
        $quizzes = Quiz::with('course')->withCount('questions')
            ->whereIn('course_id', $this->enrolledIds())->having('questions_count', '>', 0)->latest()->get();

        $best = QuizAttempt::where('user_id', auth()->id())
            ->selectRaw('quiz_id, MAX(score) as best, MAX(total) as total')
            ->groupBy('quiz_id')->get()->keyBy('quiz_id');

        return view('student.quizzes.index', compact('quizzes', 'best'));
    }

    public function show(Quiz $quiz)
    {
        $this->ensureEnrolled($quiz->course);
        $quiz->load('questions');

        return view('student.quizzes.show', compact('quiz'));
    }

    public function submit(Request $request, Quiz $quiz)
    {
        $this->ensureEnrolled($quiz->course);
        $quiz->load('questions');

        $answers = (array) $request->input('answers', []);
        $score = $quiz->questions->filter(fn ($q) => ($answers[$q->id] ?? null) === $q->correct)->count();

        QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => auth()->id(),
            'score' => $score,
            'total' => $quiz->questions->count(),
        ]);

        return redirect()->route('student.quizzes.show', $quiz)
            ->with('answers', $answers)->with('score', $score);
    }
}
