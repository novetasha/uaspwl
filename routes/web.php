<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProyekController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\PekerjaanController;
use App\Http\Controllers\PicController; // <-- TAMBAHKAN INI

// Halaman Login dari Fortify
Route::get('/', function () {
    return redirect('/login');
});

// DIAKSES SEMUA USER (LOGIN)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// ADMIN CRUD Proyek, Pekerjaan, & Kelola PIC
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Route Resource untuk Proyek
    Route::resource('proyek', ProyekController::class);
    
    // Route untuk Pekerjaan
    Route::post('/pekerjaan', [PekerjaanController::class, 'store'])->name('pekerjaan.store');
    Route::put('/pekerjaan/{id}/toggle', [PekerjaanController::class, 'toggle'])->name('pekerjaan.toggle');

    // Route Resource untuk Kelola PIC (TAMBAHKAN INI)
    Route::resource('pic', PicController::class);
});

// KHUSUS OWNER Rekap & Cetak
Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/rekap', [RekapController::class, 'index'])->name('rekap.index');
});

// KHUSUS PIC Lihat Proyek Sendiri
Route::middleware(['auth', 'role:pic'])->group(function () {
    Route::get('/proyek-saya', [ProyekController::class, 'indexPic'])->name('pic.proyek');
    Route::get('/proyek-saya/{id}', [ProyekController::class, 'showPic'])->name('pic.proyek.show');
});