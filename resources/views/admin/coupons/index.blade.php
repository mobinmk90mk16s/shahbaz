@extends('admin.layouts.app')

@section('title', 'مدیریت تخفیف‌ها')
@section('breadcrumb', 'تخفیف‌ها')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-products.css') }}">
@endpush

@section('content')

@php
    $faNumber = static fn ($value) => strtr(
        number_format((int) ($value ?? 0)),
        [
            '0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴',
            '5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹',
        ]
    );

    $statusLabels = [
        'all' => 'همه وضعیت‌ها',
        'active' => 'فعال',
        'inactive' => 'غیرفعال',
        'scheduled' => 'زمان‌بندی‌شده',
        'expired' => 'منقضی‌شده',
        'exhausted' => 'ظرفیت تکمیل‌شده',
    ];

    $statCards = [
        ['total', 'کل تخفیف‌ها', '％'],
        ['active', 'تخفیف‌های فعال', '✓'],
        ['inactive', 'غیرفعال', '⊘'],
        ['scheduled', 'زمان‌بندی‌شده', '◷'],
        ['expired', 'منقضی‌شده', '×'],
        ['exhausted', 'ظرفیت تکمیل‌شده', '▣'],
        ['redemptions', 'تعداد کل استفاده', '↗'],
    ];

    $now = now();
@endphp

<div class="products-page" dir="rtl">

    {{-- سربرگ صفحه --}}

    <header class="products-heading">

        <div>

            <div class="eyebrow">
                SHAHBAZ / COUPONS
            </div>

            <h1>مدیریت تخفیف‌ها</h1>

            <p>
                ایجاد، مدیریت و کنترل کدهای تخفیف فروشگاه شهباز
            </p>

        </div>

        <a
            href="{{ route('admin.coupons.create') }}"
            class="product-primary-btn"
        >
            <span>+</span>
            ایجاد کد تخفیف
        </a>

    </header>


    {{-- پیام عملیات --}}

    @if(session('success'))

        <div class="product-alert product-alert-success">
            {{ session('success') }}
        </div>

    @endif

    @if(session('error'))

        <div class="product-alert product-alert-danger">
            {{ session('error') }}
        </div>

    @endif

    @if($errors->any())

        <div class="product-alert product-alert-danger">

            <ul>

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- کارت‌های آماری --}}

    <section style="
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(170px,1fr));
        gap:12px;
    ">

        @foreach($statCards as [$key, $label, $icon])

            <article
                class="products-summary"
                style="width:100%;min-width:0;box-sizing:border-box;"
            >

                <div class="products-summary-icon">
                    {{ $icon }}
                </div>

                <div>

                    <span>{{ $label }}</span>

                    <strong>
                        {{ $faNumber($metrics[$key] ?? 0) }}
                    </strong>

                </div>

            </article>

        @endforeach

    </section>


    {{-- جستجو و فیلتر --}}

    <section class="products-filter-panel">

        <div class="products-filter-heading">

            <div>

                <h2>جستجو و فیلتر تخفیف‌ها</h2>

                <p>
                    کد تخفیف موردنظر را پیدا کنید.
                </p>

            </div>

            <span class="filter-symbol">⌕</span>

        </div>

        <form
            method="GET"
            action="{{ route('admin.coupons.index') }}"
            class="products-filter-form"
        >

            <div class="products-filter-grid">

                <div class="product-field product-search-field">

                    <label for="q">جستجو</label>

                    <input
                        type="search"
                        id="q"
                        name="q"
                        maxlength="120"
                        value="{{ $filters['q'] ?? '' }}"
                        placeholder="نام یا کد تخفیف..."
                    >

                </div>

                <div class="product-field">

                    <label for="status">وضعیت تخفیف</label>

                    <select id="status" name="status">

                        @foreach($statusLabels as $key => $label)

                            <option
                                value="{{ $key }}"
                                @selected(($filters['status'] ?? 'all') === $key)
                            >
                                {{ $label }}
                            </option>

                        @endforeach

                    </select>

                </div>

            </div>

            <div class="products-filter-actions">

                <button
                    type="submit"
                    class="product-primary-btn"
                >
                    اعمال فیلترها
                </button>

                <a
                    href="{{ route('admin.coupons.index') }}"
                    class="product-reset-btn"
                >
                    پاک کردن فیلترها
                </a>

            </div>

        </form>

    </section>


    {{-- جدول تخفیف‌ها --}}

    <section class="products-table-panel">

        <div class="products-table-heading">

            <div>

                <h2>فهرست کدهای تخفیف</h2>

                <p>
                    مدیریت کدهای تخفیف ثبت‌شده در فروشگاه
                </p>

            </div>

            <span class="products-count">

                {{ $faNumber($coupons->total()) }} کد تخفیف

            </span>

        </div>

        <div class="products-table-wrap">

            <table class="products-table">

                <thead>

                    <tr>

                        <th>کد تخفیف</th>
                        <th>نوع تخفیف</th>
                        <th>مقدار تخفیف</th>
                        <th>حداقل خرید</th>
                        <th>سقف تخفیف</th>
                        <th>تعداد استفاده</th>
                        <th>محدودیت مشتری</th>
                        <th>بازه اعتبار</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($coupons as $coupon)

                        @php

                            if (! $coupon->is_active) {

                                $statusText = 'غیرفعال';
                                $statusClass = 'status-inactive';

                            } elseif (
                                $coupon->expires_at
                                && $coupon->expires_at->lt($now)
                            ) {

                                $statusText = 'منقضی‌شده';
                                $statusClass = 'status-inactive';

                            } elseif (
                                $coupon->starts_at
                                && $coupon->starts_at->gt($now)
                            ) {

                                $statusText = 'زمان‌بندی‌شده';
                                $statusClass = 'status-scheduled';

                            } elseif (
                                $coupon->usage_limit !== null
                                && $coupon->used_count >= $coupon->usage_limit
                            ) {

                                $statusText = 'ظرفیت تکمیل‌شده';
                                $statusClass = 'status-inactive';

                            } else {

                                $statusText = 'فعال';
                                $statusClass = 'status-active';

                            }

                        @endphp

                        <tr>

                            {{-- کد و عنوان تخفیف --}}

                            <td>

                                <div class="product-identity">

                                    <div class="product-thumbnail product-no-image">
                                        ％
                                    </div>

                                    <div class="product-identity-info">

                                        <strong dir="ltr">
                                            {{ $coupon->code }}
                                        </strong>

                                        <small>
                                            {{ $coupon->name ?: 'بدون عنوان' }}
                                        </small>

                                    </div>

                                </div>

                            </td>


                            {{-- نوع تخفیف --}}

                            <td>

                                {{ $coupon->type === 'percentage'
                                    ? 'درصدی'
                                    : 'مبلغ ثابت' }}

                            </td>


                            {{-- مقدار تخفیف --}}

                            <td>

                                <div class="product-price">

                                    <strong>

                                        {{ $faNumber($coupon->value) }}

                                        {{ $coupon->type === 'percentage'
                                            ? '٪'
                                            : 'تومان' }}

                                    </strong>

                                </div>

                            </td>


                            {{-- حداقل مبلغ خرید --}}

                            <td>

                                @if($coupon->minimum_order_amount > 0)

                                    {{ $faNumber($coupon->minimum_order_amount) }}
                                    تومان

                                @else

                                    بدون محدودیت

                                @endif

                            </td>


                            {{-- سقف مبلغ تخفیف --}}

                            <td>

                                @if($coupon->maximum_discount !== null)

                                    {{ $faNumber($coupon->maximum_discount) }}
                                    تومان

                                @else

                                    بدون سقف

                                @endif

                            </td>


                            {{-- تعداد استفاده --}}

                            <td>

                                <strong>

                                    {{ $faNumber($coupon->used_count) }}

                                    /

                                    {{ $coupon->usage_limit !== null
                                        ? $faNumber($coupon->usage_limit)
                                        : 'نامحدود' }}

                                </strong>

                                @if($coupon->usage_limit)

                                    <div style="
                                        width:90px;
                                        height:6px;
                                        background:var(--line);
                                        border-radius:20px;
                                        overflow:hidden;
                                        margin-top:8px;
                                    ">

                                        <div style="
                                            height:100%;
                                            background:var(--olive);
                                            width:{{ min(100, ($coupon->used_count / $coupon->usage_limit) * 100) }}%;
                                        "></div>

                                    </div>

                                @endif

                            </td>


                            {{-- محدودیت هر مشتری --}}

                            <td>

                                {{ $coupon->usage_per_user !== null
                                    ? $faNumber($coupon->usage_per_user) . ' بار'
                                    : 'نامحدود' }}

                            </td>


                            {{-- تاریخ اعتبار --}}

                            <td>

                                <div style="
                                    display:grid;
                                    gap:7px;
                                    white-space:nowrap;
                                ">

                                    <small>

                                        شروع:

                                        {{ $coupon->starts_at?->format('Y/m/d H:i') ?? 'فوری' }}

                                    </small>

                                    <small>

                                        پایان:

                                        {{ $coupon->expires_at?->format('Y/m/d H:i') ?? 'بدون انقضا' }}

                                    </small>

                                </div>

                            </td>


                            {{-- وضعیت --}}

                            <td>

                                <span class="product-status {{ $statusClass }}">

                                    {{ $statusText }}

                                </span>

                            </td>


                            {{-- عملیات --}}

                            <td>

                                <div class="product-actions">

                                    <a
                                        href="{{ route('admin.coupons.edit', $coupon) }}"
                                        class="product-action product-action-edit"
                                    >
                                        ویرایش
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.coupons.status', $coupon) }}"
                                        onsubmit="return confirm('وضعیت این کد تخفیف تغییر کند؟');"
                                    >

                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="product-action {{ $coupon->is_active
                                                ? 'product-action-delete'
                                                : 'product-action-view' }}"
                                        >

                                            {{ $coupon->is_active
                                                ? 'غیرفعال‌سازی'
                                                : 'فعال‌سازی' }}

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="10">

                                <div class="products-empty">

                                    <span>％</span>

                                    <strong>
                                        کد تخفیفی یافت نشد
                                    </strong>

                                    <p>
                                        یک کد تخفیف جدید ایجاد کنید یا فیلترها را تغییر دهید.
                                    </p>

                                    <a
                                        href="{{ route('admin.coupons.create') }}"
                                        class="product-primary-btn"
                                    >
                                        ایجاد کد تخفیف
                                    </a>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- صفحه‌بندی --}}

        @if($coupons->hasPages())

            <div class="products-pagination">

                {{ $coupons->links('vendor.pagination.shahbaz') }}

            </div>

        @endif

    </section>

</div>

@endsection