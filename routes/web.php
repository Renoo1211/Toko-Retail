<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// halaman utama langsung ke login
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// protect halaman products supaya tidak bisa diakses tanpa login
Route::middleware('auth')->group(function () {
    // harus di atas resource supaya 'pdf' tidak dianggap sebagai id produk
    Route::get('/products/pdf', [ProductController::class, 'exportPdf'])->name('products.pdf');
    Route::resource('products', ProductController::class);
    Route::get('/transactions', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/history', [TransactionController::class, 'history'])->name('history.index');
});
