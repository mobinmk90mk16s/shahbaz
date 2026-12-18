<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminManagementController;
use App\Http\Controllers\Admin\AdminPermissionController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductGalleryController;
use App\Http\Controllers\Admin\ReturnController as AdminReturnController;
use App\Http\Controllers\Admin\StoreSettingsController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/login', [AdminAuthController::class, 'showMobileForm'])
            ->name('login');

        Route::post('/login/otp', [AdminAuthController::class, 'requestOtp'])
            ->name('login.otp.request');

        Route::get('/login/otp', [AdminAuthController::class, 'showOtpForm'])
            ->name('login.otp');

        Route::post('/login/otp/verify', [AdminAuthController::class, 'verifyOtp'])
            ->name('login.otp.verify');

        Route::get('/login/password', [AdminAuthController::class, 'showPasswordForm'])
            ->name('login.password');

        Route::post('/login/password', [AdminAuthController::class, 'passwordLogin'])
            ->name('login.password.submit');

        Route::middleware([
            'auth:admin',
            'account.active',
            'admin.member',
        ])->group(function (): void {
            Route::get('/', AdminDashboardController::class)
                ->name('dashboard')
                ->middleware('permission:dashboard.view');

            Route::get('/settings', [StoreSettingsController::class, 'index'])
                ->name('settings.index')
                ->middleware('permission:settings.manage');

            Route::put('/settings', [StoreSettingsController::class, 'update'])
                ->name('settings.update')
                ->middleware('permission:settings.manage');

            Route::get('/admins', [AdminManagementController::class, 'index'])
                ->name('admins.index')
                ->middleware('permission:admins.manage');

            Route::post('/admins', [AdminManagementController::class, 'store'])
                ->name('admins.store')
                ->middleware('permission:admins.manage');

            Route::patch('/admins/{admin}', [AdminManagementController::class, 'update'])
                ->name('admins.update')
                ->middleware('permission:admins.manage');

            Route::patch('/admins/{admin}/status', [
                AdminManagementController::class,
                'updateStatus',
            ])->name('admins.status')
                ->middleware('permission:admins.manage');

            Route::get('/admins/{admin}/permissions', [
                AdminPermissionController::class,
                'edit',
            ])->name('admins.permissions.edit')
                ->middleware('permission:admins.manage');

            Route::put('/admins/{admin}/permissions', [
                AdminPermissionController::class,
                'update',
            ])->name('admins.permissions.update')
                ->middleware('permission:admins.manage');

            Route::get('/customers', [CustomerController::class, 'index'])
                ->name('customers.index')
                ->middleware('permission:users.manage');

            Route::patch('/customers/{customer}/status', [
                CustomerController::class,
                'updateStatus',
            ])->name('customers.status')
                ->middleware('permission:users.manage');

            Route::get('/orders', [OrderController::class, 'index'])
                ->name('orders.index')
                ->middleware('permission:orders.view');

            Route::get('/orders/{order}', [OrderController::class, 'show'])
                ->name('orders.show')
                ->middleware('permission:orders.view');

            Route::patch('/orders/{order}/confirm', [OrderController::class, 'confirm'])
                ->name('orders.confirm')
                ->middleware('permission:orders.process');

            Route::patch('/orders/{order}/process', [OrderController::class, 'process'])
                ->name('orders.process')
                ->middleware('permission:orders.process');

            Route::post('/orders/{order}/ship', [OrderController::class, 'ship'])
                ->name('orders.ship')
                ->middleware('permission:orders.process');

            Route::patch('/orders/{order}/deliver', [OrderController::class, 'deliver'])
                ->name('orders.deliver')
                ->middleware('permission:orders.process');

            Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])
                ->name('orders.cancel')
                ->middleware('permission:orders.cancel');

            Route::get('/returns', [AdminReturnController::class, 'index'])
                ->name('returns.index')
                ->middleware('permission:returns.manage');

            Route::get('/returns/{orderReturn}', [
                AdminReturnController::class,
                'show',
            ])->whereNumber('orderReturn')
                ->name('returns.show')
                ->middleware('permission:returns.manage');

            Route::patch('/returns/{orderReturn}/approve', [
                AdminReturnController::class,
                'approve',
            ])->whereNumber('orderReturn')
                ->name('returns.approve')
                ->middleware('permission:returns.manage');

            Route::patch('/returns/{orderReturn}/reject', [
                AdminReturnController::class,
                'reject',
            ])->whereNumber('orderReturn')
                ->name('returns.reject')
                ->middleware('permission:returns.manage');

            Route::patch('/returns/{orderReturn}/receive', [
                AdminReturnController::class,
                'receive',
            ])->whereNumber('orderReturn')
                ->name('returns.receive')
                ->middleware('permission:returns.manage');

            Route::get('/coupons', [CouponController::class, 'index'])
                ->name('coupons.index')
                ->middleware('permission:coupons.manage');

            Route::get('/coupons/create', [CouponController::class, 'create'])
                ->name('coupons.create')
                ->middleware('permission:coupons.manage');

            Route::post('/coupons', [CouponController::class, 'store'])
                ->name('coupons.store')
                ->middleware('permission:coupons.manage');

            Route::get('/coupons/{coupon}/edit', [CouponController::class, 'edit'])
                ->whereNumber('coupon')
                ->name('coupons.edit')
                ->middleware('permission:coupons.manage');

            Route::put('/coupons/{coupon}', [CouponController::class, 'update'])
                ->whereNumber('coupon')
                ->name('coupons.update')
                ->middleware('permission:coupons.manage');

            Route::patch('/coupons/{coupon}/status', [
                CouponController::class,
                'toggleStatus',
            ])->whereNumber('coupon')
                ->name('coupons.status')
                ->middleware('permission:coupons.manage');

            Route::resource('products', ProductController::class)
                ->middleware('permission:catalog.manage');

            Route::post('products/{product}/gallery', [
                ProductGalleryController::class,
                'store',
            ])->name('products.gallery.store')
                ->middleware('permission:catalog.manage');

            Route::delete('products/{product}/gallery/{image}', [
                ProductGalleryController::class,
                'destroy',
            ])->name('products.gallery.destroy')
                ->middleware('permission:catalog.manage');

            Route::patch('products/{product}/gallery/{image}/primary', [
                ProductGalleryController::class,
                'makePrimary',
            ])->name('products.gallery.primary')
                ->middleware('permission:catalog.manage');

            Route::patch('products/{product}/gallery/{image}/move', [
                ProductGalleryController::class,
                'move',
            ])->name('products.gallery.move')
                ->middleware('permission:catalog.manage');

            Route::resource('banners', BannerController::class)
                ->except(['show'])
                ->middleware('permission:banners.manage');

            Route::patch('/banners/{banner}/status', [
                BannerController::class,
                'toggleStatus',
            ])->name('banners.status')
                ->middleware('permission:banners.manage');

            Route::get('/inventory', [InventoryController::class, 'index'])
                ->name('inventory.index')
                ->middleware('permission:inventory.manage');

            Route::post('/inventory/{product}/receive', [
                InventoryController::class,
                'receive',
            ])->name('inventory.receive')
                ->middleware('permission:inventory.manage');

            Route::post('/inventory/{product}/issue', [
                InventoryController::class,
                'issue',
            ])->name('inventory.issue')
                ->middleware('permission:inventory.manage');

            Route::post('/logout', [AdminAuthController::class, 'logout'])
                ->name('logout');
        });
    });