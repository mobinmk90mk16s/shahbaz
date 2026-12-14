<?php

namespace App\Providers;

use App\Contracts\SmsGateway;
use App\Services\Cart\GuestIdentity;
use App\Services\Sms\HttpSmsGateway;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(GuestIdentity::class);
        $this->app->bind(SmsGateway::class, HttpSmsGateway::class);
    }

    public function boot(): void
    {
        RateLimiter::for(
            'otp-send',
            fn (Request $request) => Limit::perMinute(3)->by($request->ip())
        );

        RateLimiter::for(
            'otp-verify',
            fn (Request $request) => Limit::perMinute(6)->by($request->ip())
        );

        View::composer('layouts.storefront', function ($view): void {
            $view->with([
                'cartCount' => app(
                    \App\Services\Cart\CartService::class
                )->quantity(),
                'wishlistCount' => app(
                    \App\Services\Wishlist\WishlistService::class
                )->count(),
            ]);
        });
    }
}
