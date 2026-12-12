@extends('admin.layouts.app')

@section('title', 'مدیریت مرجوعی کالا')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-orders.css') }}">
@endpush

@section('content')

@php
    $faNumber = fn ($number) => strtr(
        (string) number_format((float) ($number ?? 0)),
        [
            '0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴',
            '5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹'
        ]
    );

    $statusClasses = [
        'pending' => 'warning',
        'approved' => 'info',
        'received' => 'success',
        'rejected' => 'danger',
        'cancelled' => 'muted',
    ];

    $statCards = [
        ['total', 'کل درخواست‌ها', '↩', ''],
        ['pending', 'در انتظار بررسی', '◷', 'warning'],
        ['approved', 'تأیید شده', '✓', 'info'],
        ['received', 'دریافت شده', '▣', 'success'],
        ['restocked', 'بازگشتی به انبار', '↗', 'purple'],
    ];
@endphp

<div class="orders-page" dir="rtl">

    <header class="orders-header">
        <div>
            <div class="orders-breadcrumb">
                پنل مدیریت <span>/</span> مرجوعی کالا
            </div>

            <h1>مدیریت مرجوعی کالا</h1>

            <p>
                بررسی درخواست‌ها، تأیید مرجوعی و ثبت دریافت کالا
            </p>
        </div>

        <div class="orders-header-icon">↩</div>
    </header>

    @if(session('success'))
        <div class="orders-alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="orders-alert danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="orders-alert danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- آمار مرجوعی‌ها --}}

    <section class="orders-stats">

        @foreach($statCards as [$key, $label, $icon, $class])

            <article class="orders-stat">

                <span class="orders-stat-icon {{ $class }}">
                    {{ $icon }}
                </span>

                <div>
                    <small>{{ $label }}</small>

                    <strong>
                        {{ $faNumber($metrics[$key] ?? 0) }}
                    </strong>
                </div>

            </article>

        @endforeach

    </section>

    {{-- فهرست درخواست‌ها --}}

    <section class="orders-panel">

        <div class="orders-panel-heading">

            <div>
                <h2>فهرست درخواست‌های مرجوعی</h2>

                <p>
                    برای بررسی درخواست، وارد جزئیات آن شوید.
                </p>
            </div>

            <span class="orders-total-count">
                {{ $faNumber($returns->total()) }} درخواست
            </span>

        </div>

        {{-- جستجو و فیلتر --}}

        <form
            method="GET"
            action="{{ route('admin.returns.index') }}"
            class="orders-filters"
        >

            <div class="orders-search">

                <span>⌕</span>

                <input
                    type="search"
                    name="q"
                    maxlength="120"
                    value="{{ $search }}"
                    placeholder="شماره مرجوعی، سفارش یا نام مشتری..."
                >

            </div>

            <select name="status">

                <option value="">
                    همه وضعیت‌ها
                </option>

                @foreach($statusLabels as $value => $label)

                    <option
                        value="{{ $value }}"
                        @selected($status === $value)
                    >
                        {{ $label }}
                    </option>

                @endforeach

            </select>

            <button type="submit" class="orders-filter-button">
                جستجو
            </button>

            <a
                href="{{ route('admin.returns.index') }}"
                class="orders-reset-button"
            >
                حذف فیلترها
            </a>

        </form>

        {{-- جدول درخواست‌ها --}}

        <div class="orders-table-wrap">

            <table class="orders-table">

                <thead>
                    <tr>
                        <th>شماره مرجوعی</th>
                        <th>شماره سفارش</th>
                        <th>مشتری</th>
                        <th>محصول</th>
                        <th>تعداد</th>
                        <th>وضعیت</th>
                        <th>تاریخ ثبت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($returns as $return)

                        <tr>

                            <td>
                                <strong class="orders-number">
                                    {{ $return->return_number }}
                                </strong>
                            </td>

                            <td>
                                <span class="orders-number">
                                    {{ $return->order?->order_number ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <strong>
                                    {{ $return->customer?->name ?? '—' }}
                                </strong>

                                <small class="orders-muted">
                                    {{ $return->customer?->mobile ?? '—' }}
                                </small>
                            </td>

                            <td>

                                <div class="orders-product-cell">

                                    @if($return->item?->product_image)

                                        <img
                                            src="{{ asset($return->item->product_image) }}"
                                            alt="{{ $return->item->product_name }}"
                                            loading="lazy"
                                        >

                                    @else

                                        <span class="orders-product-placeholder">
                                            ◇
                                        </span>

                                    @endif

                                    <div>

                                        <strong>
                                            {{ $return->item?->product_name ?? '—' }}
                                        </strong>

                                        <small class="orders-muted">
                                            سایز:
                                            {{ $return->item?->selected_size ?? '—' }}

                                            |

                                            رنگ:
                                            {{ $return->item?->selected_color ?? '—' }}
                                        </small>

                                    </div>

                                </div>

                            </td>

                            <td>
                                {{ $faNumber($return->quantity) }}
                            </td>

                            <td>

                                <span class="orders-badge {{ $statusClasses[$return->status] ?? 'muted' }}">

                                    {{ $statusLabels[$return->status] ?? 'نامشخص' }}

                                </span>

                            </td>

                            <td>
                                {{ $return->created_at?->format('Y/m/d') ?? '—' }}
                            </td>

                            <td>

                                <a
                                    href="{{ route('admin.returns.show', $return) }}"
                                    class="orders-view-link"
                                >
                                    مشاهده و بررسی ←
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8">

                                <div class="orders-empty">

                                    <span>↩</span>

                                    <strong>
                                        درخواست مرجوعی یافت نشد
                                    </strong>

                                    <small>
                                        درخواست‌های منطبق با فیلترها در این قسمت نمایش داده می‌شوند.
                                    </small>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($returns->hasPages())

            <div class="orders-pagination">
                {{ $returns->links() }}
            </div>

        @endif

    </section>

</div>

@endsection