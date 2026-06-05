<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Halaman Utama: Daftar Produk (Memerlukan Login)
Route::middleware('auth')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('home');
    
    // CRUD Produk - Hanya untuk Admin
    Route::middleware('admin')->group(function () {
        Route::get('/tambah-produk', [ProductController::class, 'create'])->name('products.create');
        Route::post('/tambah-produk', [ProductController::class, 'store'])->name('products.store');
        Route::get('/edit-produk/{id}', [ProductController::class, 'edit'])->name('products.edit');
        Route::post('/update-produk/{id}', [ProductController::class, 'update'])->name('products.update');
        Route::get('/delete-produk/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
    });

    // Profile Routes (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Dashboard Breeze
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// GET Logout
Route::get('/logout', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout.get');

require __DIR__.'/auth.php';
