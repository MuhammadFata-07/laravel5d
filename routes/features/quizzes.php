<?php

use App\Http\Controllers\Instructor\QuestionController;
use App\Http\Controllers\Instructor\QuizController as InstructorQuizController;
use App\Http\Controllers\Student\QuizController as StudentQuizController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

// ---------- Pengajar ----------
Route::middleware(['auth', EnsureRole::class . ':instructor'])
    ->prefix('pengajar')
    ->name('instructor.')
    ->group(function () {
        Route::resource('quizzes', InstructorQuizController::class);
        Route::resource('quizzes.questions', QuestionController::class)->except(['index', 'show'])->scoped();
    });

// ---------- Siswa ----------
Route::middleware(['auth', EnsureRole::class . ':student'])
    ->prefix('siswa')
    ->name('student.')
    ->group(function () {
        Route::get('classrooms/{classroom}/quizzes', [StudentQuizController::class, 'index'])
            ->name('classrooms.quizzes.index');
        Route::get('classrooms/{classroom}/quizzes/{quiz}', [StudentQuizController::class, 'show'])
            ->name('classrooms.quizzes.show');
        Route::post('classrooms/{classroom}/quizzes/{quiz}', [StudentQuizController::class, 'submit'])
            ->name('classrooms.quizzes.submit');
        Route::get('classrooms/{classroom}/quizzes/{quiz}/attempts/{attempt}', [StudentQuizController::class, 'result'])
            ->name('classrooms.quizzes.result');
    });
