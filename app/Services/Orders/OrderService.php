<?php

namespace App\Services\Orders;

use App\Models\Address;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Services\Inventory\InventoryService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        private readonly InventoryService $inventory,
        private readonly CouponService $coupons
    ) {}

    /*
    |--------------------------------------------------------------------------
    | ثبت سفارش مشتری
    |--------------------------------------------------------------------------
    */

    public function placeForCustomer(
        Customer $customer,
        array $shipping,
        int $shippingTotal,
        string $checkoutKey,
        bool $saveAddress = false,
        ?array $review = null
    ): Order {

        if (! Str::isUuid($checkoutKey)) {

            throw ValidationException::withMessages([
                'checkout' => 'شناسه ثبت سفارش معتبر نیست.',
            ]);
        }

        if ($shippingTotal < 0) {

            throw ValidationException::withMessages([
                'shipping' => 'هزینه ارسال معتبر نیست.',
            ]);
        }

        return DB::transaction(function () use (
            $customer,
            $shipping,
            $shippingTotal,
            $checkoutKey,
            $saveAddress,
            $review
        ): Order {

            /*
            |--------------------------------------------------------------------------
            | قفل حساب مشتری
            |--------------------------------------------------------------------------
            */

            $customer = Customer::query()
                ->whereKey($customer->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                ! $customer->is_active
                || ! $customer->mobile_verified_at
            ) {

                throw ValidationException::withMessages([
                    'customer' =>
                        'حساب مشتری فعال یا تأییدشده نیست.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | جلوگیری از سفارش تکراری
            |--------------------------------------------------------------------------
            */

            $existingOrder = Order::query()
                ->where('customer_id', $customer->id)
                ->where('checkout_key', $checkoutKey)
                ->lockForUpdate()
                ->first();

            if ($existingOrder) {

                return $existingOrder->load([
                    'items',
                    'statusHistory',
                    'shipments',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | دریافت سبد خرید
            |--------------------------------------------------------------------------
            */

            $cart = Cart::query()
                ->where('customer_id', $customer->id)
                ->lockForUpdate()
                ->first();

            if (! $cart) {

                throw ValidationException::withMessages([
                    'cart' => 'سبد خرید پیدا نشد.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | قفل اقلام سبد خرید
            |--------------------------------------------------------------------------
            */

            $items = CartItem::query()
                ->where('cart_id', $cart->id)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($items->isEmpty()) {

                throw ValidationException::withMessages([
                    'cart' => 'سبد خرید شما خالی است.',
                ]);
            }

            $productIds = $items
                ->pluck('product_id')
                ->unique()
                ->sort()
                ->values();

            /*
            |--------------------------------------------------------------------------
            | دریافت محصولات فعال
            |--------------------------------------------------------------------------
            */

            $products = Product::query()
                ->active()
                ->whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if (
                $products->count() !== $productIds->count()
            ) {

                throw ValidationException::withMessages([
                    'cart' =>
                        'برخی محصولات دیگر قابل سفارش نیستند.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | بررسی محصولات و محاسبه مبلغ
            |--------------------------------------------------------------------------
            */

            $subtotal = 0;

            foreach ($items as $item) {

                $product = $products->get(
                    $item->product_id
                );

                if (
                    $item->quantity < 1
                    || $item->quantity > 99
                    || $product->price < 0
                ) {

                    throw ValidationException::withMessages([
                        'cart' =>
                            'تعداد یا قیمت محصول معتبر نیست.',
                    ]);
                }

                $this->validateOption(
                    $item->selected_size,
                    $product->sizes ?? [],
                    $product->name,
                    'سایز'
                );

                $this->validateOption(
                    $item->selected_color,
                    $product->colors ?? [],
                    $product->name,
                    'رنگ'
                );

                $subtotal +=
                    (int) $product->price
                    * (int) $item->quantity;
            }

            /*
            |--------------------------------------------------------------------------
            | بررسی صحت اطلاعات بررسی نهایی
            |--------------------------------------------------------------------------
            */

            if ($review !== null) {

                $fingerprint = self::cartFingerprint(
                    $items,
                    $products
                );

                if (
                    ! isset(
                        $review['fingerprint'],
                        $review['subtotal'],
                        $review['shipping_total']
                    )
                    || ! hash_equals(
                        $review['fingerprint'],
                        $fingerprint
                    )
                    || $subtotal !== (int) $review['subtotal']
                    || $shippingTotal !== (int) $review['shipping_total']
                ) {

                    throw ValidationException::withMessages([
                        'cart' =>
                            'اطلاعات سبد خرید یا مبلغ سفارش تغییر کرده است. لطفاً سفارش را دوباره بررسی کنید.',
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | آماده‌سازی آدرس ارسال
            |--------------------------------------------------------------------------
            */

            $addressData = [

                'recipient_name' =>
                    $shipping['recipient_name'],

                'mobile' =>
                    $shipping['mobile'],

                'province' =>
                    $shipping['province'],

                'city' =>
                    $shipping['city'],

                'address_line' =>
                    $shipping['address_line'],

                'plaque' =>
                    $shipping['plaque'] ?? null,

                'unit' =>
                    $shipping['unit'] ?? null,

                'postal_code' =>
                    $shipping['postal_code'],
            ];

            $address = null;

            /*
            |--------------------------------------------------------------------------
            | ذخیره آدرس در حساب مشتری
            |--------------------------------------------------------------------------
            */

            if ($saveAddress) {

                $hasAddress = $customer
                    ->addresses()
                    ->exists();

                $address = $customer->addresses()
                    ->firstOrCreate(

                        $addressData,

                        [
                            'user_id' => null,
                            'label' => 'آدرس ارسال',
                            'is_default' => ! $hasAddress,
                        ]
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | محاسبه تخفیف و مالیات
            |--------------------------------------------------------------------------
            */

            $couponCode = null;
            $coupon = null;
            $discountTotal = 0;

            if ($review !== null) {
                $couponCode = trim(
                    (string) ($review['coupon_code'] ?? '')
                );
            }

            if ($couponCode !== '') {
                $couponQuote = $this->coupons->quote(
                    $couponCode,
                    $customer,
                    $subtotal,
                    lock: true
                );

                $coupon = $couponQuote['coupon'];
                $couponCode = $couponQuote['code'];
                $discountTotal = (int) $couponQuote['discount'];
            } else {
                $couponCode = null;
            }

            $taxTotal = 0;

            /*
            |--------------------------------------------------------------------------
            | مبلغ نهایی
            |--------------------------------------------------------------------------
            */

            $grandTotal =
                $subtotal
                - $discountTotal
                + $shippingTotal
                + $taxTotal;

            /*
            |--------------------------------------------------------------------------
            | ایجاد سفارش
            |--------------------------------------------------------------------------
            */

            $order = Order::create([

                'order_number' =>
                    'SH-' . Str::ulid(),

                'checkout_key' =>
                    $checkoutKey,

                'customer_id' =>
                    $customer->id,

                'user_id' =>
                    null,

                'guest_token_hash' =>
                    null,

                'shipping_address_id' =>
                    $address?->id,

                'customer_name' =>
                    $shipping['recipient_name'],

                'customer_mobile' =>
                    $shipping['mobile'],

                'customer_email' =>
                    $shipping['email'] ?? null,

                'status' =>
                    'pending',

                'payment_status' =>
                    'unpaid',

                'fulfillment_status' =>
                    'unfulfilled',

                'currency' =>
                    'IRT',

                'subtotal' =>
                    $subtotal,

                'discount_total' =>
                    $discountTotal,

                'shipping_total' =>
                    $shippingTotal,

                'tax_total' =>
                    $taxTotal,

                'grand_total' =>
                    $grandTotal,

                'coupon_code' =>
                    $couponCode,

                'shipping_address_snapshot' =>
                    $addressData,

                'customer_note' =>
                    $shipping['customer_note'] ?? null,

                'placed_at' =>
                    now(),
            ]);

            if ($coupon !== null && $discountTotal > 0) {
                $this->coupons->redeem(
                    $coupon,
                    $order,
                    $customer,
                    $discountTotal
                );
            }

            /*
            |--------------------------------------------------------------------------
            | ایجاد اطلاعات روش ارسال
            |--------------------------------------------------------------------------
            */

            if ($review !== null) {

                $order->shipments()->create([

                    'carrier' => null,

                    'service' =>
                        $review['shipping_method'],

                    'status' => 'pending',

                    'shipping_cost' =>
                        $shippingTotal,
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | رزرو موجودی انبار
            |--------------------------------------------------------------------------
            |
            | تعداد واقعی رزروشده را بین ردیف‌های یک محصول تقسیم می‌کنیم.
            | در حالت پیش‌سفارش، بخش تأمین‌نشده در reserved_quantity ثبت نمی‌شود.
            */

            $reservedQuantitiesByCartItem = [];

            foreach (
                $items->groupBy('product_id')->sortKeys()
                as $productId => $productItems
            ) {

                $product = $products->get($productId);

                $requestedQuantity = (int) $productItems
                    ->sum('quantity');

                $reservedQuantity = $this->inventory->reserveForOrder(
                    $product,
                    $order,
                    $requestedQuantity
                );

                $remainingReservedQuantity = $reservedQuantity;

                foreach ($productItems as $cartItem) {

                    $lineQuantity = (int) $cartItem->quantity;

                    $lineReservedQuantity = min(
                        $remainingReservedQuantity,
                        $lineQuantity
                    );

                    $reservedQuantitiesByCartItem[(int) $cartItem->id] =
                        $lineReservedQuantity;

                    $remainingReservedQuantity -= $lineReservedQuantity;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | ثبت اقلام سفارش
            |--------------------------------------------------------------------------
            */

            foreach ($items as $item) {

                $product = $products->get(
                    $item->product_id
                );

                $orderItem = $order->items()->create([

                    'product_id' =>
                        $product->id,

                    'product_name' =>
                        $product->name,

                    'product_slug' =>
                        $product->slug,

                    'sku' =>
                        $product->sku,

                    'product_image' =>
                        $product->image_path,

                    'selected_size' =>
                        $item->selected_size,

                    'selected_color' =>
                        $item->selected_color,

                    'unit_price' =>
                        (int) $product->price,

                    'quantity' =>
                        (int) $item->quantity,

                    'line_discount' =>
                        0,

                    'line_total' =>
                        (int) $product->price
                        * (int) $item->quantity,
                ]);

                /*
                 * تعداد واقعی رزروشده روی خود قلم سفارش ذخیره می‌شود.
                 * forceFill برای جلوگیری از وابستگی به fillable است.
                 */

                $orderItem->forceFill([

                    'reserved_quantity' =>
                        $reservedQuantitiesByCartItem[(int) $item->id] ?? 0,

                ])->save();
            }

            /*
            |--------------------------------------------------------------------------
            | ثبت تاریخچه وضعیت سفارش
            |--------------------------------------------------------------------------
            */

            $order->statusHistory()->create([

                'admin_id' => null,

                'user_id' => null,

                'from_status' => null,

                'to_status' => 'pending',

                'note' => 'سفارش توسط مشتری ثبت شد.',

            ]);

            /*
            |--------------------------------------------------------------------------
            | پاک‌سازی سبد خرید
            |--------------------------------------------------------------------------
            */

            CartItem::query()
                ->where('cart_id', $cart->id)
                ->whereIn('id', $items->modelKeys())
                ->delete();

            /*
            |--------------------------------------------------------------------------
            | خروجی
            |--------------------------------------------------------------------------
            */

            return $order->load([
                'items',
                'statusHistory',
                'shipments',
            ]);

        }, 3);
    }

    /*
    |--------------------------------------------------------------------------
    | ساخت اثرانگشت سبد خرید
    |--------------------------------------------------------------------------
    */

    public static function cartFingerprint(
        iterable $items,
        $products
    ): string {

        $lines = [];

        foreach ($items as $item) {

            $product = $products->get(
                $item->product_id
            );

            if (! $product) {
                throw new \RuntimeException(
                    'Product not found while fingerprinting cart.'
                );
            }

            $lines[(int) $item->id] = [

                'cart_item_id' =>
                    (int) $item->id,

                'product_id' =>
                    (int) $item->product_id,

                'quantity' =>
                    (int) $item->quantity,

                'size' =>
                    $item->selected_size,

                'color' =>
                    $item->selected_color,

                'price' =>
                    (int) $product->price,
            ];
        }

        ksort($lines);

        return hash(
            'sha256',
            json_encode(
                $lines,
                JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | اعتبارسنجی سایز و رنگ
    |--------------------------------------------------------------------------
    */

    private function validateOption(
        ?string $selected,
        array $allowed,
        string $productName,
        string $label
    ): void {

        $allowed = array_values(
            array_filter($allowed)
        );

        if (
            empty($allowed)
            && ($selected === null || $selected === '')
        ) {
            return;
        }

        if (! in_array($selected, $allowed, true)) {

            throw ValidationException::withMessages([
                'cart' =>
                    "{$label} انتخاب‌شده برای محصول {$productName} معتبر نیست.",
            ]);
        }
    }
}
