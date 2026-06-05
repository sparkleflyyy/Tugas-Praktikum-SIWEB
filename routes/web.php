<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;

// Rute Login & Autentikasi (Hanya bisa diakses jika belum login/guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Rute Halaman Aplikasi (Memerlukan login/auth)
Route::middleware('auth')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('home');
    Route::get('/tambah-produk', [ProductController::class, 'create'])->name('products.create');
    Route::post('/tambah-produk', [ProductController::class, 'store'])->name('products.store');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    // Route GET logout untuk kemudahan redirect dari tombol logout manual
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout.get');
});
