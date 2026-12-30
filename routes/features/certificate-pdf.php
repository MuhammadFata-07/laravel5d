<?php

use App\Http\Controllers\ReportController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', EnsureRole::class . ':student'])
    ->get('siswa/certificates/{certificate}/pdf', [ReportController::class, 'certificate'])
    ->name('student.certificates.pdf');