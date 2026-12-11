<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductGalleryController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {
        /*
        |--------------------------------------------------------------------------
        | ورود مدیر
        |--------------------------------------------------------------------------
        */

        Route::get('/login', [
            AdminAuthController::class,
            'showMobileForm',
        ])->name('login');

        Route::post('/login/otp', [
            AdminAuthController::class,
            'requestOtp',
        ])->name('login.otp.request');

        Route::get('/login/otp', [
            AdminAuthController::class,
            'showOtpForm',
        ])->name('login.otp');

        Route::post('/login/otp/verify', [
            AdminAuthController::class,
            'verifyOtp',
        ])->name('login.otp.verify');

        Route::get('/login/password', [
            AdminAuthController::class,
            'showPasswordForm',
        ])->name('login.password');

        Route::post('/login/password', [
            AdminAuthController::class,
            'passwordLogin',
        ])->name('login.password.submit');

        /*
        |--------------------------------------------------------------------------
        | بخش‌های محافظت‌شدهٔ پنل مدیریت
        |--------------------------------------------------------------------------
        */

        Route::middleware([
            'auth:admin',
            'account.active',
            'admin.member',
        ])->group(function () {
            Route::get('/', AdminDashboardController::class)
                ->name('dashboard');

            /*
            | مدیریت مشتریان
            */

            Route::get('/customers', [
                CustomerController::class,
                'index',
            ])
                ->name('customers.index')
                ->middleware('permission:users.manage');

            Route::patch('/customers/{customer}/status', [
                CustomerController::class,
                'updateStatus',
            ])
                ->name('customers.status')
                ->middleware('permission:users.manage');

            /*
            | مدیریت محصولات
            */

            Route::resource('products', ProductController::class)
                ->middleware('permission:catalog.manage');

            /*
            | مدیریت گالری تصاویر محصولات
            */

            Route::post(
                'products/{product}/gallery',
                [ProductGalleryController::class, 'store']
            )
                ->name('products.gallery.store')
                ->middleware('permission:catalog.manage');

            Route::delete(
                'products/{product}/gallery/{image}',
                [ProductGalleryController::class, 'destroy']
            )
                ->name('products.gallery.destroy')
                ->middleware('permission:catalog.manage');

            Route::patch(
                'products/{product}/gallery/{image}/primary',
                [ProductGalleryController::class, 'makePrimary']
            )
                ->name('products.gallery.primary')
                ->middleware('permission:catalog.manage');

            Route::patch(
                'products/{product}/gallery/{image}/move',
                [ProductGalleryController::class, 'move']
            )
                ->name('products.gallery.move')
                ->middleware('permission:catalog.manage');

            /*
            | مدیریت انبار
            */

            Route::get('/inventory', [
                InventoryController::class,
                'index',
            ])
                ->name('inventory.index')
                ->middleware('permission:inventory.manage');

            Route::post('/inventory/{product}/receive', [
                InventoryController::class,
                'receive',
            ])
                ->name('inventory.receive')
                ->middleware('permission:inventory.manage');

            Route::post('/inventory/{product}/issue', [
                InventoryController::class,
                'issue',
            ])
                ->name('inventory.issue')
                ->middleware('permission:inventory.manage');

            /*
            | خروج مدیر
            */

            Route::post('/logout', [
                AdminAuthController::class,
                'logout',
            ])->name('logout');
        });
    });
    