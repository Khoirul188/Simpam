<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\MesinController;
use App\Http\Controllers\TeknisiController;
use App\Http\Controllers\JadwalPerawatanController;
use App\Http\Controllers\LaporanKerusakanController;
use App\Http\Controllers\RiwayatPerbaikanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Route modul ditambahkan di sini pada tahap 5 sampai 9.
    Route::resource('kategori', KategoriController::class);
    Route::resource('mesin', MesinController::class);
    Route::resource('teknisi', TeknisiController::class);
    Route::patch('jadwal-perawatan/{jadwal}/status', [JadwalPerawatanController::class, 'updateStatus'])
        ->name('jadwal-perawatan.status');
    Route::resource('jadwal-perawatan', JadwalPerawatanController::class)
        ->parameters(['jadwal-perawatan' => 'jadwal']);
    Route::resource('laporan-kerusakan', LaporanKerusakanController::class)
        ->parameters(['laporan-kerusakan' => 'laporan']);
    Route::resource('riwayat-perbaikan', RiwayatPerbaikanController::class)
        ->parameters(['riwayat-perbaikan' => 'riwayat']);
    Route::resource('pengguna', UserController::class)->except('show')
        ->parameters(['pengguna' => 'pengguna']);
});