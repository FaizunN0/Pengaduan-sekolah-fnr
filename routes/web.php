<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\UserController; // <--- Pastikan ini di-import

Route::get('/', [AuthController::class, 'showLogin'])->name('login');

Route::middleware(['guest'])->group(function () {
    Route::post('/', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {

    // === GROUP ADMIN ===
    Route::middleware(['user-access:admin'])->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

        // Pengaduan & Feedback
        Route::get('/admin/pengaduan/{id}', [AdminController::class, 'show'])->name('admin.show');
        Route::put('/admin/pengaduan/{id}', [AdminController::class, 'update'])->name('admin.update');
        Route::post('/admin/feedback', [AdminController::class, 'storeFeedback'])->name('admin.feedback.store');

        // Kategori
        Route::get('/admin/kategori', [KategoriController::class, 'index'])->name('admin.kategori.index');
        Route::post('/admin/kategori', [KategoriController::class, 'store'])->name('admin.kategori.store');
        Route::delete('/admin/kategori/{id}', [KategoriController::class, 'destroy'])->name('admin.kategori.destroy');

        // === MANAJEMEN USER (BARU) ===
        // Route ini otomatis membuat index, store, update, destroy
        Route::resource('/admin/users', UserController::class);
    });

    // === GROUP SISWA ===
    Route::middleware(['user-access:siswa'])->group(function () {
        Route::get('/siswa/dashboard', [SiswaController::class, 'index'])->name('siswa.dashboard');
        Route::post('/siswa/pengaduan', [SiswaController::class, 'store'])->name('siswa.store');
        Route::get('/siswa/pengaduan/{id}', [SiswaController::class, 'show'])->name('siswa.show');
    });
});
