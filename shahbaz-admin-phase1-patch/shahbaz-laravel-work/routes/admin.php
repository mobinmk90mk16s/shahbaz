<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AdminAuthController::class, 'showMobileForm'])->name('login');
    Route::post('/login/otp', [AdminAuthController::class, 'requestOtp'])
        ->middleware('throttle:otp-send')
        ->name('login.otp.request');
    Route::get('/login/otp', [AdminAuthController::class, 'showOtpForm'])->name('login.otp');
    Route::post('/login/otp/verify', [AdminAuthController::class, 'verifyOtp'])
        ->middleware('throttle:otp-verify')
        ->name('login.otp.verify');
    Route::get('/login/password', [AdminAuthController::class, 'showPasswordForm'])->name('login.password');
    Route::post('/login/password', [AdminAuthController::class, 'passwordLogin'])
        ->middleware('throttle:10,1')
        ->name('login.password.submit');

    Route::middleware(['auth', 'account.active', 'admin.member'])->group(function (): void {
        Route::get('/', AdminDashboardController::class)->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    });
});
