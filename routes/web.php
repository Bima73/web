<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Transactions
    Route::get('/transaksi', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transaksi', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transaksi/riwayat', [TransactionController::class, 'history'])->name('transactions.history');

    // Products
    Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
    Route::post('/produk', [ProductController::class, 'store'])->name('products.store');
    Route::put('/produk/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/produk/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::get('/api/products', [ProductController::class, 'getProducts'])->name('products.api');

    // Reports
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');

    // Settings
    Route::get('/pengaturan', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/pengaturan', [SettingController::class, 'update'])->name('settings.update');
    Route::post('/pengaturan/karyawan', [SettingController::class, 'addEmployee'])->name('settings.addEmployee');
    Route::delete('/pengaturan/karyawan/{user}', [SettingController::class, 'deleteEmployee'])->name('settings.deleteEmployee');
});
