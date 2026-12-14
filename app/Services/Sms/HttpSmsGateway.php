<?php

namespace App\Services\Sms;

use App\Contracts\SmsGateway;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class HttpSmsGateway implements SmsGateway
{
    public function sendOtp(string $mobile, string $code): void
    {
        if (config('shahbaz.sms.driver') !== 'melipayamak') {
            throw new RuntimeException(
                'درایور پیامک انتخاب‌شده پشتیبانی نمی‌شود.'
            );
        }

        $endpoint = (string) config('shahbaz.sms.endpoint');
        $bodyId = (int) config('shahbaz.sms.body_id');

        if ($endpoint === '' || $bodyId <= 0) {
            throw new RuntimeException(
                'آدرس API یا شناسه پترن ملی‌پیامک تنظیم نشده است.'
            );
        }

        if (! preg_match('/^\d{6}$/', $code)) {
            throw new RuntimeException('کد OTP باید شش‌رقمی باشد.');
        }

        $response = Http::acceptJson()
            ->asJson()
            ->timeout(15)
            ->post($endpoint, [
                'bodyId' => $bodyId,
                'to' => $mobile,
                'args' => [$code],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException(
                'ارسال پیامک توسط ملی‌پیامک ناموفق بود.'
            );
        }

        $result = $response->json();
        $recId = is_array($result) ? ($result['recId'] ?? null) : null;

        if (
            ! is_scalar($recId) ||
            filter_var($recId, FILTER_VALIDATE_INT) === false ||
            (int) $recId <= 0
        ) {
            throw new RuntimeException(
                'ملی‌پیامک شناسه ارسال معتبر برنگرداند.'
            );
        }
    }
}
