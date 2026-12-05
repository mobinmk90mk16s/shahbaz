<?php

return [
    'auth' => [
        'development_otp_code' => env('ADMIN_DEV_OTP_CODE'),

        'otp_ttl_minutes' => max(
            1,
            min(15, (int) env('ADMIN_OTP_TTL_MINUTES', 5))
        ),

        'max_attempts' => max(
            1,
            min(10, (int) env('ADMIN_OTP_MAX_ATTEMPTS', 5))
        ),

        'verified_session_seconds' => max(
            60,
            (int) env('ADMIN_VERIFIED_SESSION_SECONDS', 300)
        ),
    ],
];
