<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware(['auth', 'role'])->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/transaksi', [TransactionController::class, 'index'])->name('transactions.index');

    Route::middleware('role:staf')->group(function () {
        Route::get('/transaksi/{type}/baru', [TransactionController::class, 'create'])
            ->whereIn('type', ['masuk', 'keluar'])->name('transactions.create');
        Route::post('/transaksi', [TransactionController::class, 'store'])->name('transactions.store');
    });

    Route::middleware('role:manajer')->group(function () {
        Route::post('/transaksi/{transaction}/setujui', [TransactionController::class, 'approve'])->name('transactions.approve');
        Route::post('/transaksi/{transaction}/tolak', [TransactionController::class, 'reject'])->name('transactions.reject');
    });

    Route::get('/log', LogController::class)->middleware('role:manajer,admin')->name('logs');

    Route::middleware('role:admin')->group(function () {
        Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
        Route::get('/pengguna/terhapus', [UserController::class, 'trashed'])->name('users.trashed');
        Route::get('/pengguna/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('users.update');
        Route::post('/pengguna/{user}/status', [UserController::class, 'toggle'])->name('users.toggle');
        Route::post('/pengguna/{user}/password', [UserController::class, 'resetPassword'])->name('users.password');
        Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::post('/pengguna/{id}/pulihkan', [UserController::class, 'restore'])->name('users.restore');
    });
});
