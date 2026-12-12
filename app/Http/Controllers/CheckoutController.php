<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Services\Cart\CartService;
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
        private readonly OrderService $orders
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

        /*
        |--------------------------------------------------------------------------
        | بازگرداندن تمام انتخاب‌های پیش‌نویس به فرم
        |--------------------------------------------------------------------------
        |
        | روش ارسال و گزینه ذخیره آدرس در ریشه پیش‌نویس نگهداری می‌شوند،
        | نه داخل آرایه shipping. برای نمایش صحیح پس از بازگشت، آن‌ها را
        | به داده‌های فرم اضافه می‌کنیم.
        */

        $shipping = $draft['shipping'] ?? [];

        $shipping['shipping_method'] =
            $draft['shipping_method'] ?? null;

        $shipping['save_address'] =
            (bool) ($draft['save_address'] ?? false);

        $shippingMethods = $this->shippingService->availableMethods();

        return view('storefront.checkout', [

            'cart' => $cart,

            'customer' => $customer,

            'addresses' => $addresses,

            'subtotal' => $subtotal,

            'shipping' => $shipping,

            'shippingMethods' => $shippingMethods,

        ]);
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

        /*
        |--------------------------------------------------------------------------
        | دریافت تعرفه ارسال از سمت سرور
        |--------------------------------------------------------------------------
        */

        $quote = $this->shippingService->quote(
            $data['shipping_method']
        );

        /*
        |--------------------------------------------------------------------------
        | دریافت محصولات فعال
        |--------------------------------------------------------------------------
        */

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

        /*
        |--------------------------------------------------------------------------
        | محاسبه مبلغ محصولات
        |--------------------------------------------------------------------------
        */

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

                'name' =>
                    $product->name,

                'size' =>
                    $item->selected_size,

                'color' =>
                    $item->selected_color,

                'quantity' =>
                    (int) $item->quantity,

                'unit_price' =>
                    (int) $product->price,

                'line_total' =>
                    $lineTotal,

            ];
        }

        /*
        |--------------------------------------------------------------------------
        | ایجاد پیش‌نویس سفارش
        |--------------------------------------------------------------------------
        */

        $draft = [

            'customer_id' =>
                $customer->id,

            'checkout_key' =>
                (string) Str::uuid(),

            'shipping' => [

                'recipient_name' =>
                    $data['recipient_name'],

                'mobile' =>
                    $data['mobile'],

                'province' =>
                    $data['province'],

                'city' =>
                    $data['city'],

                'address_line' =>
                    $data['address_line'],

                'plaque' =>
                    $data['plaque'] ?? null,

                'unit' =>
                    $data['unit'] ?? null,

                'postal_code' =>
                    $data['postal_code'],

                'email' =>
                    $data['email'] ?? null,

                'customer_note' =>
                    $data['customer_note'] ?? null,

            ],

            'shipping_method' =>
                $quote['code'],

            'shipping_label' =>
                $quote['label'],

            'shipping_total' =>
                $quote['cost'],

            'subtotal' =>
                $subtotal,

            'grand_total' =>
                $subtotal + $quote['cost'],

            'save_address' =>
                $request->boolean('save_address'),

            'fingerprint' =>
                OrderService::cartFingerprint(
                    $cart->items,
                    $products
                ),

            'lines' =>
                $lines,

            'expires_at' =>
                now()->addMinutes(15)->timestamp,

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

        /*
        |--------------------------------------------------------------------------
        | بررسی سفارش ثبت‌شده با همان کلید
        |--------------------------------------------------------------------------
        */

        $existingOrder = Order::query()
            ->where('customer_id', $customer->id)
            ->where('checkout_key', $key)
            ->first();

        if ($existingOrder) {

            return redirect()->route(
                'checkout.success',
                [
                    'orderNumber' =>
                        $existingOrder->order_number,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | دریافت پیش‌نویس Session
        |--------------------------------------------------------------------------
        */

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

        /*
        |--------------------------------------------------------------------------
        | اعتبارسنجی مجدد روش ارسال
        |--------------------------------------------------------------------------
        */

        try {

            $quote = $this->shippingService->quote(
                $draft['shipping_method']
            );

            if (
                (int) $quote['cost']
                !== (int) $draft['shipping_total']
            ) {

                throw ValidationException::withMessages([
                    'shipping_method' =>
                        'هزینه ارسال تغییر کرده است. لطفاً سفارش را دوباره بررسی کنید.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | ثبت سفارش از طریق سرویس اصلی
            |--------------------------------------------------------------------------
            */

            $order = $this->orders->placeForCustomer(

                $customer,

                $draft['shipping'],

                (int) $quote['cost'],

                $key,

                (bool) $draft['save_address'],

                [

                    'fingerprint' =>
                        $draft['fingerprint'],

                    'subtotal' =>
                        $draft['subtotal'],

                    'shipping_total' =>
                        $draft['shipping_total'],

                    'shipping_method' =>
                        $draft['shipping_method'],

                ]

            );

        } catch (ValidationException $exception) {

            // هنگام بازگشت به فرم، روش ارسال و تیک ذخیره آدرس نیز حفظ شوند.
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

        /*
        |--------------------------------------------------------------------------
        | حذف پیش‌نویس پس از ثبت موفق
        |--------------------------------------------------------------------------
        */

        $request->session()->forget($sessionKey);

        return redirect()->route(
            'checkout.success',
            [
                'orderNumber' =>
                    $order->order_number,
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
    | کلید اختصاصی Session
    |--------------------------------------------------------------------------
    */

    private function draftKey(
        Customer $customer
    ): string {

        return 'checkout.drafts.' . $customer->id;
    }
}
