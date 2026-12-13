<?php

namespace App\Services\Orders;

use App\Models\Coupon;
use App\Models\CouponRedemption;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CouponService
{
    public function quote(
        string $code,
        Customer $customer,
        int $subtotal,
        bool $lock = false
    ): array {

        $code = Str::upper(trim($code));

        $query = Coupon::query()
            ->where('code', $code);

        if ($lock) {
            $query->lockForUpdate();
        }

        $coupon = $query->first();

        if (! $coupon || ! $coupon->is_active) {
            $this->fail('کد تخفیف معتبر یا فعال نیست.');
        }

        $now = now();

        if ($coupon->starts_at && $coupon->starts_at->gt($now)) {
            $this->fail('زمان استفاده از این کد تخفیف هنوز شروع نشده است.');
        }

        if ($coupon->expires_at && $coupon->expires_at->lt($now)) {
            $this->fail('مهلت استفاده از این کد تخفیف پایان یافته است.');
        }

        if ($subtotal <= 0) {
            $this->fail('مبلغ محصولات برای اعمال تخفیف معتبر نیست.');
        }

        if ($subtotal < $coupon->minimum_order_amount) {
            $this->fail(
                'حداقل مبلغ خرید برای این کد '
                . number_format($coupon->minimum_order_amount)
                . ' تومان است.'
            );
        }

        if (
            $coupon->usage_limit !== null
            && $coupon->used_count >= $coupon->usage_limit
        ) {
            $this->fail('ظرفیت استفاده از این کد تخفیف تکمیل شده است.');
        }

        if ($coupon->usage_per_user !== null) {

            $usedByCustomer = $coupon->redemptions()
                ->where('customer_id', $customer->id)
                ->count();

            if ($usedByCustomer >= $coupon->usage_per_user) {
                $this->fail(
                    'شما قبلاً از تعداد دفعات مجاز این کد استفاده کرده‌اید.'
                );
            }
        }

        if ($coupon->value <= 0) {
            $this->fail('مقدار این تخفیف معتبر نیست.');
        }

        if ($coupon->type === 'percentage') {

            if ($coupon->value > 100) {
                $this->fail('درصد تخفیف معتبر نیست.');
            }

            $discount = intdiv($subtotal, 100) * $coupon->value
                + intdiv(($subtotal % 100) * $coupon->value, 100);

        } elseif ($coupon->type === 'fixed') {

            $discount = $coupon->value;

        } else {

            $this->fail('نوع تخفیف معتبر نیست.');
        }

        if ($coupon->maximum_discount !== null) {
            $discount = min(
                $discount,
                $coupon->maximum_discount
            );
        }

        $discount = min($subtotal, max(0, $discount));

        if ($discount === 0) {
            $this->fail('این کد برای مبلغ فعلی سفارش تخفیفی ایجاد نمی‌کند.');
        }

        return [
            'coupon' => $coupon,
            'code' => $coupon->code,
            'discount' => $discount,
        ];
    }

    /**
     * فقط داخل تراکنش ثبت سفارش و پس از قفل کردن
     * رکورد تخفیف فراخوانی شود.
     */
    public function redeem(
        Coupon $coupon,
        Order $order,
        Customer $customer,
        int $discount
    ): void {

            CouponRedemption::create([
            'coupon_id' => $coupon->id,
            'order_id' => $order->id,
            'customer_id' => $customer->id,
            'user_id' => null,
            'discount_amount' => $discount,
        ]);

        $coupon->increment('used_count');
    }

    /**
     * نرمال‌سازی کد تخفیف
     */
    public function normalize(string $code): string
    {
        return Str::upper(trim($code));
    }

    /**
     * ارسال خطای اعتبارسنجی تخفیف
     */
    private function fail(string $message): never
    {
        throw ValidationException::withMessages([
            'coupon_code' => $message,
        ]);
    }
}
