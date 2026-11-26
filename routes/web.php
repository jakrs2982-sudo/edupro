<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LangController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Student;
use App\Http\Controllers\Teacher;
use Illuminate\Support\Facades\Route;

// ---------- পাবলিক ওয়েবসাইট ----------
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/courses', [PageController::class, 'courses'])->name('courses');
Route::get('/courses/{course}', [PageController::class, 'courseShow'])->name('courses.show');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'contactSend'])->name('contact.send');

Route::get('/lang/{locale}', [LangController::class, 'switch'])->name('lang.switch');

// ---------- লগইন / রেজিস্টার ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ---------- ড্যাশবোর্ড ----------
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return redirect()->route(auth()->user()->role . '.dashboard');
    })->name('dashboard');

    // ----- Admin -----
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', Admin\UserController::class)->except('show');
        Route::resource('categories', Admin\CategoryController::class)->except('show');
        Route::resource('courses', Admin\CourseController::class)->except('show');
        Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports');

        Route::get('/payments', [Admin\PaymentController::class, 'index'])->name('payments.index');
        Route::post('/payments/{payment}/approve', [Admin\PaymentController::class, 'approve'])->name('payments.approve');
        Route::post('/payments/{payment}/reject', [Admin\PaymentController::class, 'reject'])->name('payments.reject');

        Route::get('/settings', [Admin\SettingController::class, 'edit'])->name('settings');
        Route::put('/settings', [Admin\SettingController::class, 'update'])->name('settings.update');
    });

    // ----- Teacher -----
    Route::middleware('role:teacher')->prefix('teacher')->name('teacher.')->group(function () {
        Route::get('/', [Teacher\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('courses', Teacher\CourseController::class);
        Route::resource('courses.lessons', Teacher\LessonController::class)->shallow()->only(['store', 'edit', 'update', 'destroy']);

        Route::resource('live', Teacher\LiveClassController::class)->parameters(['live' => 'liveClass'])->except('show');

        Route::resource('assignments', Teacher\AssignmentController::class)->except('show');
        Route::get('assignments/{assignment}/submissions', [Teacher\AssignmentController::class, 'submissions'])->name('assignments.submissions');
        Route::put('submissions/{submission}', [Teacher\AssignmentController::class, 'grade'])->name('submissions.grade');

        Route::resource('quizzes', Teacher\QuizController::class)->except('show');
        Route::post('quizzes/{quiz}/questions', [Teacher\QuizController::class, 'addQuestion'])->name('quizzes.questions.store');
        Route::delete('questions/{question}', [Teacher\QuizController::class, 'deleteQuestion'])->name('questions.destroy');

        Route::get('/students', [Teacher\StudentController::class, 'index'])->name('students');
    });

    // ----- Student -----
    Route::middleware('role:student')->group(function () {
        Route::post('/courses/{course}/enroll', [PageController::class, 'enroll'])->name('courses.enroll');
        Route::get('/courses/{course}/pay', [Student\PaymentController::class, 'checkout'])->name('courses.pay');
        Route::post('/courses/{course}/pay', [Student\PaymentController::class, 'submit'])->name('courses.pay.submit');
    });

    Route::middleware('role:student')->prefix('student')->name('student.')->group(function () {
        Route::get('/', [Student\DashboardController::class, 'index'])->name('dashboard');

        Route::get('courses', [Student\CourseController::class, 'index'])->name('courses.index');
        Route::get('courses/{course}', [Student\CourseController::class, 'show'])->name('courses.show');
        Route::post('lessons/{lesson}/complete', [Student\CourseController::class, 'complete'])->name('lessons.complete');

        Route::get('live', [Student\LiveController::class, 'index'])->name('live');

        Route::get('assignments', [Student\AssignmentController::class, 'index'])->name('assignments.index');
        Route::get('assignments/{assignment}', [Student\AssignmentController::class, 'show'])->name('assignments.show');
        Route::post('assignments/{assignment}', [Student\AssignmentController::class, 'submit'])->name('assignments.submit');

        Route::get('quizzes', [Student\QuizController::class, 'index'])->name('quizzes.index');
        Route::get('quizzes/{quiz}', [Student\QuizController::class, 'show'])->name('quizzes.show');
        Route::post('quizzes/{quiz}', [Student\QuizController::class, 'submit'])->name('quizzes.submit');

        Route::get('certificates', [Student\CertificateController::class, 'index'])->name('certificates.index');
        Route::get('certificates/{course}', [Student\CertificateController::class, 'show'])->name('certificates.show');

        Route::get('payments', [Student\PaymentController::class, 'index'])->name('payments');
    });
});
