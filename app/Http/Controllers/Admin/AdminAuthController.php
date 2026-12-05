<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminPasswordRequest;
use App\Http\Requests\MobileRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Models\User;
use App\Services\Admin\AdminActivityLogger;
use App\Services\Admin\AdminOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    public function __construct(
        private readonly AdminOtpService $otps,
        private readonly AdminActivityLogger $activityLogger
    ) {}

    public function showMobileForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdminMember()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('storefront.home')->withErrors([
                    'mobile' => 'ابتدا از حساب کاربری فروشگاه خارج شو.'
                ]);
        }

        return view('admin.auth.mobile');
    }

    public function requestOtp(MobileRequest $request): RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('storefront.home')->withErrors([
                'mobile' => 'ابتدا از حساب فعلی خارج شو.'
            ]);
        }

        $mobile = $request->validated('mobile');
        $user = $this->findActiveAdminByMobile($mobile);

        if ($user) {
            try {
                $this->otps->issue($mobile);
            } catch (\Throwable $exception) {
                if (! $exception instanceof \Illuminate\Validation\ValidationException) {
                    report($exception);
                }
            }
        }

        $request->session()->put('admin_login.mobile', $mobile);

        $request->session()->forget([
            'admin_login.verified_mobile',
            'admin_login.verified_at'
        ]);

        return redirect()->route('admin.login.otp')->with(
            'status',
            'در صورت تعلق این شماره به عضو فعال پنل، کد تأیید صادر شده است.'
        );
    }

    public function showOtpForm(Request $request): View|RedirectResponse
    {
        $mobile = $request->session()->get('admin_login.mobile');

        if (! is_string($mobile) || $mobile === '') {
            return redirect()->route('admin.login');
        }

        return view('admin.auth.otp', [
            'mobile' => $mobile,
            'developmentOtpEnabled' => $this->otps->developmentOtpEnabled(),
            'developmentOtpCode' => $this->otps->developmentOtpEnabled()
                ? (string) config('admin.auth.development_otp_code')
                : null,
        ]);
    }

    public function verifyOtp(VerifyOtpRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $expectedMobile = $request->session()->get('admin_login.mobile');

        if (
            ! is_string($expectedMobile) ||
            ! hash_equals($expectedMobile, $data['mobile'])
        ) {
            return redirect()->route('admin.login')->withErrors([
                'mobile' => 'فرایند ورود منقضی شده است. دوباره شروع کن.'
            ]);
        }

        try {
            $this->otps->consume($data['mobile'], $data['code']);
        } catch (\Illuminate\Validation\ValidationException $exception) {
            throw $exception;
        } catch (\Throwable $exception) {
            report($exception);

            return back()->withErrors([
                'code' => 'تأیید کد انجام نشد. دوباره تلاش کن.'
            ]);
        }

        if (! $this->findActiveAdminByMobile($data['mobile'])) {
            return redirect()->route('admin.login')->withErrors([
                'mobile' => 'حساب مدیریتی فعال و تأییدشده‌ای برای این شماره پیدا نشد.'
            ]);
        }

        $request->session()->regenerate();

        $request->session()->put(
            'admin_login.verified_mobile',
            $data['mobile']
        );

        $request->session()->put(
            'admin_login.verified_at',
            now()->timestamp
        );

        return redirect()->route('admin.login.password');
    }

    public function showPasswordForm(Request $request): View|RedirectResponse
    {
        if (! $this->hasFreshOtpVerification($request)) {
            $request->session()->forget([
                'admin_login.verified_mobile',
                'admin_login.verified_at'
            ]);

            return redirect()->route('admin.login')->withErrors([
                'mobile' => 'ابتدا شماره موبایل را تأیید کن.'
            ]);
        }

        return view('admin.auth.password');
    }

    public function passwordLogin(
        AdminPasswordRequest $request
    ): RedirectResponse {

        if (! $this->hasFreshOtpVerification($request)) {
            $request->session()->forget([
                'admin_login.verified_mobile',
                'admin_login.verified_at'
            ]);

            return redirect()->route('admin.login')->withErrors([
                'mobile' => 'مهلت تأیید شماره تمام شده است.'
            ]);
        }

        $mobile = (string) $request->session()->get(
            'admin_login.verified_mobile'
        );

        $rateKey = 'admin-password-login:'
            . $request->ip() . ':' . $mobile;

        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            return back()->withErrors([
                'password' => 'تعداد تلاش‌ها بیش از حد مجاز است.'
            ]);
        }

        $user = $this->findActiveAdminByMobile($mobile);

        if (
            ! $user ||
            ! Hash::check($request->validated('password'), $user->password)
        ) {
            RateLimiter::hit($rateKey, 300);

            return back()->withErrors([
                'password' => 'رمز عبور صحیح نیست.'
            ]);
        }

        RateLimiter::clear($rateKey);

        Auth::login($user);

        $request->session()->regenerate();
        $request->session()->forget('admin_login');

        $this->activityLogger->record(
            'admin.login',
            $user,
            ['method' => 'otp_and_password'],
            $request
        );

        return redirect()->intended(
            route('admin.dashboard')
        );
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user) {
            $this->activityLogger->record(
                'admin.logout',
                $user,
                [],
                $request
            );
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    private function findActiveAdminByMobile(string $mobile): ?User
    {
        return User::query()
            ->where('mobile', $mobile)
            ->where('is_active', true)
            ->whereNotNull('mobile_verified_at')
            ->whereHas(
                'roles',
                fn ($query) => $query->whereIn(
                    'slug',
                    [
                        'super_admin',
                        'super-admin',
                        'store_manager',
                        'section-manager',
                        'order_staff',
                    ]
                )
            )
            ->first();
    }

    private function hasFreshOtpVerification(Request $request): bool
    {
        $mobile = $request->session()->get(
            'admin_login.verified_mobile'
        );

        $verifiedAt = (int) $request->session()->get(
            'admin_login.verified_at',
            0
        );

        $window = (int) config(
            'admin.auth.verified_session_seconds',
            300
        );

        return is_string($mobile)
            && $mobile !== ''
            && $verifiedAt > 0
            && $verifiedAt >= now()->subSeconds($window)->timestamp;
    }
}