<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\MesinController;
use App\Http\Controllers\TeknisiController;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::view('/dashboard', 'dashboard')->name('dashboard');

    // Route modul ditambahkan di sini pada tahap 5 sampai 9.
    Route::resource('kategori', KategoriController::class);
    Route::resource('mesin', MesinController::class);
    Route::resource('teknisi', TeknisiController::class);
});