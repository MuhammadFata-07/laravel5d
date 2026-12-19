<?php

use App\Http\Controllers\Instructor\ClassroomController as InstructorClassroomController;
use App\Http\Controllers\Student\ClassroomController as StudentClassroomController;
use App\Http\Controllers\Student\ModuleController as StudentModuleController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

// ---------- Pengajar ----------
Route::middleware(['auth', EnsureRole::class . ':instructor'])
    ->prefix('pengajar')
    ->name('instructor.')
    ->group(function () {
        Route::resource('classrooms', InstructorClassroomController::class);
        Route::post('classrooms/{classroom}/code', [InstructorClassroomController::class, 'regenerateCode'])
            ->name('classrooms.code');
        Route::delete('classrooms/{classroom}/students/{user}', [InstructorClassroomController::class, 'removeStudent'])
            ->name('classrooms.students.destroy');
    });

// ---------- Siswa ----------
Route::middleware(['auth', EnsureRole::class . ':student'])
    ->prefix('siswa')
    ->name('student.')
    ->group(function () {
        Route::get('classrooms', [StudentClassroomController::class, 'index'])->name('classrooms.index');
        Route::post('classrooms/join', [StudentClassroomController::class, 'join'])->name('classrooms.join');
        Route::get('classrooms/{classroom}', [StudentClassroomController::class, 'show'])->name('classrooms.show');
        Route::delete('classrooms/{classroom}', [StudentClassroomController::class, 'leave'])->name('classrooms.leave');

        Route::get('classrooms/{classroom}/modules/{module}', [StudentModuleController::class, 'show'])
            ->name('classrooms.modules.show');
        Route::post('classrooms/{classroom}/modules/{module}/toggle', [StudentModuleController::class, 'toggle'])
            ->name('classrooms.modules.toggle');
    });
