<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\GuestMigrationController;
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| صفحه اصلی
|--------------------------------------------------------------------------
*/

Route::get(
    '/',
    [StorefrontController::class, 'home']
)->name('storefront.home');

/*
|--------------------------------------------------------------------------
| دسته‌بندی محصولات
|--------------------------------------------------------------------------
*/

foreach (['men', 'women', 'kids', 'bags-shoes'] as $categorySlug) {
    Route::get(
        '/' . $categorySlug,
        [StorefrontController::class, 'category']
    )
        ->defaults('slug', $categorySlug)
        ->name('storefront.categories.' . $categorySlug);
}

/*
|--------------------------------------------------------------------------
| صفحه محصول
|--------------------------------------------------------------------------
*/

Route::get(
    '/product/{slug}',
    [StorefrontController::class, 'product']
)
    ->where('slug', '[A-Za-z0-9-]+')
    ->name('storefront.products.show');

/*
|--------------------------------------------------------------------------
| جستجو
|--------------------------------------------------------------------------
*/

Route::get(
    '/search',
    [StorefrontController::class, 'search']
)->name('storefront.search');

Route::get(
    '/search/suggestions',
    [StorefrontController::class, 'suggest']
)
    ->middleware('throttle:60,1')
    ->name('storefront.search.suggest');

/*
|--------------------------------------------------------------------------
| سبد خرید
|--------------------------------------------------------------------------
*/

Route::get(
    '/cart',
    [CartController::class, 'index']
)->name('cart.index');

Route::post(
    '/cart/items',
    [CartController::class, 'store']
)
    ->middleware('throttle:20,1')
    ->name('cart.items.store');

Route::patch(
    '/cart/items/{item}',
    [CartController::class, 'update']
)
    ->middleware('throttle:30,1')
    ->name('cart.items.update');

Route::delete(
    '/cart/items/{item}',
    [CartController::class, 'destroy']
)
    ->middleware('throttle:30,1')
    ->name('cart.items.destroy');

/*
|--------------------------------------------------------------------------
| علاقه‌مندی‌ها
|--------------------------------------------------------------------------
*/

Route::get(
    '/wishlist',
    [WishlistController::class, 'index']
)->name('wishlist.index');

Route::post(
    '/wishlist/{product}',
    [WishlistController::class, 'store']
)
    ->middleware('throttle:30,1')
    ->name('wishlist.store');

Route::delete(
    '/wishlist/{product}',
    [WishlistController::class, 'destroy']
)
    ->middleware('throttle:30,1')
    ->name('wishlist.destroy');

/*
|--------------------------------------------------------------------------
| انتقال اطلاعات مهمان
|--------------------------------------------------------------------------
*/

Route::post(
    '/guest/migrate',
    [GuestMigrationController::class, 'store']
)
    ->middleware('throttle:5,1')
    ->name('guest.migrate');

/*
|--------------------------------------------------------------------------
| حساب کاربری
|--------------------------------------------------------------------------
*/

// صفحه حساب کاربری برای مهمان و مشتری
Route::get(
    '/account',
    [AccountController::class, 'index']
)->name('account.index');

// ذخیره اطلاعات مهمان
Route::post(
    '/account/guest-profile',
    [AccountController::class, 'saveGuestProfile']
)
    ->middleware([
        'guest:customer',
        'throttle:10,1',
    ])
    ->name('account.guest-profile');

/*
|--------------------------------------------------------------------------
| عملیات اختصاصی مشتریان واردشده
|--------------------------------------------------------------------------
*/

Route::middleware('auth:customer')->group(function () {

    /*
    |----------------------------------------------------------------------
    | اطلاعات شخصی
    |----------------------------------------------------------------------
    */

    Route::put(
        '/account/profile',
        [AccountController::class, 'update']
    )->name('account.profile.update');

    /*
    |----------------------------------------------------------------------
    | مدیریت آدرس‌ها
    |----------------------------------------------------------------------
    */

    Route::post(
        '/account/addresses',
        [AccountController::class, 'storeAddress']
    )
        ->middleware('throttle:20,1')
        ->name('account.addresses.store');

    Route::put(
        '/account/addresses/{address}',
        [AccountController::class, 'updateAddress']
    )
        ->middleware('throttle:20,1')
        ->name('account.addresses.update');

    Route::patch(
        '/account/addresses/{address}/default',
        [AccountController::class, 'setDefaultAddress']
    )
        ->name('account.addresses.default');

    Route::delete(
        '/account/addresses/{address}',
        [AccountController::class, 'destroyAddress']
    )
        ->name('account.addresses.destroy');

    /*
    |----------------------------------------------------------------------
    | Checkout
    |----------------------------------------------------------------------
    */

    Route::get(
        '/checkout',
        [CheckoutController::class, 'index']
    )->name('checkout.index');

    Route::post(
        '/checkout',
        [CheckoutController::class, 'store']
    )
        ->middleware('throttle:10,1')
        ->name('checkout.store');

    Route::get(
        '/checkout/review',
        [CheckoutController::class, 'review']
    )->name('checkout.review');

    Route::post(
        '/checkout/place',
        [CheckoutController::class, 'place']
    )
        ->middleware('throttle:10,1')
        ->name('checkout.place');

    Route::get(
        '/checkout/success/{orderNumber}',
        [CheckoutController::class, 'success']
    )
        ->where('orderNumber', '[A-Za-z0-9-]+')
        ->name('checkout.success');

});

