<?php

use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\PraktikumController;
use App\Http\Controllers\ProdiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute fitur Ruang Kelas
|--------------------------------------------------------------------------
| Setiap file di folder routes/features dimuat otomatis, jadi fitur baru
| cukup menambah file di sana tanpa mengubah file ini lagi.
*/
foreach (glob(__DIR__ . '/features/*.php') as $file) {
    require $file;
}

/*
|--------------------------------------------------------------------------
| Bawaan project dosen (dipertahankan agar tidak ada yang rusak)
|--------------------------------------------------------------------------
*/
Route::view('/tables', 'tables')->name('tables');
Route::view('/edit', 'edit')->name('edit');

Route::resource('periode', PeriodeController::class);
Route::get('/laporan/periode', [PeriodeController::class, 'cetak'])->name('laporan.periode');

Route::resource('prodi', ProdiController::class)->except('show');
Route::get('/laporan/prodi', [ProdiController::class, 'cetak'])->name('laporan.prodi');

Route::resource('praktikum', PraktikumController::class)->except('show');
