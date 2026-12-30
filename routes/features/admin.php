<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ReportController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

// ---------- Admin ----------
Route::middleware(['auth', EnsureRole::class . ':admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('users', UserController::class)->except('show');
        Route::get('laporan/pengguna', [ReportController::class, 'users'])->name('reports.users');
        Route::get('laporan/ringkasan', [ReportController::class, 'summary'])->name('reports.summary');
    });

// ---------- Laporan PDF pengajar dan siswa ----------
Route::middleware(['auth', EnsureRole::class . ':instructor'])
    ->get('pengajar/classrooms/{classroom}/grades/pdf', [ReportController::class, 'classGrades'])
    ->name('instructor.classrooms.grades.pdf');

Route::middleware(['auth', EnsureRole::class . ':student'])->prefix('siswa')->name('student.')->group(function () {
    Route::get('classrooms/{classroom}/grades/pdf', [ReportController::class, 'studentReport'])->name('classrooms.grades.pdf');
    Route::get('certificates/{certificate}/pdf', [ReportController::class, 'certificate'])->name('certificates.pdf');
});
