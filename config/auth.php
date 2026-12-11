<?php

use App\Models\Admin;
use App\Models\Customer;
use App\Models\User;

return [

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'customer'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    'guards' => [
        // برای سازگاری موقت با کدهای قدیمی که هنوز User استفاده می‌کنند.
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        // ورود مشتری‌ها از جدول customers
        'customer' => [
            'driver' => 'session',
            'provider' => 'customers',
        ],

        // ورود مدیرها از جدول admins
        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', User::class),
        ],

        'customers' => [
            'driver' => 'eloquent',
            'model' => Customer::class,
        ],

        'admins' => [
            'driver' => 'eloquent',
            'model' => Admin::class,
        ],
    ],

    'passwords' => [
        // این broker فعلاً برای سازگاری با تنظیمات قبلی حفظ شده است.
        'users' => [
            'provider' => 'users',
            'table' => env(
                'AUTH_PASSWORD_RESET_TOKEN_TABLE',
                'password_reset_tokens'
            ),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
