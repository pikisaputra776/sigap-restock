<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/barang', [\App\Http\Controllers\ProductController::class, 'index'])->name('products.index');
});

Route::middleware(['auth', 'verified', 'role:admin,kepala_gudang'])->group(function () {
    Route::get('/barang/{product}/ubah', [\App\Http\Controllers\ProductController::class, 'edit'])->name('products.edit');
    Route::put('/barang/{product}', [\App\Http\Controllers\ProductController::class, 'update'])->name('products.update');
});
