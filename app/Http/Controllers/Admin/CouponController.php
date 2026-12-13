<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Support\Carbon;

class CouponController extends Controller
{
    /**
     * فهرست تخفیف‌ها
     */
    public function index(Request $request): View
    {
        $this->admin();

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'status' => [
                'nullable',
                Rule::in([
                    'all',
                    'active',
                    'inactive',
                    'scheduled',
                    'expired',
                    'exhausted',
                ]),
            ],
        ]);

        $now = now();
        $search = trim($filters['q'] ?? '');
        $status = $filters['status'] ?? 'all';

        $query = Coupon::query()
            ->withCount('redemptions');

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        switch ($status) {
            case 'active':
                $query->where('is_active', true)
                    ->where(function ($q) use ($now) {
                        $q->whereNull('starts_at')
                            ->orWhere('starts_at', '<=', $now);
                    })
                    ->where(function ($q) use ($now) {
                        $q->whereNull('expires_at')
                            ->orWhere('expires_at', '>=', $now);
                    })
                    ->where(function ($q) {
                        $q->whereNull('usage_limit')
                            ->orWhereColumn(
                                'used_count',
                                '<',
                                'usage_limit'
                            );
                    });
                break;

            case 'inactive':
                $query->where('is_active', false);
                break;

            case 'scheduled':
                $query->where('is_active', true)
                    ->where('starts_at', '>', $now);
                break;

            case 'expired':
                $query->whereNotNull('expires_at')
                    ->where('expires_at', '<', $now);
                break;

            case 'exhausted':
                $query->whereNotNull('usage_limit')
                    ->whereColumn(
                        'used_count',
                        '>=',
                        'usage_limit'
                    );
                break;
        }

        $coupons = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $activeQuery = Coupon::query()
            ->where('is_active', true)
            ->where(function ($q) use ($now) {
                $q->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>=', $now);
            })
            ->where(function ($q) {
                $q->whereNull('usage_limit')
                    ->orWhereColumn('used_count', '<', 'usage_limit');
            });

        $metrics = [
            'total' => Coupon::count(),

            'active' => (clone $activeQuery)->count(),

            'inactive' => Coupon::where('is_active', false)
                ->count(),

            'scheduled' => Coupon::where('is_active', true)
                ->where('starts_at', '>', $now)
                ->count(),

            'expired' => Coupon::whereNotNull('expires_at')
                ->where('expires_at', '<', $now)
                ->count(),

            'exhausted' => Coupon::whereNotNull('usage_limit')
                ->whereColumn('used_count', '>=', 'usage_limit')
                ->count(),

            'redemptions' => (int) Coupon::sum('used_count'),
        ];

        return view('admin.coupons.index', [
            'coupons' => $coupons,
            'metrics' => $metrics,
            'filters' => $filters,
        ]);
    }

    /**
     * فرم ایجاد تخفیف
     */
    public function create(): View
    {
        $this->admin();

        return view('admin.coupons.create', [
            'coupon' => null,
        ]);
    }

    /**
     * ثبت تخفیف جدید
     */
    public function store(Request $request): RedirectResponse
    {
        $this->admin();

        $data = $this->validateCoupon($request);

        $data['used_count'] = 0;

        Coupon::create($data);

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', 'کد تخفیف با موفقیت ایجاد شد.');
    }

    /**
     * فرم ویرایش تخفیف
     */
    public function edit(Coupon $coupon): View
    {
        $this->admin();

        return view('admin.coupons.edit', [
            'coupon' => $coupon,
        ]);
    }

    /**
     * ذخیره تغییرات تخفیف
     */
    public function update(
        Request $request,
        Coupon $coupon
    ): RedirectResponse {
        $this->admin();

        $data = $this->validateCoupon($request, $coupon);

        // تعداد استفاده‌های قبلی نباید با ویرایش تغییر کند.
        $coupon->update($data);

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', 'تغییرات تخفیف ذخیره شد.');
    }

    /**
     * فعال یا غیرفعال کردن تخفیف
     */
    public function toggleStatus(
        Coupon $coupon
    ): RedirectResponse {
        $this->admin();

        $coupon->update([
            'is_active' => ! $coupon->is_active,
        ]);

        return back()->with(
            'success',
            $coupon->is_active
                ? 'کد تخفیف فعال شد.'
                : 'کد تخفیف غیرفعال شد.'
        );
    }

    /**
     * اعتبارسنجی اطلاعات تخفیف
     */
    private function validateCoupon(
        Request $request,
        ?Coupon $coupon = null
    ): array {

        $request->merge([
            'code' => Str::upper(
                trim((string) $request->input('code', ''))
            ),

            'is_active' => $request->boolean('is_active'),
        ]);

        $uniqueCode = Rule::unique('coupons', 'code');

        if ($coupon) {
            $uniqueCode->ignore($coupon->id);
        }

        $data = $request->validate([

            'code' => [
                'required',
                'string',
                'max:60',
                'regex:/^[A-Z0-9_-]+$/',
                $uniqueCode,
            ],

            'name' => [
                'nullable',
                'string',
                'max:120',
            ],

            'type' => [
                'required',
                Rule::in(['fixed', 'percentage']),
            ],

            'value' => [
                'required',
                'integer',
                'min:1',
            ],

            'minimum_order_amount' => [
                'required',
                'integer',
                'min:0',
            ],

            'maximum_discount' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'usage_limit' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'usage_per_user' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'starts_at' => [
                'nullable',
                'date',
            ],

            'expires_at' => [
                'nullable',
                'date',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ], [
            'code.required' => 'وارد کردن کد تخفیف الزامی است.',
            'code.unique' => 'این کد تخفیف قبلاً ثبت شده است.',
            'code.regex' => 'کد تخفیف فقط می‌تواند شامل حروف انگلیسی، عدد، خط تیره و زیرخط باشد.',
            'type.required' => 'نوع تخفیف را انتخاب کنید.',
            'value.required' => 'مقدار تخفیف را وارد کنید.',
            'minimum_order_amount.required' => 'حداقل مبلغ سفارش را مشخص کنید.',
            'expires_at.date' => 'تاریخ پایان معتبر نیست.',
        ]);

        if (
            $data['type'] === 'percentage'
            && $data['value'] > 100
        ) {
            throw ValidationException::withMessages([
                'value' => 'درصد تخفیف نمی‌تواند بیشتر از ۱۰۰ باشد.',
            ]);
        }

        if (
            ! empty($data['starts_at'])
            && ! empty($data['expires_at'])
            && Carbon::parse($data['expires_at'])
                ->lt(Carbon::parse($data['starts_at']))
        ) {
            throw ValidationException::withMessages([
                'expires_at' => 'تاریخ پایان نمی‌تواند قبل از تاریخ شروع باشد.',
            ]);
        }

        return $data;
    }

    /**
     * بررسی هویت و مجوز مدیر
     */
    private function admin(): Admin
    {
        $admin = Auth::guard('admin')->user();

        abort_unless(
            $admin instanceof Admin,
            403
        );

        abort_unless(
            $admin->is_active
            && $admin->isAdminMember()
            && $admin->hasPermission('coupons.manage'),
            403,
            'شما اجازه مدیریت تخفیف‌ها را ندارید.'
        );

        return $admin;
    }
}
