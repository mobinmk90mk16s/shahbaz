@extends('layouts.storefront')

@section('title', 'رسید سفارش | شهباز')

@section('robots', 'noindex,follow')

@section('page-type', 'checkout-success')

@section('page-styles')
<style>
.order-success {
    max-width: 760px;
    margin: 45px auto 80px;
    padding: 0 16px;
    direction: rtl;
}

.success-card {
    background: #fff;
    border: 1px solid #e7e7e7;
    border-radius: 18px;
    padding: 35px;
}

.success-header {
    text-align: center;
    padding: 15px 0 25px;
}

.success-icon {
    width: 76px;
    height: 76px;
    display: grid;
    place-items: center;
    border-radius: 50%;
    margin: 0 auto 20px;
    background: #e7f3e9;
    color: #26733b;
    font-size: 40px;
    font-weight: bold;
}

.success-header h1 {
    font-size: 23px;
    font-weight: 800;
    margin-bottom: 10px;
}

.success-header p {
    color: #777;
    font-size: 13px;
}

.success-number {
    background: #f5f5f2;
    border-radius: 10px;
    padding: 17px;
    margin: 20px 0 25px;
    text-align: center;
}

.success-number small {
    display: block;
    color: #777;
    margin-bottom: 9px;
    font-size: 12px;
}

.success-number strong {
    direction: ltr;
    display: block;
    overflow-wrap: anywhere;
    font-size: 16px;
}

.success-section-title {
    font-size: 16px;
    font-weight: 800;
    margin: 25px 0 12px;
}

.success-row {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 14px 0;
    border-bottom: 1px solid #eee;
    font-size: 13px;
}

.success-row span {
    color: #777;
}

.success-row strong {
    text-align: left;
}

.success-item {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 13px 0;
    border-bottom: 1px solid #eee;
    font-size: 13px;
}

.success-item-meta {
    color: #888;
    font-size: 12px;
    margin-top: 6px;
    line-height: 1.8;
}

.success-total {
    font-size: 17px;
    font-weight: 800;
    border-bottom: none;
    padding-top: 20px;
}

.success-notice {
    background: #f6f6f3;
    border-radius: 9px;
    padding: 15px;
    margin-top: 24px;
    color: #666;
    font-size: 12px;
    line-height: 2;
}

.success-actions {
    display: grid;
    gap: 12px;
    margin-top: 28px;
}

.success-button {
    display: block;
    text-decoration: none;
    text-align: center;
    padding: 15px;
    border-radius: 9px;
    font-family: inherit;
    font-size: 13px;
    font-weight: 700;
}

.success-button.primary {
    background: #202020;
    color: #fff;
}

.success-button.secondary {
    background: #f1f1ef;
    color: #222;
}

@media(max-width: 550px) {
    .success-card {
        padding: 20px;
    }

    .success-header h1 {
        font-size: 20px;
    }

    .success-row {
        font-size: 12px;
    }
}
</style>
@endsection

@section('content')

@php

    $statusLabels = [

        'pending' => 'در انتظار پرداخت',

        'processing' => 'در حال پردازش',

        'confirmed' => 'تأیید شده',

        'cancelled' => 'لغو شده',

        'completed' => 'تکمیل شده',

        'on_hold' => 'متوقف شده',

    ];

    $paymentLabels = [

        'unpaid' => 'پرداخت نشده',

        'pending' => 'در انتظار پرداخت',

        'paid' => 'پرداخت شده',

        'failed' => 'ناموفق',

        'refunded' => 'بازپرداخت شده',

        'partially_refunded' => 'بازپرداخت جزئی',

    ];

    $fulfillmentLabels = [

        'unfulfilled' => 'آماده‌سازی نشده',

        'processing' => 'در حال آماده‌سازی',

        'shipped' => 'ارسال شده',

        'delivered' => 'تحویل داده شده',

        'returned' => 'مرجوع شده',

    ];

@endphp

<main class="order-success">

    <section class="success-card">

        {{-- سربرگ رسید --}}

        <header class="success-header">

            <div class="success-icon">
                ✓
            </div>

            @if($order->status === 'cancelled')

                <h1>این سفارش لغو شده است</h1>

                <p>
                    اطلاعات این سفارش در حساب کاربری شما قابل مشاهده است.
                </p>

            @else

                <h1>سفارش شما با موفقیت ثبت شد</h1>

                <p>
                    از خرید شما از فروشگاه شهباز سپاسگزاریم.
                </p>

            @endif

        </header>

        {{-- شماره سفارش --}}

        <div class="success-number">

            <small>شماره سفارش</small>

            <strong id="order-number">
                {{ $order->order_number }}
            </strong>

        </div>

        {{-- مشخصات سفارش --}}

        <h2 class="success-section-title">
            وضعیت سفارش
        </h2>

        <div class="success-row">

            <span>وضعیت سفارش</span>

            <strong>
                {{ $statusLabels[$order->status] ?? $order->status }}
            </strong>

        </div>

        <div class="success-row">

            <span>وضعیت پرداخت</span>

            <strong>
                {{ $paymentLabels[$order->payment_status] ?? $order->payment_status }}
            </strong>

        </div>

        <div class="success-row">

            <span>وضعیت آماده‌سازی و ارسال</span>

            <strong>
                {{ $fulfillmentLabels[$order->fulfillment_status] ?? $order->fulfillment_status }}
            </strong>

        </div>

        <div class="success-row">

            <span>تاریخ ثبت سفارش</span>

            <strong>
                {{ $order->placed_at?->format('Y/m/d H:i') ?? '—' }}
            </strong>

        </div>

        {{-- اقلام سفارش --}}

        <h2 class="success-section-title">
            محصولات سفارش
        </h2>

        @foreach($order->items as $item)

            <div class="success-item">

                <div>

                    <strong>
                        {{ $item->product_name }}
                    </strong>

                    <div class="success-item-meta">

                        تعداد:
                        {{ $item->quantity }}

                        @if($item->selected_size)
                            | سایز: {{ $item->selected_size }}
                        @endif

                        @if($item->selected_color)
                            | رنگ: {{ $item->selected_color }}
                        @endif

                        <br>

                        قیمت واحد:
                        {{ number_format($item->unit_price) }}
                        تومان

                    </div>

                </div>

                <strong>
                    {{ number_format($item->line_total) }}
                    تومان
                </strong>

            </div>

        @endforeach

        {{-- مبالغ --}}

        <h2 class="success-section-title">
            خلاصه مالی
        </h2>

        <div class="success-row">

            <span>جمع محصولات</span>

            <strong>
                {{ number_format($order->subtotal) }}
                تومان
            </strong>

        </div>

        <div class="success-row">

            <span>تخفیف</span>

            <strong>
                {{ number_format($order->discount_total) }}
                تومان
            </strong>

        </div>

        <div class="success-row">

            <span>هزینه ارسال</span>

            <strong>
                {{ number_format($order->shipping_total) }}
                تومان
            </strong>

        </div>

        <div class="success-row">

            <span>مالیات</span>

            <strong>
                {{ number_format($order->tax_total) }}
                تومان
            </strong>

        </div>

        <div class="success-row success-total">

            <span>مبلغ نهایی</span>

            <strong>
                {{ number_format($order->grand_total) }}
                تومان
            </strong>

        </div>

        {{-- اطلاعات ارسال --}}

        @if($order->shipments->isNotEmpty())

            <h2 class="success-section-title">
                اطلاعات ارسال
            </h2>

            @foreach($order->shipments as $shipment)

                <div class="success-row">

                    <span>روش ارسال</span>

                    <strong>
                        {{ $shipment->service ?: '—' }}
                    </strong>

                </div>

                @if($shipment->tracking_number)

                    <div class="success-row">

                        <span>کد رهگیری</span>

                        <strong>
                            {{ $shipment->tracking_number }}
                        </strong>

                    </div>

                @endif

            @endforeach

        @endif

        {{-- توضیحات --}}

        @if($order->status === 'pending')

            <div class="success-notice">

                سفارش شما ثبت شده و در انتظار پرداخت است.

                در حال حاضر درگاه پرداخت به این مرحله متصل نشده
                و هیچ مبلغی از حساب شما کسر نشده است.

            </div>

        @elseif($order->status === 'cancelled')

            <div class="success-notice">

                علت لغو:

                {{ $order->cancellation_reason ?: 'علت مشخص نشده است.' }}

            </div>

        @endif

        {{-- دکمه‌ها --}}

        <div class="success-actions">

            <a
                href="{{ route('account.index') }}"
                class="success-button primary"
            >
                مشاهده حساب کاربری و سفارش‌ها
            </a>

            <a
                href="{{ route('storefront.home') }}"
                class="success-button secondary"
            >
                بازگشت به فروشگاه
            </a>

        </div>

    </section>

</main>

@endsection
