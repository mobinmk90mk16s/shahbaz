@extends('admin.layouts.app')

@section('title', 'مدیریت سفارش‌ها')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-orders.css') }}">
@endpush

@section('content')

@php
    $faNumber = fn ($number) => strtr(
        (string) $number,
        ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']
    );

    $statusLabels = [
        'pending' => 'در انتظار بررسی',
        'confirmed' => 'تأیید شده',
        'processing' => 'در حال آماده‌سازی',
        'shipped' => 'ارسال شده',
        'completed' => 'تکمیل شده',
        'cancelled' => 'لغو شده',
        'on_hold' => 'متوقف شده',
    ];

    $statusClasses = [
        'pending' => 'warning',
        'confirmed' => 'info',
        'processing' => 'info',
        'shipped' => 'purple',
        'completed' => 'success',
        'cancelled' => 'danger',
        'on_hold' => 'muted',
    ];

    $paymentLabels = [
        'unpaid' => 'پرداخت نشده',
        'pending' => 'در انتظار پرداخت',
        'paid' => 'پرداخت شده',
        'failed' => 'ناموفق',
        'refunded' => 'بازپرداخت شده',
        'partially_refunded' => 'بازپرداخت جزئی',
    ];

    $paymentClasses = [
        'paid' => 'success',
        'unpaid' => 'warning',
        'pending' => 'warning',
        'failed' => 'danger',
        'refunded' => 'muted',
        'partially_refunded' => 'purple',
    ];

    $fulfillmentLabels = [
        'unfulfilled' => 'آماده‌سازی نشده',
        'processing' => 'در حال آماده‌سازی',
        'shipped' => 'ارسال شده',
        'delivered' => 'تحویل شده',
        'returned' => 'مرجوع شده',
    ];
@endphp

<div class="orders-page" dir="rtl">

    <header class="orders-header">
        <div>
            <div class="orders-breadcrumb">پنل مدیریت <span>/</span> سفارش‌ها</div>
            <h1>مدیریت سفارش‌ها</h1>
            <p>مشاهده، بررسی و پیگیری چرخه سفارش‌های فروشگاه</p>
        </div>

        <div class="orders-header-icon">▤</div>
    </header>

    @if(session('success'))
        <div class="orders-alert success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="orders-alert danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="orders-alert danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="orders-stats">
        <article class="orders-stat">
            <span class="orders-stat-icon">▤</span>
            <div>
                <small>کل سفارش‌ها</small>
                <strong>{{ $faNumber($metrics['total'] ?? 0) }}</strong>
            </div>
        </article>

        <article class="orders-stat">
            <span class="orders-stat-icon warning">◷</span>
            <div>
                <small>در انتظار بررسی</small>
                <strong>{{ $faNumber($metrics['pending'] ?? 0) }}</strong>
            </div>
        </article>

        <article class="orders-stat">
            <span class="orders-stat-icon info">◌</span>
            <div>
                <small>در حال آماده‌سازی</small>
                <strong>{{ $faNumber($metrics['processing'] ?? 0) }}</strong>
            </div>
        </article>

        <article class="orders-stat">
            <span class="orders-stat-icon purple">➜</span>
            <div>
                <small>ارسال‌شده</small>
                <strong>{{ $faNumber($metrics['shipped'] ?? 0) }}</strong>
            </div>
        </article>

        <article class="orders-stat">
            <span class="orders-stat-icon success">▣</span>
            <div>
                <small>ثبت‌شده امروز</small>
                <strong>{{ $faNumber($metrics['today'] ?? 0) }}</strong>
            </div>
        </article>
    </section>

    <section class="orders-panel">

        <div class="orders-panel-heading">
            <div>
                <h2>فهرست سفارش‌ها</h2>
                <p>برای مشاهده اقلام، اطلاعات مشتری و عملیات هر سفارش وارد جزئیات شوید.</p>
            </div>
            <span class="orders-total-count">{{ $faNumber($orders->total()) }} سفارش</span>
        </div>

        <form
            method="GET"
            action="{{ route('admin.orders.index') }}"
            class="orders-filters"
        >
            <div class="orders-search">
                <span>⌕</span>
                <input
                    type="text"
                    name="q"
                    value="{{ $filters['q'] ?? '' }}"
                    placeholder="شماره سفارش، نام یا موبایل مشتری..."
                >
            </div>

            <select name="status">
                <option value="">همه وضعیت‌های سفارش</option>
                @foreach($statusLabels as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <select name="payment_status">
                <option value="">همه وضعیت‌های پرداخت</option>
                @foreach($paymentLabels as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['payment_status'] ?? '') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <select name="fulfillment_status">
                <option value="">همه وضعیت‌های ارسال</option>
                @foreach($fulfillmentLabels as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['fulfillment_status'] ?? '') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <input
                type="date"
                name="date_from"
                value="{{ $filters['date_from'] ?? '' }}"
                aria-label="از تاریخ"
            >

            <input
                type="date"
                name="date_to"
                value="{{ $filters['date_to'] ?? '' }}"
                aria-label="تا تاریخ"
            >

            <select name="sort">
                <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>جدیدترین</option>
                <option value="oldest" @selected(($filters['sort'] ?? '') === 'oldest')>قدیمی‌ترین</option>
                <option value="amount_desc" @selected(($filters['sort'] ?? '') === 'amount_desc')>بیشترین مبلغ</option>
                <option value="amount_asc" @selected(($filters['sort'] ?? '') === 'amount_asc')>کمترین مبلغ</option>
            </select>

            <button type="submit" class="orders-filter-button">اعمال فیلتر</button>
            <a href="{{ route('admin.orders.index') }}" class="orders-reset-button">پاک‌کردن</a>
        </form>

        <div class="orders-table-wrap">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>شماره سفارش</th>
                        <th>مشتری</th>
                        <th>اقلام</th>
                        <th>مبلغ کل</th>
                        <th>وضعیت سفارش</th>
                        <th>پرداخت</th>
                        <th>آماده‌سازی و ارسال</th>
                        <th>تاریخ ثبت</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)
                        @php
                            $status = (string) $order->status;
                            $paymentStatus = (string) $order->payment_status;
                            $fulfillmentStatus = (string) $order->fulfillment_status;
                        @endphp

                        <tr>
                            <td>
                                <strong class="orders-number">{{ $order->order_number }}</strong>
                                <small class="orders-row-id">شناسه: {{ $faNumber($order->id) }}</small>
                            </td>

                            <td>
                                <strong>{{ $order->customer_name }}</strong>
                                <small class="orders-muted" dir="ltr">{{ $order->customer_mobile }}</small>
                            </td>

                            <td>
                                <strong>{{ $faNumber($order->items->count()) }} ردیف</strong>
                                <small class="orders-muted">
                                    {{ $faNumber($order->items->sum('quantity')) }} عدد کالا
                                </small>
                            </td>

                            <td>
                                <strong class="orders-price">{{ number_format($order->grand_total) }}</strong>
                                <small class="orders-muted">تومان</small>
                            </td>

                            <td>
                                <span class="orders-badge {{ $statusClasses[$status] ?? 'muted' }}">
                                    {{ $statusLabels[$status] ?? $status }}
                                </span>
                            </td>

                            <td>
                                <span class="orders-badge {{ $paymentClasses[$paymentStatus] ?? 'muted' }}">
                                    {{ $paymentLabels[$paymentStatus] ?? $paymentStatus }}
                                </span>
                            </td>

                            <td>
                                <span class="orders-fulfillment">
                                    {{ $fulfillmentLabels[$fulfillmentStatus] ?? $fulfillmentStatus }}
                                </span>
                            </td>

                            <td>
                                <strong>{{ $order->created_at?->format('Y/m/d') ?? '—' }}</strong>
                                <small class="orders-muted">{{ $order->created_at?->format('H:i') ?? '' }}</small>
                            </td>

                            <td>
                                <a
                                    href="{{ route('admin.orders.show', $order) }}"
                                    class="orders-view-link"
                                >جزئیات <span>←</span></a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="orders-empty">
                                    <span>▤</span>
                                    <strong>سفارشی پیدا نشد</strong>
                                    <small>فیلترها را تغییر دهید یا بعداً دوباره بررسی کنید.</small>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="orders-pagination">
                {{ $orders->links() }}
            </div>
        @endif

    </section>
</div>

@endsection