<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/sso-login', App\Http\Controllers\SsoController::class)->middleware('throttle:20,1')->name('sso.login');

Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        // Mode SSO_ONLY: langsung ke halaman SSO perusahaan, kecuali ada pesan gagal SSO (hindari loop)
        if (config('gudang.sso_only') && config('gudang.sso_url') && ! session()->has('errors')) {
            return redirect()->away(config('gudang.sso_url'));
        }

        return view('login');
    })->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware(['auth', 'role'])->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/transaksi', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transaksi/export/{format}', [TransactionController::class, 'export'])
        ->whereIn('format', ['pdf', 'excel'])->name('transactions.export');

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

        Route::get('/bahan', [MaterialController::class, 'index'])->name('materials.index');
        Route::get('/bahan/baru', [MaterialController::class, 'create'])->name('materials.create');
        Route::post('/bahan', [MaterialController::class, 'store'])->name('materials.store');
        Route::get('/bahan/terhapus', [MaterialController::class, 'trashed'])->name('materials.trashed');
        Route::get('/bahan/{material}/edit', [MaterialController::class, 'edit'])->name('materials.edit');
        Route::put('/bahan/{material}', [MaterialController::class, 'update'])->name('materials.update');
        Route::delete('/bahan/{material}', [MaterialController::class, 'destroy'])->name('materials.destroy');
        Route::post('/bahan/{id}/pulihkan', [MaterialController::class, 'restore'])->name('materials.restore');
    });
});
