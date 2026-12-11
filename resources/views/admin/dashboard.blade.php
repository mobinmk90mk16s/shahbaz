@extends('admin.layouts.app')

@section('title', 'داشبورد مدیریت')

@section('breadcrumb', 'داشبورد')

@section('content')

@php

    $faNumber = static function ($value): string {
        return strtr(
            number_format((float) ($value ?? 0)),
            [
                '0' => '۰',
                '1' => '۱',
                '2' => '۲',
                '3' => '۳',
                '4' => '۴',
                '5' => '۵',
                '6' => '۶',
                '7' => '۷',
                '8' => '۸',
                '9' => '۹',
            ]
        );
    };

    $statusLabels = [
        'pending' => 'در انتظار بررسی',
        'processing' => 'در حال پردازش',
        'confirmed' => 'تأیید شده',
        'shipped' => 'ارسال شده',
        'delivered' => 'تحویل شده',
        'cancelled' => 'لغو شده',
        'canceled' => 'لغو شده',
        'refunded' => 'بازپرداخت شده',
        'returned' => 'مرجوع شده',
    ];

    $statusClasses = [
        'pending' => 'warn',
        'processing' => 'warn',
        'confirmed' => '',
        'shipped' => 'warn',
        'delivered' => '',
        'cancelled' => 'danger',
        'canceled' => 'danger',
        'refunded' => 'danger',
        'returned' => 'danger',
    ];

    $paymentLabels = [
        'paid' => 'پرداخت شده',
        'pending' => 'در انتظار پرداخت',
        'unpaid' => 'پرداخت نشده',
        'failed' => 'پرداخت ناموفق',
        'refunded' => 'بازپرداخت شده',
    ];

@endphp

<style>
    .low-stock-panel {
        margin-top: 24px;
        overflow: hidden;
    }

    .low-stock-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .low-stock-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .low-stock-heading-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #f5eee1;
        color: #94723d;
        font-size: 20px;
        flex-shrink: 0;
    }

    .low-stock-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 30px;
        padding: 0 10px;
        border-radius: 20px;
        background: #f5eee1;
        color: #94723d;
        font-size: 12px;
        font-weight: 700;
    }

    .low-stock-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-top: 20px;
    }

    .low-stock-item {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
        padding: 13px;
        border: 1px solid #eeeae2;
        border-radius: 15px;
        background: #fffefa;
        transition: border-color .2s ease, transform .2s ease;
    }

    .low-stock-item:hover {
        border-color: #c9b991;
        transform: translateY(-2px);
    }

    .low-stock-image {
        width: 66px;
        height: 76px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border-radius: 11px;
        background: #f3f0e9;
        color: #a49a85;
        font-size: 24px;
    }

    .low-stock-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .low-stock-info {
        flex: 1;
        min-width: 0;
    }

    .low-stock-product-name {
        margin: 0 0 7px;
        overflow: hidden;
        color: #34372d;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.8;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .low-stock-product-sku {
        margin-bottom: 9px;
        color: #999486;
        font-size: 11px;
    }

    .low-stock-quantity {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        border-radius: 8px;
        background: #f7f1e5;
        color: #94723d;
        font-size: 11px;
        font-weight: 700;
    }

    .low-stock-quantity.empty {
        background: #fbeaea;
        color: #b64c4c;
    }

    .low-stock-edit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        border: 1px solid #eae5da;
        border-radius: 10px;
        color: #77745f;
        text-decoration: none;
        font-size: 15px;
        transition: all .2s ease;
    }

    .low-stock-edit:hover {
        border-color: #a39a70;
        background: #f4f1e8;
        color: #555b3d;
    }

    .low-stock-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 35px 15px;
        margin-top: 18px;
        border: 1px dashed #ded9cc;
        border-radius: 14px;
        background: #fcfbf7;
        color: #888575;
        text-align: center;
    }

    .low-stock-empty-icon {
        font-size: 28px;
        color: #9c9b78;
    }

    .low-stock-empty strong {
        color: #555747;
        font-size: 13px;
    }

    .low-stock-empty span {
        font-size: 11px;
    }

    .low-stock-footer {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-top: 17px;
        padding-top: 13px;
        border-top: 1px solid #f0ede6;
        color: #999486;
        font-size: 11px;
        line-height: 1.8;
    }

    @media (max-width: 850px) {
        .low-stock-list {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 520px) {
        .low-stock-item {
            gap: 10px;
            padding: 10px;
        }

        .low-stock-image {
            width: 58px;
            height: 68px;
        }

        .low-stock-product-name {
            font-size: 12px;
        }

        .low-stock-edit {
            width: 31px;
            height: 31px;
        }
    }
</style>

<div class="heading">

    <div>

        <div class="eyebrow">
            SHAHBAZ / پنل مدیریت
        </div>

        <h1>
            سلام، {{ auth()->user()->name }}
        </h1>

        <p>
            اینجا می‌توانی وضعیت فعلی فروشگاه شهباز را مشاهده کنی.
        </p>

    </div>

    <div class="actions">

        <a
            href="{{ route('admin.dashboard') }}"
            class="btn"
        >
            ↻ بروزرسانی اطلاعات
        </a>

    </div>

</div>


{{-- آمار اصلی --}}

<div class="stats">

    <div class="stat">

        <div class="stat-label">
            کل سفارش‌ها
            <span class="stat-icon">¤</span>
        </div>

        <div class="stat-value">
            {{ $faNumber($metrics['orders_total'] ?? 0) }}
        </div>

        <div class="stat-foot">
            مجموع سفارش‌های ثبت‌شده
        </div>

    </div>


    <div class="stat">

        <div class="stat-label">
            سفارش‌های در انتظار
            <span class="stat-icon">◷</span>
        </div>

        <div class="stat-value">
            {{ $faNumber($metrics['orders_new'] ?? 0) }}
        </div>

        <div class="stat-foot">
            سفارش‌های نیازمند بررسی
        </div>

    </div>


    <div class="stat">

        <div class="stat-label">
            سفارش‌های امروز
            <span class="stat-icon">▦</span>
        </div>

        <div class="stat-value">
            {{ $faNumber($metrics['orders_today'] ?? 0) }}
        </div>

        <div class="stat-foot">
            سفارش‌های ثبت‌شده امروز
        </div>

    </div>


    @if (! $isOrderStaffOnly)

        <div class="stat">

            <div class="stat-label">
                فروش امروز
                <span class="stat-icon">↗</span>
            </div>

            <div class="stat-value">
                {{ $faNumber($metrics['sales_today'] ?? 0) }}
            </div>

            <div class="stat-foot">
                مجموع سفارش‌های پرداخت‌شده امروز
            </div>

        </div>


        <div class="stat">

            <div class="stat-label">
                فروش این ماه
                <span class="stat-icon">◈</span>
            </div>

            <div class="stat-value">
                {{ $faNumber($metrics['sales_month'] ?? 0) }}
            </div>

            <div class="stat-foot">
                مجموع سفارش‌های پرداخت‌شده این ماه
            </div>

        </div>


        <div class="stat">

            <div class="stat-label">
                محصولات فعال
                <span class="stat-icon">◇</span>
            </div>

            <div class="stat-value">
                {{ $faNumber($metrics['products_active'] ?? 0) }}
            </div>

            <div class="stat-foot">
                محصولات فعال فروشگاه
            </div>

        </div>


        <div class="stat">

            <div class="stat-label">
                محصولات ناموجود
                <span class="stat-icon">!</span>
            </div>

            <div class="stat-value">
                {{ $faNumber($metrics['products_out_of_stock'] ?? 0) }}
            </div>

            <div class="stat-foot">
                اقلام بدون موجودی قابل عرضه
            </div>

        </div>


        <div class="stat">

            <div class="stat-label">
                موجودی رو به اتمام
                <span class="stat-icon">⌛</span>
            </div>

            <div class="stat-value">
                {{ $faNumber($metrics['products_low_stock'] ?? 0) }}
            </div>

            <div class="stat-foot">
                اقلام زیر حداقل موجودی
            </div>

        </div>

    @endif

</div>


{{-- خلاصه وضعیت --}}

<div class="grid-main">

    @if (! $isOrderStaffOnly)

        <section class="panel">

            <div class="panel-head">

                <div>
                    <div class="panel-title">
                        خلاصه فروش
                    </div>

                    <div class="sub">
                        آمار مبالغ سفارش‌های پرداخت‌شده
                    </div>
                </div>

                <span class="badge">
                    اطلاعات واقعی
                </span>

            </div>


            <div class="sales-summary">

                <div class="sales-summary-row">

                    <div>
                        <span>فروش امروز</span>

                        <small>
                            سفارش‌های پرداخت‌شده امروز
                        </small>
                    </div>

                    <strong>
                        {{ $faNumber($metrics['sales_today'] ?? 0) }}
                    </strong>

                </div>


                <div class="sales-summary-row">

                    <div>
                        <span>فروش ماه جاری</span>

                        <small>
                            از ابتدای ماه تا امروز
                        </small>
                    </div>

                    <strong>
                        {{ $faNumber($metrics['sales_month'] ?? 0) }}
                    </strong>

                </div>

            </div>

            <p class="dashboard-note">
                مبالغ طبق واحد پول ذخیره‌شده در سفارش‌ها نمایش داده می‌شوند.
                نمودار روند فروش را پس از آماده‌سازی آمار روزانه اضافه می‌کنیم.
            </p>

        </section>


        <section class="panel">

            <div class="panel-head">

                <div>
                    <div class="panel-title">
                        وضعیت موجودی
                    </div>

                    <div class="sub">
                        آخرین آمار موجودی محصولات
                    </div>
                </div>

            </div>


            <div class="inventory-summary">

                <div class="inventory-summary-row">
                    <span>محصولات فعال</span>

                    <strong>
                        {{ $faNumber($metrics['products_active'] ?? 0) }}
                    </strong>
                </div>


                <div class="inventory-summary-row">
                    <span>موجودی رو به اتمام</span>

                    <strong class="warning-text">
                        {{ $faNumber($metrics['products_low_stock'] ?? 0) }}
                    </strong>
                </div>


                <div class="inventory-summary-row">
                    <span>محصولات ناموجود</span>

                    <strong class="danger-text">
                        {{ $faNumber($metrics['products_out_of_stock'] ?? 0) }}
                    </strong>
                </div>

            </div>

        </section>

    @else

        <section class="panel">

            <div class="panel-head">
                <div>
                    <div class="panel-title">
                        وضعیت سفارش‌ها
                    </div>

                    <div class="sub">
                        خلاصه سفارش‌های فروشگاه
                    </div>
                </div>
            </div>

            <div class="inventory-summary">

                <div class="inventory-summary-row">
                    <span>کل سفارش‌ها</span>

                    <strong>
                        {{ $faNumber($metrics['orders_total'] ?? 0) }}
                    </strong>
                </div>

                <div class="inventory-summary-row">
                    <span>در انتظار بررسی</span>

                    <strong class="warning-text">
                        {{ $faNumber($metrics['orders_new'] ?? 0) }}
                    </strong>
                </div>

                <div class="inventory-summary-row">
                    <span>سفارش‌های امروز</span>

                    <strong>
                        {{ $faNumber($metrics['orders_today'] ?? 0) }}
                    </strong>
                </div>

            </div>

        </section>

    @endif

</div>


{{-- محصولات تک‌مانده --}}

@if (! $isOrderStaffOnly)

    <section class="panel low-stock-panel">

        <div class="panel-head low-stock-header">

            <div class="low-stock-heading">

                <div class="low-stock-heading-icon">
                    !
                </div>

                <div>

                    <div class="panel-title">
                        محصولات تک‌مانده
                    </div>

                    <div class="sub">
                        محصولاتی که حداکثر دو عدد موجودی قابل‌فروش دارند
                    </div>

                </div>

            </div>

            <span class="low-stock-count">
                {{ $faNumber($lowStockProducts->count()) }} محصول
            </span>

        </div>


        @if ($lowStockProducts->isNotEmpty())

            <div class="low-stock-list">

                @foreach ($lowStockProducts as $product)

                    @php
                        $availableQuantity = $product->inventory
                            ? $product->inventory->available_quantity
                            : 0;
                    @endphp

                    <article class="low-stock-item">

                        <div class="low-stock-image">

                            @if ($product->image_path)

                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::url($product->image_path) }}"
                                    alt="{{ $product->image_alt ?: $product->name }}"
                                    loading="lazy"
                                >

                            @else

                                <span>◇</span>

                            @endif

                        </div>


                        <div class="low-stock-info">

                            <h3 class="low-stock-product-name">
                                {{ $product->name }}
                            </h3>

                            <div class="low-stock-product-sku">

                                کد کالا:
                                {{ $product->sku ?: 'ثبت نشده' }}

                            </div>

                            <span class="low-stock-quantity {{ $availableQuantity <= 0 ? 'empty' : '' }}">

                                @if ($availableQuantity <= 0)

                                    ناموجود

                                @else

                                    {{ $faNumber($availableQuantity) }}
                                    عدد باقی‌مانده

                                @endif

                            </span>

                        </div>


                        <a
                            href="{{ route('admin.products.edit', $product) }}"
                            class="low-stock-edit"
                            title="ویرایش محصول"
                            aria-label="ویرایش محصول {{ $product->name }}"
                        >
                            ↗
                        </a>

                    </article>

                @endforeach

            </div>

        @else

            <div class="low-stock-empty">

                <div class="low-stock-empty-icon">
                    ✓
                </div>

                <strong>
                    همه محصولات موجودی مناسبی دارند
                </strong>

                <span>
                    در حال حاضر محصول فعالی با موجودی قابل‌فروش حداکثر دو عدد وجود ندارد.
                </span>

            </div>

        @endif


        <div class="low-stock-footer">
            <span>ⓘ</span>

            موجودی قابل‌فروش پس از کسر تعداد رزروشده محاسبه شده است.
            این فهرست فعلاً مخصوص پنل مدیریت است.
        </div>

    </section>

@endif


{{-- آخرین سفارش‌ها --}}

<section class="panel latest-orders-panel">

    <div class="panel-head">

        <div>

            <div class="panel-title">
                آخرین سفارش‌ها
            </div>

            <div class="sub">
                آخرین سفارش‌های ثبت‌شده در فروشگاه
            </div>

        </div>

        <span class="badge">
            {{ $faNumber($latestOrders->count()) }} سفارش
        </span>

    </div>


    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>شماره سفارش</th>
                    <th>نام مشتری</th>
                    <th>شماره موبایل</th>
                    <th>مبلغ سفارش</th>
                    <th>وضعیت سفارش</th>
                    <th>وضعیت پرداخت</th>
                    <th>تاریخ ثبت</th>
                </tr>
            </thead>


            <tbody>

                @forelse ($latestOrders as $order)

                    @php
                        $orderStatus = (string) $order->status;
                        $paymentStatus = (string) $order->payment_status;

                        $orderStatusLabel = $statusLabels[$orderStatus] ?? 'نامشخص';
                        $orderStatusClass = $statusClasses[$orderStatus] ?? 'warn';

                        $paymentStatusLabel = $paymentLabels[$paymentStatus] ?? 'نامشخص';
                    @endphp

                    <tr>

                        <td>
                            <strong>
                                {{ $order->order_number ?: '#' . $order->id }}
                            </strong>
                        </td>

                        <td>
                            {{ $order->customer_name ?: 'مشتری فروشگاه' }}
                        </td>

                        <td>
                            {{ $order->customer_mobile ?: '—' }}
                        </td>

                        <td>
                            {{ $faNumber($order->grand_total) }}
                        </td>

                        <td>
                            <span class="badge {{ $orderStatusClass }}">
                                {{ $orderStatusLabel }}
                            </span>
                        </td>

                        <td>
                            <span class="badge {{ $paymentStatus === 'paid' ? '' : 'warn' }}">
                                {{ $paymentStatusLabel }}
                            </span>
                        </td>

                        <td>
                            {{ $order->created_at?->format('Y/m/d') ?? '—' }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                هنوز سفارشی ثبت نشده است.
                            </div>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</section>

@endsection