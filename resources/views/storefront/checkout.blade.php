@extends('layouts.storefront')

@section('title', 'تکمیل سفارش | شهباز')

@section('description', 'ثبت اطلاعات ارسال و تکمیل سفارش در فروشگاه شهباز.')

@section('robots', 'noindex,follow')

@section('page-type', 'checkout')

@section('page-styles')
<style>
.checkout-page {
    max-width: 1150px;
    margin: 40px auto 80px;
    padding: 0 18px;
    direction: rtl;
    color: #242424;
}

.checkout-heading {
    margin-bottom: 30px;
}

.checkout-heading h1 {
    font-size: 27px;
    font-weight: 800;
    margin-bottom: 10px;
}

.checkout-heading p {
    color: #777;
    font-size: 14px;
}

.checkout-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 360px;
    gap: 24px;
    align-items: start;
}

.checkout-card {
    background: #fff;
    border: 1px solid #e8e8e8;
    border-radius: 15px;
    padding: 25px;
    margin-bottom: 20px;
}

.checkout-card h2 {
    font-size: 18px;
    font-weight: 800;
    margin-bottom: 22px;
}

.checkout-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 17px;
}

.checkout-field {
    min-width: 0;
}

.checkout-field.full {
    grid-column: 1 / -1;
}

.checkout-field label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 8px;
}

.checkout-field input,
.checkout-field select,
.checkout-field textarea {
    width: 100%;
    min-height: 46px;
    border: 1px solid #dedede;
    border-radius: 8px;
    background: #fff;
    padding: 11px 13px;
    font-family: inherit;
    font-size: 14px;
    outline: none;
    transition: border-color .2s;
}

.checkout-field textarea {
    min-height: 100px;
    resize: vertical;
}

.checkout-field input:focus,
.checkout-field select:focus,
.checkout-field textarea:focus {
    border-color: #222;
}

.checkout-field input::placeholder,
.checkout-field textarea::placeholder {
    color: #aaa;
}

.checkout-error {
    display: block;
    margin-top: 6px;
    color: #c62828;
    font-size: 12px;
}

.checkout-alert {
    background: #fff0f0;
    border: 1px solid #f1caca;
    color: #a12626;
    padding: 14px 18px;
    border-radius: 9px;
    margin-bottom: 20px;
    font-size: 13px;
}

.checkout-alert ul {
    padding-right: 20px;
    margin: 8px 0 0;
}

.checkout-success-alert {
    background: #eef7ef;
    border: 1px solid #cfe5d1;
    color: #285d31;
    padding: 14px 18px;
    border-radius: 9px;
    margin-bottom: 20px;
    font-size: 13px;
}

.saved-address-select {
    margin-bottom: 22px;
}

.checkout-check {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    font-size: 13px;
}

.checkout-check input {
    width: 18px;
    height: 18px;
    accent-color: #222;
}

.checkout-summary {
    position: sticky;
    top: 20px;
}

.checkout-product {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 13px 0;
    border-bottom: 1px solid #eee;
}

.checkout-product-info {
    min-width: 0;
}

.checkout-product-name {
    font-weight: 700;
    font-size: 13px;
}

.checkout-product-meta {
    color: #888;
    font-size: 12px;
    margin-top: 6px;
    line-height: 1.8;
}

.checkout-product-price {
    font-size: 13px;
    font-weight: 700;
    white-space: nowrap;
}

.checkout-price-row {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 13px 0;
    font-size: 13px;
}

.checkout-price-row.total {
    border-top: 1px solid #eee;
    margin-top: 8px;
    padding-top: 20px;
    font-size: 16px;
    font-weight: 800;
}

.checkout-note {
    background: #f7f7f4;
    padding: 13px;
    border-radius: 8px;
    font-size: 12px;
    color: #777;
    line-height: 2;
    margin-top: 18px;
}

.checkout-button {
    width: 100%;
    min-height: 49px;
    border: none;
    border-radius: 9px;
    background: #202020;
    color: #fff;
    font-family: inherit;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    margin-top: 20px;
}

.checkout-button:hover {
    background: #3a3a3a;
}

.checkout-button:disabled {
    opacity: .45;
    cursor: not-allowed;
}

.checkout-back {
    display: block;
    text-align: center;
    margin-top: 17px;
    color: #666;
    text-decoration: none;
    font-size: 13px;
}

.checkout-back:hover {
    color: #111;
}

.checkout-shipping-help {
    font-size: 12px;
    color: #888;
    margin-top: 8px;
}

@media(max-width: 850px) {
    .checkout-layout {
        grid-template-columns: 1fr;
    }

    .checkout-summary {
        position: static;
    }
}

@media(max-width: 550px) {
    .checkout-page {
        margin-top: 25px;
        padding: 0 12px;
    }

    .checkout-heading h1 {
        font-size: 22px;
    }

    .checkout-card {
        padding: 18px;
    }

    .checkout-grid {
        grid-template-columns: 1fr;
    }

    .checkout-field.full {
        grid-column: auto;
    }
}
</style>
@endsection

@section('content')

@php

    $selectedShippingMethod = old(
        'shipping_method',
        $shipping['shipping_method'] ?? array_key_first($shippingMethods)
    );

    $initialShippingCost = (int) (
        $shippingMethods[$selectedShippingMethod]['cost'] ?? 0
    );

    $couponCode = $couponCode ?? null;
    $couponDiscount = (int) ($couponDiscount ?? 0);

@endphp

<main class="checkout-page">

    <header class="checkout-heading">

        <h1>تکمیل سفارش</h1>

        <p>
            اطلاعات دریافت سفارش را وارد کنید تا سفارش شما آماده ثبت شود.
        </p>

    </header>

    @if($errors->any())

        <div class="checkout-alert" role="alert">

            <strong>
                لطفاً موارد زیر را بررسی کنید:
            </strong>

            <ul>

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    @if(session('success'))

        <div class="checkout-success-alert" role="status">
            {{ session('success') }}
        </div>

    @endif

    @if(session('coupon_error'))
        <div class="checkout-alert" role="alert">
            {{ session('coupon_error') }}
        </div>
    @endif

    <form
        action="{{ route('checkout.store') }}"
        method="POST"
        id="checkout-form"
    >

        @csrf

        <div class="checkout-layout">

            <div class="checkout-main">

                {{-- اطلاعات تحویل گیرنده --}}

                <section class="checkout-card">

                    <h2>اطلاعات تحویل‌گیرنده</h2>

                    @if($addresses->isNotEmpty())

                        <div class="checkout-field saved-address-select">

                            <label for="saved_address">
                                انتخاب از آدرس‌های ذخیره‌شده
                            </label>

                            <select id="saved_address">

                                <option value="">
                                    انتخاب آدرس ذخیره‌شده
                                </option>

                                @foreach($addresses as $address)

                                    <option
                                        value="{{ $address->id }}"
                                        data-name="{{ $address->recipient_name }}"
                                        data-mobile="{{ $address->mobile }}"
                                        data-province="{{ $address->province }}"
                                        data-city="{{ $address->city }}"
                                        data-address="{{ $address->address_line }}"
                                        data-plaque="{{ $address->plaque }}"
                                        data-unit="{{ $address->unit }}"
                                        data-postal="{{ $address->postal_code }}"
                                    >

                                        {{ $address->label ?: 'آدرس ذخیره‌شده' }}
                                        -
                                        {{ $address->city }}
                                        -
                                        {{ $address->address_line }}

                                        @if($address->is_default)
                                            (پیش‌فرض)
                                        @endif

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    @endif

                    <div class="checkout-grid">

                        <div class="checkout-field">

                            <label for="recipient_name">
                                نام و نام خانوادگی *
                            </label>

                            <input
                                type="text"
                                id="recipient_name"
                                name="recipient_name"
                                value="{{ old('recipient_name', $shipping['recipient_name'] ?? $customer->name) }}"
                                placeholder="نام تحویل‌گیرنده"
                                autocomplete="name"
                                required
                            >

                            @error('recipient_name')
                                <span class="checkout-error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <div class="checkout-field">

                            <label for="mobile">
                                شماره موبایل *
                            </label>

                            <input
                                type="tel"
                                id="mobile"
                                name="mobile"
                                value="{{ old('mobile', $shipping['mobile'] ?? $customer->mobile) }}"
                                placeholder="09123456789"
                                inputmode="numeric"
                                autocomplete="tel"
                                dir="ltr"
                                required
                            >

                            @error('mobile')
                                <span class="checkout-error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <div class="checkout-field">

                            <label for="province">
                                استان *
                            </label>

                            <input
                                type="text"
                                id="province"
                                name="province"
                                value="{{ old('province', $shipping['province'] ?? '') }}"
                                placeholder="نام استان"
                                required
                            >

                            @error('province')
                                <span class="checkout-error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <div class="checkout-field">

                            <label for="city">
                                شهر *
                            </label>

                            <input
                                type="text"
                                id="city"
                                name="city"
                                value="{{ old('city', $shipping['city'] ?? '') }}"
                                placeholder="نام شهر"
                                required
                            >

                            @error('city')
                                <span class="checkout-error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <div class="checkout-field full">

                            <label for="address_line">
                                آدرس کامل *
                            </label>

                            <textarea
                                id="address_line"
                                name="address_line"
                                placeholder="خیابان، کوچه، پلاک و سایر جزئیات آدرس"
                                required
                            >{{ old('address_line', $shipping['address_line'] ?? '') }}</textarea>

                            @error('address_line')
                                <span class="checkout-error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <div class="checkout-field">

                            <label for="plaque">
                                پلاک
                            </label>

                            <input
                                type="text"
                                id="plaque"
                                name="plaque"
                                value="{{ old('plaque', $shipping['plaque'] ?? '') }}"
                                placeholder="مثلاً ۲۲"
                            >

                            @error('plaque')
                                <span class="checkout-error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <div class="checkout-field">

                            <label for="unit">
                                واحد
                            </label>

                            <input
                                type="text"
                                id="unit"
                                name="unit"
                                value="{{ old('unit', $shipping['unit'] ?? '') }}"
                                placeholder="مثلاً ۳"
                            >

                            @error('unit')
                                <span class="checkout-error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <div class="checkout-field">

                            <label for="postal_code">
                                کد پستی *
                            </label>

                            <input
                                type="text"
                                id="postal_code"
                                name="postal_code"
                                value="{{ old('postal_code', $shipping['postal_code'] ?? '') }}"
                                placeholder="۱۰ رقم"
                                inputmode="numeric"
                                dir="ltr"
                                required
                            >

                            @error('postal_code')
                                <span class="checkout-error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <div class="checkout-field">

                            <label for="email">
                                ایمیل
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email', $shipping['email'] ?? $customer->email) }}"
                                placeholder="example@email.com"
                                dir="ltr"
                            >

                            @error('email')
                                <span class="checkout-error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <div class="checkout-field full">

                            <label for="customer_note">
                                توضیحات سفارش
                            </label>

                            <textarea
                                id="customer_note"
                                name="customer_note"
                                placeholder="توضیحات تکمیلی برای سفارش (اختیاری)"
                            >{{ old('customer_note', $shipping['customer_note'] ?? '') }}</textarea>

                            @error('customer_note')
                                <span class="checkout-error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                    </div>

                </section>

                {{-- روش ارسال --}}

                <section class="checkout-card">

                    <h2>روش ارسال</h2>

                    <div class="checkout-field">

                        <label for="shipping_method">
                            روش ارسال سفارش *
                        </label>

                        <select
                            name="shipping_method"
                            id="shipping_method"
                            required
                            @disabled(empty($shippingMethods))
                        >

                            @forelse($shippingMethods as $code => $method)

                                <option
                                    value="{{ $code }}"
                                    data-cost="{{ $method['cost'] }}"
                                    @selected((string) $selectedShippingMethod === (string) $code)
                                >

                                    {{ $method['label'] }}
                                    -
                                    {{ number_format($method['cost']) }}
                                    تومان

                                </option>

                            @empty

                                <option value="">
                                    در حال حاضر روش ارسالی فعال نیست.
                                </option>

                            @endforelse

                        </select>

                        <p class="checkout-shipping-help">
    هزینه ارسال برای محصول اول ۱۴۰٬۰۰۰ تومان است و برای هر محصول اضافه،
    ۲۰٬۰۰۰ تومان به آن افزوده می‌شود.
</p>

                        @error('shipping_method')
                            <span class="checkout-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

                </section>

                {{-- ذخیره آدرس --}}

                <section class="checkout-card">

                    <label class="checkout-check">

                        <input
                            type="checkbox"
                            name="save_address"
                            value="1"
                            @checked(old(
                                'save_address',
                                $shipping['save_address'] ?? false
                            ))
                        >

                        ذخیره این آدرس در حساب کاربری من

                    </label>

                </section>

            </div>

            {{-- خلاصه سفارش --}}

            <aside class="checkout-summary">

                <section class="checkout-card">

                    <h2>خلاصه سفارش</h2>

                    @foreach($cart->items as $item)

                        <div class="checkout-product">

                            <div class="checkout-product-info">

                                <div class="checkout-product-name">
                                    {{ $item->product->name }}
                                </div>

                                <div class="checkout-product-meta">

                                    تعداد:
                                    {{ $item->quantity }}

                                    @if($item->selected_size)
                                        <br>
                                        سایز: {{ $item->selected_size }}
                                    @endif

                                    @if($item->selected_color)
                                        <br>
                                        رنگ: {{ $item->selected_color }}
                                    @endif

                                </div>

                            </div>

                            <div class="checkout-product-price">

                                {{ number_format(
                                    $item->product->price * $item->quantity
                                ) }}

                                تومان

                            </div>

                        </div>

                    @endforeach

                    <div class="checkout-price-row">

                        <span>جمع محصولات</span>

                        <strong>
                            {{ number_format($subtotal) }}
                            تومان
                        </strong>

                    </div>

                    @if(!empty($couponCode) && $couponDiscount > 0)

                        <div class="checkout-price-row">

                            <span>تخفیف کد {{ $couponCode }}</span>

                            <strong>
                                − {{ number_format($couponDiscount) }}
                                تومان
                            </strong>

                        </div>

                    @endif

                    <div class="checkout-price-row">

                        <span>هزینه ارسال</span>

                        <strong id="checkout-shipping-cost">
                            {{ number_format($initialShippingCost) }}
                            تومان
                        </strong>

                    </div>

                    <div class="checkout-price-row total">

                        <span>مبلغ نهایی</span>

                        <strong id="checkout-grand-total">

                            {{ number_format(
                                max(0, $subtotal - $couponDiscount)
                                + $initialShippingCost
                            ) }}

                            تومان

                        </strong>

                    </div>

                    <div class="checkout-note">

                        مبلغ نهایی پس از بررسی اطلاعات و تأیید سفارش
                        در مرحله بعد نمایش داده می‌شود.

                        در این مرحله هیچ پرداختی انجام نمی‌شود.

                    </div>

                    <button
                        type="submit"
                        class="checkout-button"
                        id="checkout-submit"
                        @disabled(empty($shippingMethods))
                    >

                        بررسی نهایی سفارش

                    </button>

                    <a
                        href="{{ route('cart.index') }}"
                        class="checkout-back"
                    >
                        بازگشت به سبد خرید
                    </a>

                </section>

            </aside>

        </div>

    </form>

</main>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | انتخاب آدرس ذخیره‌شده
    |--------------------------------------------------------------------------
    */

    const addressSelect = document.getElementById(
        'saved_address'
    );

    if (addressSelect) {

        addressSelect.addEventListener('change', function () {

            const option = this.selectedOptions[0];

            if (!option || !option.value) {
                return;
            }

            const fields = {
                recipient_name: 'name',
                mobile: 'mobile',
                province: 'province',
                city: 'city',
                address_line: 'address',
                plaque: 'plaque',
                unit: 'unit',
                postal_code: 'postal',
            };

            Object.entries(fields).forEach(function ([field, key]) {

                const input = document.getElementById(field);

                if (input) {
                    input.value = option.dataset[key] || '';
                }
            });
        });
    }

    /*
    |--------------------------------------------------------------------------
    | محاسبه نمایشی مبلغ ارسال
    |--------------------------------------------------------------------------
    | مبلغ قطعی همچنان در سرور محاسبه می‌شود.
    |--------------------------------------------------------------------------
    */

    const shippingSelect = document.getElementById(
        'shipping_method'
    );

    const shippingCostElement = document.getElementById(
        'checkout-shipping-cost'
    );

    const grandTotalElement = document.getElementById(
        'checkout-grand-total'
    );

    const subtotal = {{ (int) $subtotal }};
    const couponDiscount = {{ (int) $couponDiscount }};

    function updateCheckoutTotal() {

        if (!shippingSelect) {
            return;
        }

        const option = shippingSelect.selectedOptions[0];

        const cost = Number(
            option?.dataset.cost || 0
        );

        const formatter = new Intl.NumberFormat('fa-IR');

        if (shippingCostElement) {
            shippingCostElement.textContent =
                formatter.format(cost) + ' تومان';
        }

        if (grandTotalElement) {
            grandTotalElement.textContent =
                formatter.format(
                    Math.max(0, subtotal - couponDiscount) + cost
                ) + ' تومان';
        }
    }

    shippingSelect?.addEventListener(
        'change',
        updateCheckoutTotal
    );

    updateCheckoutTotal();

});
</script>
@endpush