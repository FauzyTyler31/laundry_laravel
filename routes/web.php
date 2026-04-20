<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisServiceController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/', fn() => redirect()->route('dashboard'));

// Authenticated routes
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Customer - Admin & Operator
    Route::middleware(['role:admin,operator'])->group(function () {
        Route::resource('customers', CustomerController::class);
        Route::get('/api/customers/search', [CustomerController::class, 'search'])->name('customers.search');
    });

    // Jenis Service - Admin only
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('jenis-services', JenisServiceController::class);
        Route::resource('users', UserController::class);
        Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    });

    // Transaksi - Admin & Operator
    Route::middleware(['role:admin,operator'])->group(function () {
        Route::resource('transaksis', TransaksiController::class)->except(['edit', 'update']);
        Route::patch('/transaksis/{transaksi}/status', [TransaksiController::class, 'updateStatus'])->name('transaksis.update-status');
        Route::patch('/transaksis/{transaksi}/ambil', [TransaksiController::class, 'ambil'])->name('transaksis.ambil');
        Route::get('/pengambilan', [TransaksiController::class, 'pengambilan'])->name('transaksis.pengambilan');
        Route::get('/transaksis/{transaksi}/print', [TransaksiController::class, 'print'])->name('transaksis.print');
    });

    // Laporan - Pimpinan & Admin
    Route::middleware(['role:pimpinan,admin'])->group(function () {
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    });
});
