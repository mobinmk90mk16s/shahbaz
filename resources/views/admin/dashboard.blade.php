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
            <span class="stat-icon">▤</span>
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
                <span class="stat-icon">⌁</span>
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