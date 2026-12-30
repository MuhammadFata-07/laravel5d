<?php

use App\Http\Controllers\Instructor\AnalyticsController;
use App\Http\Controllers\Instructor\GradeController as InstructorGradeController;
use App\Http\Controllers\Student\GradeController as StudentGradeController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', EnsureRole::class . ':instructor'])
    ->prefix('pengajar')
    ->name('instructor.')
    ->group(function () {
        Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
        Route::get('classrooms/{classroom}/grades', [InstructorGradeController::class, 'index'])->name('classrooms.grades');
        Route::get('classrooms/{classroom}/grades/export', [InstructorGradeController::class, 'export'])->name('classrooms.grades.export');
    });

Route::middleware(['auth', EnsureRole::class . ':student'])
    ->prefix('siswa')
    ->name('student.')
    ->group(function () {
        Route::get('classrooms/{classroom}/grades', [StudentGradeController::class, 'index'])->name('classrooms.grades');
    });
