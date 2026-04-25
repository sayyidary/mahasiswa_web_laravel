<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::prefix('mahasiswa')->name('mahasiswa.')->group(function () {

    Route::get('/', [MahasiswaController::class, 'index'])->name('index');

    Route::get('/tambah', [MahasiswaController::class, 'create'])->name('create');

    Route::post('/tambah', [MahasiswaController::class, 'store'])->name('store');

    Route::get('/tampil', [MahasiswaController::class, 'tampil'])->name('tampil');

    Route::get('/cari', [MahasiswaController::class, 'cariForm'])->name('cari');

    Route::post('/cari', [MahasiswaController::class, 'cari'])->name('search');

    Route::delete('/hapus/{nim}', [MahasiswaController::class, 'hapus'])->name('hapus');

    Route::get('/statistik', [MahasiswaController::class, 'statistik'])->name('statistik');

});

Route::redirect('/', '/mahasiswa');