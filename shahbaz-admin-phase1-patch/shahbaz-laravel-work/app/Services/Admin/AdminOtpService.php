<?php

namespace App\Services\Admin;

use App\Models\OtpChallenge;
use App\Services\Auth\OtpService;
use App\Support\PhoneNormalizer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AdminOtpService
{
    public function __construct(private readonly OtpService $otpService)
    {
    }

    /**
     * Issues an admin-only OTP. A fixed code is available only in local/testing;
     * other environments use the configured SMS gateway and random OTP service.
     */
    public function issue(string $mobile): void
    {
        $mobile = PhoneNormalizer::normalize($mobile);
        $rateKey = 'shahbaz-admin-otp-send:' . $mobile;

        if (RateLimiter::tooManyAttempts($rateKey, 3)) {
            throw ValidationException::withMessages([
                'mobile' => 'برای این شماره بیش از حد کد درخواست شده است. کمی بعد دوباره تلاش کن.',
            ]);
        }

        RateLimiter::hit($rateKey, 600);

        if ($this->developmentOtpEnabled()) {
            $this->storeDevelopmentChallenge($mobile, (string) config('admin.auth.development_otp_code'));
            return;
        }

        $this->otpService->issue($mobile, 'admin_login');
    }

    public function consume(string $mobile, string $code): OtpChallenge
    {
        return $this->otpService->consume($mobile, 'admin_login', $code);
    }

    public function developmentOtpEnabled(): bool
    {
        if (! app()->environment(['local', 'testing'])) {
            return false;
        }

        $code = (string) config('admin.auth.development_otp_code', '');
        return preg_match('/^\d{6}$/', $code) === 1;
    }

    private function storeDevelopmentChallenge(string $mobile, string $code): void
    {
        DB::transaction(function () use ($mobile, $code): void {
            OtpChallenge::query()
                ->where('mobile', $mobile)
                ->where('purpose', 'admin_login')
                ->whereNull('consumed_at')
                ->update(['expires_at' => now()]);

            OtpChallenge::query()->create([
                'mobile' => $mobile,
                'purpose' => 'admin_login',
                'code_hash' => Hash::make($code),
                'expires_at' => now()->addMinutes((int) config('admin.auth.otp_ttl_minutes', 5)),
                'attempts' => 0,
                'max_attempts' => (int) config('shahbaz.otp.max_attempts', 5),
                'last_sent_at' => now(),
                'metadata' => ['channel' => 'development'],
            ]);
        });
    }
}
