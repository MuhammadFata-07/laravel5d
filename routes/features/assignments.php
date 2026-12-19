<?php

use App\Http\Controllers\Instructor\AssignmentController as InstructorAssignmentController;
use App\Http\Controllers\Instructor\SubmissionController as InstructorSubmissionController;
use App\Http\Controllers\Student\AssignmentController as StudentAssignmentController;
use App\Http\Controllers\SubmissionFileController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

// ---------- Pengajar ----------
Route::middleware(['auth', EnsureRole::class . ':instructor'])
    ->prefix('pengajar')
    ->name('instructor.')
    ->group(function () {
        Route::resource('classrooms.assignments', InstructorAssignmentController::class)->scoped();
        Route::resource('classrooms.assignments.submissions', InstructorSubmissionController::class)
            ->only(['show', 'update'])
            ->scoped();
    });

// ---------- Siswa ----------
Route::middleware(['auth', EnsureRole::class . ':student'])
    ->prefix('siswa')
    ->name('student.')
    ->group(function () {
        Route::get('classrooms/{classroom}/assignments', [StudentAssignmentController::class, 'index'])
            ->name('classrooms.assignments.index');
        Route::get('classrooms/{classroom}/assignments/{assignment}', [StudentAssignmentController::class, 'show'])
            ->name('classrooms.assignments.show');
        Route::post('classrooms/{classroom}/assignments/{assignment}', [StudentAssignmentController::class, 'submit'])
            ->name('classrooms.assignments.submit');
    });

// ---------- Unduh berkas jawaban (pemilik atau pengajar kelasnya) ----------
Route::get('submissions/{submission}/file', [SubmissionFileController::class, 'download'])
    ->middleware('auth')
    ->name('submissions.download');
