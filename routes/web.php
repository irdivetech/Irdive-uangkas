<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KasPaymentController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;

// ── Auth ──────────────────────────────────────────────────────────────────────
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    // ── Dashboard ─────────────────────────────────────────────────────────────────
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ── Transactions ──────────────────────────────────────────────────────────────
    Route::get('/transactions',              [TransactionController::class, 'index'])->name('transactions.index');

    // ── Kas & Periode ───────────────────────────────────────────────────────────────
    Route::prefix('kas')->name('kas.')->group(function () {
        Route::get('/',          [KasPaymentController::class, 'index'])->name('index');
        Route::post('/',         [KasPaymentController::class, 'storePeriod'])->name('storePeriod');
        Route::delete('/{period}/destroy', [KasPaymentController::class, 'destroyPeriod'])->name('destroyPeriod');

        Route::get('/{period}',  [KasPaymentController::class, 'show'])->name('show');
        Route::post('/payment',  [KasPaymentController::class, 'store'])->name('store');
    });

    // ── Pengguna & Kategori (Master Data) ──────────────────────────────────────────
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
    });
});
