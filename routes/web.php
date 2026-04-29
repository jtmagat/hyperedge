<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Student;
use App\Http\Controllers\Teacher;
use App\Http\Controllers\Admin;

// Landing
Route::get('/', fn() => view('welcome'));

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login',    [LoginController::class, 'showForm'])->name('login');
    Route::post('/login',   [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register/otp',    [RegisterController::class, 'sendOtp'])->name('register.otp');
    Route::get('/register/verify',  [RegisterController::class, 'showOtp'])->name('otp.show');
    Route::post('/register/verify', [RegisterController::class, 'verifyOtp'])->name('otp.verify');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ─── STUDENT ─────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard',                    [Student\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/module/{id}',                  [Student\ModuleController::class, 'show'])->name('module.show');
    Route::post('/lesson/{id}/complete',        [Student\ModuleController::class, 'completeLesson'])->name('lesson.complete');
    Route::get('/quiz/{id}',                    [Student\QuizController::class, 'show'])->name('quiz.show');
    Route::post('/quiz/{id}/submit',            [Student\QuizController::class, 'submit'])->name('quiz.submit');
    Route::get('/quiz/{id}/result',             [Student\QuizController::class, 'result'])->name('quiz.result');
});

// ─── TEACHER ─────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard',                    [Teacher\DashboardController::class, 'index'])->name('dashboard');

    // Modules
    Route::get('/modules',                      [Teacher\ModuleController::class, 'index'])->name('modules.index');
    Route::get('/modules/create',               [Teacher\ModuleController::class, 'create'])->name('modules.create');
    Route::post('/modules',                     [Teacher\ModuleController::class, 'store'])->name('modules.store');
    Route::get('/modules/{id}',                 [Teacher\ModuleController::class, 'show'])->name('modules.show');
    Route::get('/modules/{id}/edit',            [Teacher\ModuleController::class, 'edit'])->name('modules.edit');
    Route::put('/modules/{id}',                 [Teacher\ModuleController::class, 'update'])->name('modules.update');
    Route::delete('/modules/{id}',              [Teacher\ModuleController::class, 'destroy'])->name('modules.destroy');
    Route::post('/modules/{id}/lesson',         [Teacher\ModuleController::class, 'addLesson'])->name('modules.addLesson');
    Route::delete('/lessons/{id}',              [Teacher\ModuleController::class, 'deleteLesson'])->name('lessons.delete');

    // Quizzes
    Route::get('/modules/{moduleId}/quiz/create', [Teacher\QuizController::class, 'create'])->name('quiz.create');
    Route::post('/modules/{moduleId}/quiz',        [Teacher\QuizController::class, 'store'])->name('quiz.store');
    Route::get('/quiz/{quizId}/questions',         [Teacher\QuizController::class, 'showQuestions'])->name('quiz.questions');
    Route::post('/quiz/{quizId}/questions',        [Teacher\QuizController::class, 'addQuestion'])->name('quiz.addQuestion');
    Route::delete('/questions/{id}',               [Teacher\QuizController::class, 'deleteQuestion'])->name('quiz.deleteQuestion');
});

// ─── ADMIN ───────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard',                    [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Teachers
    Route::get('/teachers',                     [Admin\TeacherController::class, 'index'])->name('teachers.index');
    Route::get('/teachers/create',              [Admin\TeacherController::class, 'create'])->name('teachers.create');
    Route::post('/teachers',                    [Admin\TeacherController::class, 'store'])->name('teachers.store');
    Route::patch('/teachers/{id}/toggle',       [Admin\TeacherController::class, 'toggle'])->name('teachers.toggle');
    Route::delete('/teachers/{id}',             [Admin\TeacherController::class, 'destroy'])->name('teachers.destroy');

    // Vouchers
    Route::get('/vouchers',                     [Admin\VoucherController::class, 'index'])->name('vouchers.index');
    Route::post('/vouchers/generate',           [Admin\VoucherController::class, 'generate'])->name('vouchers.generate');
    Route::patch('/vouchers/{id}/approve',      [Admin\VoucherController::class, 'approve'])->name('vouchers.approve');
    Route::delete('/vouchers/{id}',             [Admin\VoucherController::class, 'destroy'])->name('vouchers.destroy');
});
