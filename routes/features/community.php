<?php

use App\Http\Controllers\CertificateVerifyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StreamController;
use App\Http\Controllers\Student\BadgeController;
use App\Http\Controllers\Student\CertificateController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

// ---------- Pengumuman & diskusi kelas (pengajar dan siswa memakai controller yang sama) ----------
foreach (['instructor' => ['pengajar', 'instructor'], 'student' => ['siswa', 'student']] as $name => [$prefix, $role]) {
    Route::middleware(['auth', EnsureRole::class . ':' . $role])
        ->prefix($prefix)
        ->name($name . '.')
        ->group(function () {
            Route::get('classrooms/{classroom}/stream', [StreamController::class, 'index'])->name('classrooms.stream');
            Route::post('classrooms/{classroom}/stream', [StreamController::class, 'store'])->name('classrooms.stream.store');
            Route::post('classrooms/{classroom}/stream/{discussion}/comments', [StreamController::class, 'comment'])
                ->name('classrooms.stream.comment');
            Route::delete('classrooms/{classroom}/stream/{discussion}', [StreamController::class, 'destroy'])
                ->name('classrooms.stream.destroy');
        });
}

// ---------- Siswa: badge dan sertifikat ----------
Route::middleware(['auth', EnsureRole::class . ':student'])
    ->prefix('siswa')
    ->name('student.')
    ->group(function () {
        Route::get('badges', [BadgeController::class, 'index'])->name('badges.index');
        Route::get('certificates', [CertificateController::class, 'index'])->name('certificates.index');
        Route::get('certificates/{certificate}', [CertificateController::class, 'show'])->name('certificates.show');
    });

// ---------- Verifikasi sertifikat (publik) ----------
Route::get('sertifikat/{code}', [CertificateVerifyController::class, 'show'])->name('certificates.verify');

// ---------- Profil (semua pengguna) ----------
Route::middleware('auth')->group(function () {
    Route::get('profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profil/password', [ProfileController::class, 'password'])->name('profile.password');
    Route::get('profil/avatar/{user}', [ProfileController::class, 'avatar'])->name('profile.avatar');
});
