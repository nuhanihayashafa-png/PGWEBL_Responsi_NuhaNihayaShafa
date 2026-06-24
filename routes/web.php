<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\PetaController;
use App\Http\Controllers\TabelController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengepulController;
use App\Http\Controllers\PasarController;
use App\Http\Controllers\LahanController;
use App\Http\Controllers\JalanController;

// Halaman Publik (Bisa diakses tanpa login)
Route::view('/', 'landing')->name('landing');
Route::redirect('/beranda', '/')->name('beranda'); // Backward compatibility
Route::get('/tabel', [TabelController::class, 'index'])->name('tabel');
// Gaming demo removed

// Halaman Peta & CRUD (Wajib Login, kalau belum login otomatis dilempar ke halaman /login)
Route::middleware(['auth'])->group(function () {
    Route::get('/peta', [PetaController::class, 'index'])->name('peta');

    Route::post('/pengepul', [PengepulController::class, 'store'])->name('pengepul.store');
    Route::delete('/pengepul/{id}', [PengepulController::class, 'destroy'])->name('pengepul.destroy');

    Route::post('/pasar', [PasarController::class, 'store'])->name('pasar.store');
    Route::delete('/pasar/{id}', [PasarController::class, 'destroy'])->name('pasar.destroy');

    Route::post('/lahan', [LahanController::class, 'store'])->name('lahan.store');
    Route::delete('/lahan/{id}', [LahanController::class, 'destroy'])->name('lahan.destroy');

    Route::post('/jalan', [JalanController::class, 'store'])->name('jalan.store');
    Route::delete('/jalan/{id}', [JalanController::class, 'destroy'])->name('jalan.destroy');
    Route::put('/pengepul/{id}', [PengepulController::class, 'update'])->name('pengepul.update');

    Route::put('/pasar/{id}',    [PasarController::class,   'update'])->name('pasar.update');
    Route::put('/lahan/{id}',    [LahanController::class,   'update'])->name('lahan.update');
    Route::put('/jalan/{id}',    [JalanController::class,   'update'])->name('jalan.update');

    });

// Dashboard bawaan auth
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
require __DIR__.'/auth.php';
