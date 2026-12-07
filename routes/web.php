<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('products.index');
});

// Hanya untuk yang BELUM login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

// Hanya untuk yang SUDAH login
Route::middleware('auth')->group(function () {
    Route::get('/products/download-pdf', [ProductController::class, 'exportPdf'])->name('products.pdf');
    Route::resource('products', ProductController::class);

    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});