<?php

return [
    'auth' => [
        // This value is honored only in local/testing environments.
        'development_otp_code' => env('ADMIN_DEV_OTP_CODE', '123456'),
        'otp_ttl_minutes' => max(1, min(10, (int) env('ADMIN_OTP_TTL_MINUTES', 5))),
        'verified_session_seconds' => max(60, min(900, (int) env('ADMIN_VERIFIED_SESSION_SECONDS', 300))),
    ],
];
