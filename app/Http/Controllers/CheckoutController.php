<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Services\Cart\CartService;
use App\Services\Orders\CouponService;
use App\Services\Orders\OrderService;
use App\Services\Shipping\ShippingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $carts,
        private readonly ShippingService $shippingService,
        private readonly OrderService $orders,
        private readonly CouponService $coupons
    ) {}

    /*
    |--------------------------------------------------------------------------
    | صفحه Checkout
    |--------------------------------------------------------------------------
    */

    public function index(
        Request $request
    ): View|RedirectResponse {

        $customer = $this->customer();

        $cart = $this->carts->current();

        if (! $cart || $cart->items->isEmpty()) {

            return redirect()
                ->route('cart.index')
                ->withErrors([
                    'cart' => 'سبد خرید شما خالی است.',
                ]);
        }

        $cart->loadMissing('items.product.category');

        $itemCount = (int) $cart->items->sum(
            fn ($item) => (int) $item->quantity
        );

        $productIds = $cart->items
            ->pluck('product_id')
            ->unique();

        $products = Product::query()
            ->active()
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        if ($products->count() !== $productIds->count()) {

            return redirect()
                ->route('cart.index')
                ->withErrors([
                    'cart' =>
                        'برخی محصولات سبد خرید دیگر قابل سفارش نیستند.',
                ]);
        }

        $subtotal = (int) $cart->items->sum(
            fn ($item) =>
                (int) $products->get($item->product_id)->price
                * (int) $item->quantity
        );

        $couponCode = $request->session()->get(
            $this->couponSessionKey($customer)
        );

        $coupon = null;
        $couponDiscount = 0;

        if (is_string($couponCode) && $couponCode !== '') {
            try {
                $couponQuote = $this->coupons->quote(
                    $couponCode,
                    $customer,
                    $subtotal
                );

                $couponCode = $couponQuote['code'];
                $coupon = $couponQuote['coupon'];
                $couponDiscount = (int) $couponQuote['discount'];
            } catch (ValidationException $exception) {
                $request->session()->forget(
                    $this->couponSessionKey($customer)
                );

                $couponCode = null;
                $request->session()->flash(
                    'coupon_error',
                    $exception->errors()['coupon_code'][0]
                        ?? 'این کد تخفیف دیگر قابل استفاده نیست.'
                );
            }
        }

        $addresses = $customer->addresses()
            ->orderByDesc('is_default')
            ->latest()
            ->get();

        $sessionKey = $this->draftKey($customer);

        $draft = $request->session()->get($sessionKey);

        if (
            ! is_array($draft)
            || ($draft['expires_at'] ?? 0) <= now()->timestamp
        ) {
            $request->session()->forget($sessionKey);
            $draft = [];
        }

        $shipping = $draft['shipping'] ?? [];

        $shipping['shipping_method'] =
            $draft['shipping_method'] ?? null;

        $shipping['save_address'] =
            (bool) ($draft['save_address'] ?? false);

        $shippingMethods = $this->shippingService->availableMethods(
            $itemCount
        );

        return view('storefront.checkout', [
            'cart' => $cart,
            'customer' => $customer,
            'addresses' => $addresses,
            'subtotal' => $subtotal,
            'couponCode' => $couponCode,
            'coupon' => $coupon,
            'couponDiscount' => $couponDiscount,
            'shipping' => $shipping,
            'shippingMethods' => $shippingMethods,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | اعمال کد تخفیف
    |--------------------------------------------------------------------------
    */

    public function applyCoupon(Request $request): RedirectResponse
    {
        $customer = $this->customer();

        $data = $request->validate([
            'coupon_code' => [
                'required',
                'string',
                'max:60',
                'regex:/^[A-Za-z0-9_-]+$/',
            ],
        ], [
            'coupon_code.required' => 'کد تخفیف را وارد کنید.',
            'coupon_code.regex' => 'فرمت کد تخفیف معتبر نیست.',
        ]);

        try {
            $quote = $this->coupons->quote(
                $data['coupon_code'],
                $customer,
                $this->currentCartSubtotal()
            );
        } catch (ValidationException $exception) {
            $request->session()->forget(
                $this->couponSessionKey($customer)
            );

            return redirect()
                ->route('checkout.review')
                ->withErrors($exception->errors())
                ->withInput();
        }

        $request->session()->put(
            $this->couponSessionKey($customer),
            $quote['code']
        );

        return redirect()
            ->route('checkout.review')
            ->with('success', 'کد تخفیف با موفقیت اعمال شد.');
    }

    /*
    |--------------------------------------------------------------------------
    | حذف کد تخفیف
    |--------------------------------------------------------------------------
    */

    public function removeCoupon(Request $request): RedirectResponse
    {
        $customer = $this->customer();

        $request->session()->forget(
            $this->couponSessionKey($customer)
        );

        return redirect()
            ->route('checkout.review')
            ->with('success', 'کد تخفیف از سفارش حذف شد.');
    }

    /*
    |--------------------------------------------------------------------------
    | اعتبارسنجی و ذخیره پیش‌نویس Checkout
    |--------------------------------------------------------------------------
    */

    public function store(
        CheckoutRequest $request
    ): RedirectResponse {

        $customer = $this->customer();

        $cart = $this->carts->current();

        if (! $cart || $cart->items->isEmpty()) {

            return redirect()
                ->route('cart.index')
                ->withErrors([
                    'cart' => 'سبد خرید شما خالی است.',
                ]);
        }

        $cart->loadMissing('items.product.category');

        $data = $request->validated();

        $itemCount = (int) $cart->items->sum(
            fn ($item) => (int) $item->quantity
        );

        $quote = $this->shippingService->quote(
            $data['shipping_method'],
            $itemCount
        );

        $productIds = $cart->items
            ->pluck('product_id')
            ->unique();

        $products = Product::query()
            ->active()
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        if ($products->count() !== $productIds->count()) {

            return redirect()
                ->route('cart.index')
                ->withErrors([
                    'cart' =>
                        'برخی محصولات دیگر قابل سفارش نیستند.',
                ]);
        }

        $subtotal = 0;
        $lines = [];

        foreach ($cart->items as $item) {

            $product = $products->get(
                $item->product_id
            );

            $lineTotal =
                (int) $product->price
                * (int) $item->quantity;

            $subtotal += $lineTotal;

            $lines[] = [
                'name' => $product->name,
                'size' => $item->selected_size,
                'color' => $item->selected_color,
                'quantity' => (int) $item->quantity,
                'unit_price' => (int) $product->price,
                'line_total' => $lineTotal,
            ];
        }

        $couponCode = $request->session()->get(
            $this->couponSessionKey($customer)
        );

        $coupon = null;
        $couponDiscount = 0;

        if (is_string($couponCode) && $couponCode !== '') {
            try {
                $couponQuote = $this->coupons->quote(
                    $couponCode,
                    $customer,
                    $subtotal
                );

                $couponCode = $couponQuote['code'];
                $coupon = $couponQuote['coupon'];
                $couponDiscount = (int) $couponQuote['discount'];
            } catch (ValidationException $exception) {
                return redirect()
                    ->route('checkout.index')
                    ->withErrors($exception->errors())
                    ->withInput($data);
            }
        }

        $draft = [
            'customer_id' => $customer->id,
            'checkout_key' => (string) Str::uuid(),

            'shipping' => [
                'recipient_name' => $data['recipient_name'],
                'mobile' => $data['mobile'],
                'province' => $data['province'],
                'city' => $data['city'],
                'address_line' => $data['address_line'],
                'plaque' => $data['plaque'] ?? null,
                'unit' => $data['unit'] ?? null,
                'postal_code' => $data['postal_code'],
                'email' => $data['email'] ?? null,
                'customer_note' => $data['customer_note'] ?? null,
            ],

            'shipping_method' => $quote['code'],
            'shipping_label' => $quote['label'],
            'item_count' => $itemCount,
            'shipping_total' => $quote['cost'],
            'subtotal' => $subtotal,
            'coupon_code' => $couponCode,
            'coupon_name' => $coupon?->name,
            'discount_total' => $couponDiscount,
            'grand_total' =>
                max(0, $subtotal - $couponDiscount) + $quote['cost'],
            'save_address' => $request->boolean('save_address'),

            'fingerprint' => OrderService::cartFingerprint(
                $cart->items,
                $products
            ),

            'lines' => $lines,
            'expires_at' => now()->addMinutes(15)->timestamp,
        ];

        $request->session()->put(
            $this->draftKey($customer),
            $draft
        );

        return redirect()->route('checkout.review');
    }

    /*
    |--------------------------------------------------------------------------
    | صفحه بررسی نهایی
    |--------------------------------------------------------------------------
    */

    public function review(
        Request $request
    ): View|RedirectResponse {

        $customer = $this->customer();

        $sessionKey = $this->draftKey($customer);
        $draft = $request->session()->get($sessionKey);

        if (
            ! is_array($draft)
            || ($draft['expires_at'] ?? 0) <= now()->timestamp
            || (int) ($draft['customer_id'] ?? 0) !== (int) $customer->id
        ) {
            $request->session()->forget($sessionKey);

            return redirect()
                ->route('checkout.index')
                ->withErrors([
                    'checkout' =>
                        'مهلت بررسی سفارش پایان یافته است. لطفاً دوباره اقدام کنید.',
                ]);
        }

        $couponCode = $request->session()->get(
            $this->couponSessionKey($customer)
        );

        $coupon = null;
        $couponDiscount = 0;

        if (is_string($couponCode) && $couponCode !== '') {
            try {
                $couponQuote = $this->coupons->quote(
                    $couponCode,
                    $customer,
                    (int) $draft['subtotal']
                );

                $couponCode = $couponQuote['code'];
                $coupon = $couponQuote['coupon'];
                $couponDiscount = (int) $couponQuote['discount'];
            } catch (ValidationException $exception) {
                $request->session()->forget(
                    $this->couponSessionKey($customer)
                );

                $couponCode = null;

                $request->session()->flash(
                    'coupon_error',
                    $exception->errors()['coupon_code'][0]
                        ?? 'این کد تخفیف دیگر قابل استفاده نیست.'
                );
            }
        }

        $draft['coupon_code'] = $couponCode;
        $draft['coupon_name'] = $coupon?->name;
        $draft['discount_total'] = $couponDiscount;
        $draft['grand_total'] =
            max(0, (int) $draft['subtotal'] - $couponDiscount)
            + (int) $draft['shipping_total'];

        $request->session()->put($sessionKey, $draft);

        return view(
            'storefront.checkout-review',
            [
                'draft' => $draft,
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ثبت نهایی سفارش
    |--------------------------------------------------------------------------
    */

    public function place(
        Request $request
    ): RedirectResponse {

        /*
         * تا زمان تکمیل سیستم پرداخت، ثبت سفارش فقط در محیط
         * توسعه فعال است.
         */

        abort_unless(app()->isLocal(), 403);

        $customer = $this->customer();

        $validated = $request->validate([
            'checkout_key' => [
                'required',
                'uuid',
            ],
        ]);

        $key = $validated['checkout_key'];

        $existingOrder = Order::query()
            ->where('customer_id', $customer->id)
            ->where('checkout_key', $key)
            ->first();

        if ($existingOrder) {
            return redirect()->route(
                'checkout.success',
                [
                    'orderNumber' => $existingOrder->order_number,
                ]
            );
        }

        $sessionKey = $this->draftKey($customer);
        $draft = $request->session()->get($sessionKey);

        if (
            ! is_array($draft)
            || ! isset(
                $draft['checkout_key'],
                $draft['expires_at'],
                $draft['customer_id']
            )
            || $draft['expires_at'] <= now()->timestamp
            || (int) $draft['customer_id'] !== (int) $customer->id
            || ! hash_equals($draft['checkout_key'], $key)
        ) {
            return redirect()
                ->route('checkout.index')
                ->withErrors([
                    'checkout' =>
                        'اطلاعات ثبت سفارش نامعتبر یا منقضی شده است.',
                ]);
        }

        try {
            $itemCount = (int) (
                $draft['item_count']
                ?? array_sum(
                    array_column($draft['lines'] ?? [], 'quantity')
                )
            );

            $quote = $this->shippingService->quote(
                $draft['shipping_method'],
                $itemCount
            );

            if ((int) $quote['cost'] !== (int) $draft['shipping_total']) {
                throw ValidationException::withMessages([
                    'shipping_method' =>
                        'هزینه ارسال تغییر کرده است. لطفاً سفارش را دوباره بررسی کنید.',
                ]);
            }

            $order = $this->orders->placeForCustomer(
                $customer,
                $draft['shipping'],
                (int) $quote['cost'],
                $key,
                (bool) $draft['save_address'],
                [
                    'fingerprint' => $draft['fingerprint'],
                    'subtotal' => $draft['subtotal'],
                    'shipping_total' => $draft['shipping_total'],
                    'shipping_method' => $draft['shipping_method'],
                    'coupon_code' => $draft['coupon_code'] ?? null,
                ]
            );
        } catch (ValidationException $exception) {
            $oldInput = array_merge(
                $draft['shipping'] ?? [],
                [
                    'shipping_method' =>
                        $draft['shipping_method'] ?? null,
                    'save_address' =>
                        (bool) ($draft['save_address'] ?? false),
                ]
            );

            return redirect()
                ->route('checkout.index')
                ->withErrors($exception->errors())
                ->withInput($oldInput);
        }

        $request->session()->forget($sessionKey);
        $request->session()->forget(
            $this->couponSessionKey($customer)
        );

        return redirect()->route(
            'checkout.success',
            [
                'orderNumber' => $order->order_number,
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | رسید سفارش
    |--------------------------------------------------------------------------
    */

    public function success(
        string $orderNumber
    ): View {

        $customer = $this->customer();

        $order = Order::query()
            ->where('customer_id', $customer->id)
            ->where('order_number', $orderNumber)
            ->with([
                'items',
                'shipments',
                'statusHistory',
            ])
            ->firstOrFail();

        return view(
            'storefront.checkout-success',
            [
                'order' => $order,
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | مشتری احراز هویت‌شده
    |--------------------------------------------------------------------------
    */

    private function customer(): Customer
    {
        $customer = auth('customer')->user();

        abort_unless(
            $customer instanceof Customer
            && $customer->is_active
            && $customer->mobile_verified_at,
            403
        );

        return $customer;
    }

    /*
    |--------------------------------------------------------------------------
    | محاسبه مبلغ سبد فعلی برای اعتبارسنجی کد تخفیف
    |--------------------------------------------------------------------------
    */

    private function currentCartSubtotal(): int
    {
        $cart = $this->carts->current();

        if (! $cart || $cart->items->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => 'سبد خرید شما خالی است.',
            ]);
        }

        $cart->loadMissing('items.product.category');

        $productIds = $cart->items
            ->pluck('product_id')
            ->unique();

        $products = Product::query()
            ->active()
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        if ($products->count() !== $productIds->count()) {
            throw ValidationException::withMessages([
                'cart' => 'برخی محصولات سبد خرید دیگر قابل سفارش نیستند.',
            ]);
        }

        return (int) $cart->items->sum(
            fn ($item) =>
                (int) $products->get($item->product_id)->price
                * (int) $item->quantity
        );
    }

    /*
    |--------------------------------------------------------------------------
    | کلید نگهداری کد تخفیف موقت مشتری در Session
    |--------------------------------------------------------------------------
    */

    private function couponSessionKey(Customer $customer): string
    {
        return 'checkout.coupons.' . $customer->id;
    }

    /*
    |--------------------------------------------------------------------------
    | کلید اختصاصی Session
    |--------------------------------------------------------------------------
    */

    private function draftKey(
        Customer $customer
    ): string {

        return 'checkout.drafts.' . $customer->id;
    }
}