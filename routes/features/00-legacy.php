<?php

// Rute lama Kategori dan Kursus (dari tahap awal).
// File ini DIHAPUS pada Tahap 2, saat versi pengajar yang baru menggantikannya.

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;

Route::resource('categories', CategoryController::class)->except('show');
Route::resource('courses', CourseController::class)->except('show');
