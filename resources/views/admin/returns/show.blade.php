@extends('admin.layouts.app')

@section('title', 'جزئیات مرجوعی ' . $orderReturn->return_number)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-orders.css') }}">
@endpush

@section('content')

@php
    $return = $orderReturn;
    $order = $return->order;
    $item = $return->item;
    $customer = $return->customer;
    $product = $item?->product;
    $inventory = $product?->inventory;

    $statusClasses = [
        'pending' => 'warning',
        'approved' => 'info',
        'received' => 'success',
        'rejected' => 'danger',
        'cancelled' => 'muted',
    ];
@endphp

<div class="orders-page" dir="rtl">

    {{-- عنوان صفحه --}}

    <header class="orders-header orders-detail-header">

        <div>

            <div class="orders-breadcrumb">

                <a href="{{ route('admin.returns.index') }}">
                    مرجوعی کالا
                </a>

                <span>/</span>

                جزئیات درخواست

            </div>

            <h1>جزئیات درخواست مرجوعی</h1>

            <p dir="ltr">
                {{ $return->return_number }}
            </p>

        </div>

        <a
            href="{{ route('admin.returns.index') }}"
            class="orders-back-link"
        >
            بازگشت به مرجوعی‌ها
        </a>

    </header>


    {{-- پیام عملیات --}}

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


    {{-- خلاصه وضعیت مرجوعی --}}

    <section class="orders-detail-summary">

        <div>

            <small>وضعیت درخواست</small>

            <span class="orders-badge {{ $statusClasses[$return->status] ?? 'muted' }}">

                {{ $statusLabels[$return->status] ?? 'نامشخص' }}

            </span>

        </div>

        <div>

            <small>تعداد درخواست مرجوعی</small>

            <strong>
                {{ $return->quantity }} عدد
            </strong>

        </div>

        <div>

            <small>تعداد بازگشتی به انبار</small>

            <strong>
                {{ $return->restocked_quantity }} عدد
            </strong>

        </div>

        <div>

            <small>تاریخ ثبت درخواست</small>

            <strong>
                {{ $return->created_at?->format('Y/m/d - H:i') }}
            </strong>

        </div>

    </section>


    <div class="orders-detail-grid">

        <div class="orders-detail-main">


            {{-- اطلاعات کالا --}}

            <section class="orders-panel">

                <div class="orders-panel-heading">

                    <div>

                        <h2>اطلاعات کالای مرجوعی</h2>

                        <p>
                            مشخصات محصول در زمان ثبت سفارش
                        </p>

                    </div>

                </div>

                <div class="orders-product-cell">

                    @if($item?->product_image)

                        <img
                            src="{{ asset($item->product_image) }}"
                            alt="{{ $item->product_name }}"
                            style="width:90px;height:110px;flex:0 0 90px;"
                        >

                    @else

                        <span class="orders-product-placeholder">
                            ◇
                        </span>

                    @endif

                    <div>

                        <strong>
                            {{ $item?->product_name ?? 'محصول نامشخص' }}
                        </strong>

                        <div class="orders-option-list">

                            <span>
                                کد کالا: {{ $item?->sku ?? '—' }}
                            </span>

                            <span>
                                سایز: {{ $item?->selected_size ?? '—' }}
                            </span>

                            <span>
                                رنگ: {{ $item?->selected_color ?? '—' }}
                            </span>

                            <span>
                                تعداد خریداری‌شده:
                                {{ $item?->quantity ?? 0 }}
                            </span>

                            <span>
                                تعداد درخواستی:
                                {{ $return->quantity }}
                            </span>

                        </div>

                    </div>

                </div>

                <div class="orders-totals">

                    <div>

                        <span>قیمت واحد هنگام خرید</span>

                        <strong>
                            {{ number_format($item?->unit_price ?? 0) }}
                            تومان
                        </strong>

                    </div>

                    <div>

                        <span>موجودی فعلی انبار</span>

                        <strong>
                            {{ $inventory?->quantity ?? '—' }}
                        </strong>

                    </div>

                    <div>

                        <span>موجودی رزروشده</span>

                        <strong>
                            {{ $inventory?->reserved_quantity ?? '—' }}
                        </strong>

                    </div>

                </div>

            </section>


            {{-- دلیل مرجوعی --}}

            <section class="orders-panel">

                <h2>دلیل مرجوعی مشتری</h2>

                <p class="orders-note-text">
                    {{ $return->reason }}
                </p>

            </section>


            {{-- پیام قابل مشاهده توسط مشتری --}}

            @if($return->customer_message)

                <section class="orders-panel">

                    <h2>پیام ارسال‌شده به مشتری</h2>

                    <p class="orders-note-text">
                        {{ $return->customer_message }}
                    </p>

                </section>

            @endif


            {{-- یادداشت داخلی مدیر --}}

            @if($return->inspection_note)

                <section class="orders-panel">

                    <h2>گزارش داخلی بررسی کالا</h2>

                    <p class="orders-note-text">
                        {{ $return->inspection_note }}
                    </p>

                </section>

            @endif


            {{-- تاریخچه مرجوعی --}}

            <section class="orders-panel">

                <div class="orders-panel-heading">

                    <div>

                        <h2>تاریخچه درخواست</h2>

                        <p>
                            مراحل ثبت و بررسی مرجوعی
                        </p>

                    </div>

                </div>

                <div class="orders-timeline">

                    <div class="orders-timeline-item">

                        <span class="orders-timeline-dot"></span>

                        <div>

                            <strong>
                                ثبت درخواست توسط مشتری
                            </strong>

                            <p>
                                {{ $customer?->name ?? 'مشتری' }}
                            </p>

                            <small>
                                {{ $return->created_at?->format('Y/m/d - H:i') }}
                            </small>

                        </div>

                    </div>


                    @if($return->reviewed_at)

                        <div class="orders-timeline-item">

                            <span class="orders-timeline-dot"></span>

                            <div>

                                <strong>

                                    {{ $return->status === 'rejected'
                                        ? 'رد درخواست مرجوعی'
                                        : 'تأیید درخواست مرجوعی' }}

                                </strong>

                                <p>
                                    {{ $return->reviewer?->name ?? 'مدیر فروشگاه' }}
                                </p>

                                <small>
                                    {{ $return->reviewed_at->format('Y/m/d - H:i') }}
                                </small>

                            </div>

                        </div>

                    @endif


                    @if($return->received_at)

                        <div class="orders-timeline-item">

                            <span class="orders-timeline-dot"></span>

                            <div>

                                <strong>
                                    دریافت و بررسی کالا
                                </strong>

                                <p>
                                    {{ $return->receiver?->name ?? 'مدیر فروشگاه' }}
                                </p>

                                <p>
                                    {{ $return->restocked_quantity }}
                                    عدد به موجودی انبار بازگردانده شد.
                                </p>

                                <small>
                                    {{ $return->received_at->format('Y/m/d - H:i') }}
                                </small>

                            </div>

                        </div>

                    @endif


                    @if($return->cancelled_at)

                        <div class="orders-timeline-item">

                            <span class="orders-timeline-dot"></span>

                            <div>

                                <strong>
                                    انصراف مشتری از مرجوعی
                                </strong>

                                <small>
                                    {{ $return->cancelled_at->format('Y/m/d - H:i') }}
                                </small>

                            </div>

                        </div>

                    @endif

                </div>

            </section>

        </div>


        {{-- ستون کناری --}}

        <aside class="orders-detail-side">


            {{-- اطلاعات مشتری --}}

            <section class="orders-panel orders-customer-panel">

                <h2>اطلاعات مشتری</h2>

                <div class="orders-customer-avatar">

                    {{ mb_substr($customer?->name ?? 'م', 0, 1) }}

                </div>

                <strong>
                    {{ $customer?->name ?? '—' }}
                </strong>

                <span>
                    {{ $customer?->mobile ?? '—' }}
                </span>

                <small>
                    {{ $customer?->email ?? '—' }}
                </small>

            </section>


            {{-- اطلاعات سفارش --}}

            <section class="orders-panel">

                <h2>سفارش مرتبط</h2>

                <div class="orders-address">

                    <strong class="orders-number">
                        {{ $order?->order_number ?? '—' }}
                    </strong>

                    <span>
                        مبلغ کل سفارش:
                        {{ number_format($order?->grand_total ?? 0) }}
                        تومان
                    </span>

                    @if($order && auth('admin')->user()?->hasPermission('orders.view'))

                        <a
                            href="{{ route('admin.orders.show', $order) }}"
                            class="orders-view-link"
                        >
                            مشاهده سفارش اصلی ←
                        </a>

                    @endif

                </div>

            </section>


            {{-- عملیات مدیریت مرجوعی --}}

            <section class="orders-panel orders-actions-panel">

                <h2>عملیات مرجوعی</h2>


                @if($return->status === 'pending')


                    {{-- تأیید درخواست --}}

                    <form
                        method="POST"
                        action="{{ route('admin.returns.approve', $return) }}"
                        class="orders-action-form"
                        onsubmit="return confirm('درخواست مرجوعی تأیید شود؟');"
                    >

                        @csrf
                        @method('PATCH')

                        <label class="orders-field-label">
                            پیام تأیید برای مشتری
                        </label>

                        <textarea
                            name="customer_message"
                            rows="4"
                            maxlength="2000"
                            placeholder="توضیحات و نحوه تحویل کالا..."
                        ></textarea>

                        <button
                            type="submit"
                            class="orders-action-button success"
                        >
                            تأیید درخواست مرجوعی
                        </button>

                    </form>


                    <div class="orders-cancel-divider"></div>


                    {{-- رد درخواست --}}

                    <form
                        method="POST"
                        action="{{ route('admin.returns.reject', $return) }}"
                        class="orders-action-form"
                        onsubmit="return confirm('از رد درخواست مطمئن هستید؟');"
                    >

                        @csrf
                        @method('PATCH')

                        <label class="orders-field-label">
                            دلیل رد درخواست
                        </label>

                        <textarea
                            name="customer_message"
                            rows="4"
                            minlength="3"
                            maxlength="2000"
                            required
                            placeholder="دلیل رد مرجوعی را وارد کنید..."
                        ></textarea>

                        <button
                            type="submit"
                            class="orders-action-button danger"
                        >
                            رد درخواست مرجوعی
                        </button>

                    </form>


                @elseif($return->status === 'approved')


                    {{-- ثبت دریافت کالا --}}

                    <form
                        method="POST"
                        action="{{ route('admin.returns.receive', $return) }}"
                        class="orders-action-form"
                        onsubmit="return confirm('دریافت کالا و تغییر موجودی انبار ثبت شود؟');"
                    >

                        @csrf
                        @method('PATCH')

                        <label class="orders-confirm-check">

                            <input
                                type="checkbox"
                                name="received_confirmed"
                                value="1"
                                required
                            >

                            <span>
                                دریافت فیزیکی تمام کالاهای این درخواست
                                و بررسی سلامت آن‌ها را تأیید می‌کنم.
                            </span>

                        </label>


                        <label class="orders-field-label">
                            تعداد کالای سالم قابل بازگشت به انبار
                        </label>

                        <input
                            type="number"
                            name="restocked_quantity"
                            min="0"
                            max="{{ $return->quantity }}"
                            step="1"
                            value="{{ old('restocked_quantity') }}"
                            required
                        >


                        <label class="orders-field-label">
                            توضیحات داخلی بررسی کالا
                        </label>

                        <textarea
                            name="inspection_note"
                            rows="4"
                            maxlength="2000"
                            placeholder="سلامت کالا، آسیب‌دیدگی یا دلیل بازنگشتن به انبار..."
                        >{{ old('inspection_note') }}</textarea>


                        <label class="orders-field-label">
                            پیام نهایی برای مشتری
                        </label>

                        <textarea
                            name="customer_message"
                            rows="3"
                            maxlength="2000"
                            placeholder="نتیجه بررسی کالای مرجوعی..."
                        >{{ old('customer_message') }}</textarea>


                        <div class="orders-alert warning">

                            فقط تعداد کالای سالم و قابل فروش را وارد کنید.
                            اگر تمام کالاها قابل فروش نیستند، ثبت توضیحات
                            داخلی الزامی است.

                        </div>


                        <button
                            type="submit"
                            class="orders-action-button success"
                        >
                            ثبت دریافت و به‌روزرسانی انبار
                        </button>

                    </form>


                @elseif($return->status === 'received')

                    <div class="orders-alert success">

                        دریافت و بررسی کالا انجام شده است.

                        <br>

                        تعداد بازگشتی به انبار:
                        {{ $return->restocked_quantity }} عدد

                    </div>


                @elseif($return->status === 'rejected')

                    <div class="orders-alert danger">

                        این درخواست مرجوعی رد شده است.

                    </div>


                @elseif($return->status === 'cancelled')

                    <div class="orders-no-actions">

                        مشتری از درخواست مرجوعی انصراف داده است.

                    </div>


                @else

                    <p class="orders-no-actions">

                        در وضعیت فعلی عملیاتی قابل انجام نیست.

                    </p>

                @endif

            </section>

            <div class="orders-alert warning">

                عملیات مرجوعی در این صفحه مربوط به دریافت کالا
                و مدیریت موجودی انبار است و باعث بازپرداخت وجه
                یا تغییر وضعیت پرداخت سفارش نمی‌شود.

            </div>

        </aside>

    </div>

</div>

@endsection
