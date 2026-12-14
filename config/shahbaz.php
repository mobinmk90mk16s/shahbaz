<?php

return [
    'otp' => [
        'ttl_minutes' => max(
            1,
            min(15, (int) env('OTP_TTL_MINUTES', 5))
        ),

        'max_attempts' => max(
            1,
            min(10, (int) env('OTP_MAX_ATTEMPTS', 5))
        ),

        // Fixed OTP for local development only
        'fixed_code' => env('OTP_FIXED_CODE'),
    ],

    'sms' => [
        'driver' => env('SMS_DRIVER', 'melipayamak'),
        'endpoint' => env('MELIPAYAMAK_SHARED_ENDPOINT'),
        'body_id' => (int) env('MELIPAYAMAK_BODY_ID', 0),
    ],
];
