<?php

use App\Http\Controllers\ReportController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', EnsureRole::class . ':student'])->group(function () {
    Route::get('siswa/certificates/{certificate}/pdf', [ReportController::class, 'certificate'])
        ->name('student.certificates.pdf');
    Route::get('siswa/classrooms/{classroom}/grades/pdf', [ReportController::class, 'studentReport'])
        ->name('student.classrooms.grades.pdf');
});

Route::middleware(['auth', EnsureRole::class . ':instructor'])
    ->get('pengajar/classrooms/{classroom}/grades/pdf', [ReportController::class, 'classGrades'])
    ->name('instructor.classrooms.grades.pdf');