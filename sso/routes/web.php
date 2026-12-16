<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;

use App\Http\Controllers\AdminController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.post');

// Registration
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'processRegister'])->name('register.post');

// Password Reset
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request')->middleware('guest');
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email')->middleware('guest');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset')->middleware('guest');
Route::post('/reset-password', [AuthController::class, 'processResetPassword'])->name('password.update')->middleware('guest');
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard')->middleware('auth');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/sso-logout', [AuthController::class, 'ssoLogout'])->name('sso.logout');

Route::get('/redirect/{app_id}', [AuthController::class, 'redirectApp'])->name('sso.redirect')->middleware('auth');

// Admin Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::post('/admin/users/update', [AdminController::class, 'toggleAccess'])->name('admin.users.update');
    Route::put('/admin/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.edit');
    Route::delete('/admin/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
    Route::post('/admin/applications', [AdminController::class, 'storeApplication'])->name('admin.applications.store');
    Route::put('/admin/applications/{application}', [AdminController::class, 'updateApplication'])->name('admin.applications.update');
    Route::delete('/admin/applications/{application}', [AdminController::class, 'destroyApplication'])->name('admin.applications.destroy');
});
