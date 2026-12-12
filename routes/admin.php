<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductGalleryController;
use App\Http\Controllers\Admin\ReturnController as AdminReturnController;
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
        | بخش‌های محافظت‌شده پنل مدیریت
        |--------------------------------------------------------------------------
        */

        Route::middleware([
            'auth:admin',
            'account.active',
            'admin.member',
        ])->group(function () {

            /*
            | داشبورد
            */

            Route::get('/', AdminDashboardController::class)
                ->name('dashboard');

            /*
            |--------------------------------------------------------------------------
            | مدیریت مشتریان
            |--------------------------------------------------------------------------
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
            |--------------------------------------------------------------------------
            | مدیریت سفارش‌ها
            |--------------------------------------------------------------------------
            */

            Route::get('/orders', [
                OrderController::class,
                'index',
            ])
                ->name('orders.index')
                ->middleware('permission:orders.view');

            Route::get('/orders/{order}', [
                OrderController::class,
                'show',
            ])
                ->name('orders.show')
                ->middleware('permission:orders.view');

            Route::patch('/orders/{order}/confirm', [
                OrderController::class,
                'confirm',
            ])
                ->name('orders.confirm')
                ->middleware('permission:orders.process');

            Route::patch('/orders/{order}/process', [
                OrderController::class,
                'process',
            ])
                ->name('orders.process')
                ->middleware('permission:orders.process');

            Route::post('/orders/{order}/ship', [
                OrderController::class,
                'ship',
            ])
                ->name('orders.ship')
                ->middleware('permission:orders.process');

            Route::patch('/orders/{order}/deliver', [
                OrderController::class,
                'deliver',
            ])
                ->name('orders.deliver')
                ->middleware('permission:orders.process');

            Route::post('/orders/{order}/cancel', [
                OrderController::class,
                'cancel',
            ])
                ->name('orders.cancel')
                ->middleware('permission:orders.cancel');

            /*
            |--------------------------------------------------------------------------
            | مدیریت مرجوعی کالا
            |--------------------------------------------------------------------------
            */

            // فهرست درخواست‌های مرجوعی
            Route::get('/returns', [
                AdminReturnController::class,
                'index',
            ])
                ->name('returns.index')
                ->middleware('permission:returns.manage');

            // جزئیات درخواست مرجوعی
            Route::get('/returns/{orderReturn}', [
                AdminReturnController::class,
                'show',
            ])
                ->whereNumber('orderReturn')
                ->name('returns.show')
                ->middleware('permission:returns.manage');

            // تأیید درخواست مرجوعی
            Route::patch('/returns/{orderReturn}/approve', [
                AdminReturnController::class,
                'approve',
            ])
                ->whereNumber('orderReturn')
                ->name('returns.approve')
                ->middleware('permission:returns.manage');

            // رد درخواست مرجوعی
            Route::patch('/returns/{orderReturn}/reject', [
                AdminReturnController::class,
                'reject',
            ])
                ->whereNumber('orderReturn')
                ->name('returns.reject')
                ->middleware('permission:returns.manage');

            // دریافت و بررسی کالای مرجوعی
            Route::patch('/returns/{orderReturn}/receive', [
                AdminReturnController::class,
                'receive',
            ])
                ->whereNumber('orderReturn')
                ->name('returns.receive')
                ->middleware('permission:returns.manage');

            /*
            |--------------------------------------------------------------------------
            | مدیریت محصولات
            |--------------------------------------------------------------------------
            */

            Route::resource('products', ProductController::class)
                ->middleware('permission:catalog.manage');

            /*
            |--------------------------------------------------------------------------
            | مدیریت گالری تصاویر محصولات
            |--------------------------------------------------------------------------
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
            |--------------------------------------------------------------------------
            | مدیریت انبار
            |--------------------------------------------------------------------------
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
            |--------------------------------------------------------------------------
            | خروج مدیر
            |--------------------------------------------------------------------------
            */

            Route::post('/logout', [
                AdminAuthController::class,
                'logout',
            ])->name('logout');

        });
    });

