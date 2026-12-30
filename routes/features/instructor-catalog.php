<?php

use App\Http\Controllers\Instructor\CategoryController;
use App\Http\Controllers\Instructor\CourseController;
use App\Http\Controllers\Instructor\ModuleController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', EnsureRole::class . ':instructor'])
    ->prefix('pengajar')
    ->name('instructor.')
    ->group(function () {
        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('courses', CourseController::class);
        Route::resource('courses.modules', ModuleController::class)->except(['index', 'show'])->scoped();
    });
