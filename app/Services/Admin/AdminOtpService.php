<?php

namespace App\Services\Admin;

use App\Contracts\SmsGateway;
use App\Models\OtpChallenge;
use App\Support\PhoneNormalizer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AdminOtpService
{
    private const PURPOSE = 'admin_login';

    public function __construct(
        private readonly SmsGateway $sms
    ) {}

    public function developmentOtpEnabled(): bool
    {
        $code = config('admin.auth.development_otp_code');

        return app()->environment('local')
            && is_string($code)
            && preg_match('/^\d{6}$/', $code) === 1;
    }

    public function issue(string $mobile): OtpChallenge
    {
        $mobile = PhoneNormalizer::normalize($mobile);
        $rateKey = 'shahbaz-admin-otp-send:' . $mobile;

        if (RateLimiter::tooManyAttempts($rateKey, 3)) {
            throw ValidationException::withMessages([
                'mobile' => 'تعداد درخواست کد زیاد است. کمی بعد دوباره تلاش کنید.',
            ]);
        }

        RateLimiter::hit($rateKey, 600);

        $fixedCode = config('admin.auth.development_otp_code');
        $useFixedCode = $this->developmentOtpEnabled();

        $code = $useFixedCode
            ? $fixedCode
            : (string) random_int(100000, 999999);

        $challenge = DB::transaction(
            function () use ($mobile, $code): OtpChallenge {
                OtpChallenge::query()
                    ->where('mobile', $mobile)
                    ->where('purpose', self::PURPOSE)
                    ->whereNull('consumed_at')
                    ->update(['expires_at' => now()]);

                return OtpChallenge::create([
                    'mobile' => $mobile,
                    'purpose' => self::PURPOSE,
                    'code_hash' => Hash::make($code),
                    'expires_at' => now()->addMinutes(
                        (int) config('admin.auth.otp_ttl_minutes', 5)
                    ),
                    'attempts' => 0,
                    'max_attempts' => (int) config(
                        'admin.auth.max_attempts',
                        5
                    ),
                    'last_sent_at' => now(),
                ]);
            }
        );

        if (! $useFixedCode) {
            try {
                $this->sms->sendOtp($mobile, $code);
            } catch (\Throwable $exception) {
                $challenge->delete();

                throw $exception;
            }
        }

        return $challenge;
    }

    public function consume(
        string $mobile,
        string $code
    ): OtpChallenge {
        $mobile = PhoneNormalizer::normalize($mobile);

        [$challenge, $error] = DB::transaction(
            function () use ($mobile, $code): array {
                $challenge = OtpChallenge::query()
                    ->where('mobile', $mobile)
                    ->where('purpose', self::PURPOSE)
                    ->whereNull('consumed_at')
                    ->where('expires_at', '>', now())
                    ->whereColumn('attempts', '<', 'max_attempts')
                    ->latest('id')
                    ->lockForUpdate()
                    ->first();

                if (! $challenge) {
                    return [null, 'کد ورود منقضی شده یا وجود ندارد.'];
                }

                if (! Hash::check($code, $challenge->code_hash)) {
                    $challenge->increment('attempts');

                    return [null, 'کد ورود اشتباه است.'];
                }

                $challenge->forceFill([
                    'consumed_at' => now(),
                ])->save();

                return [$challenge, null];
            }
        );

        if ($error !== null) {
            throw ValidationException::withMessages([
                'code' => $error,
            ]);
        }

        return $challenge;
    }
}
