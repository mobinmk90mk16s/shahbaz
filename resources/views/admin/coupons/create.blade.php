@extends('admin.layouts.app')

@section('title', 'ایجاد کد تخفیف')
@section('breadcrumb', 'ایجاد تخفیف')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-products.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-product-form.css') }}">

    <style>
        .coupon-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .coupon-form-grid small {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
        }

        .coupon-form-panel {
            padding: 24px;
        }

        .coupon-form-panel h2 {
            font-size: 15px;
            margin: 0 0 22px;
            color: var(--ink);
        }

        .coupon-form-footer {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px;
            border-top: 1px solid var(--line);
        }

        .coupon-check {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 18px;
            background: var(--soft);
            border-radius: 10px;
            font-size: 12px;
            color: var(--ink);
            cursor: pointer;
        }

        .coupon-check input {
            width: 18px;
            height: 18px;
            accent-color: var(--olive);
        }

        .coupon-field-error {
            font-size: 11px;
            color: #b54747;
        }

        .coupon-preview {
            padding: 22px;
            background: var(--soft);
            border: 1px dashed var(--olive);
            border-radius: 13px;
            text-align: center;
        }

        .coupon-preview-code {
            font-size: 24px;
            font-weight: 850;
            color: var(--olive);
            letter-spacing: 3px;
            overflow-wrap: anywhere;
        }

        .coupon-preview-value {
            display: block;
            margin-top: 12px;
            font-size: 28px;
            font-weight: 800;
            color: var(--ink);
        }

        .coupon-preview p {
            color: var(--muted);
            font-size: 11px;
        }

        @media(max-width: 650px) {
            .coupon-form-grid {
                grid-template-columns: 1fr;
            }

            .coupon-form-panel {
                padding: 16px;
            }
        }
    </style>
@endpush

@section('content')

<div class="products-page" dir="rtl">

    {{-- سربرگ صفحه --}}

    <header class="products-heading">

        <div>

            <div class="eyebrow">
                SHAHBAZ / NEW COUPON
            </div>

            <h1>ایجاد کد تخفیف جدید</h1>

            <p>
                شرایط و محدودیت‌های کد تخفیف فروشگاه را مشخص کنید.
            </p>

        </div>

        <a
            href="{{ route('admin.coupons.index') }}"
            class="product-reset-btn"
        >
            بازگشت به تخفیف‌ها
        </a>

    </header>


    {{-- خطاهای اعتبارسنجی --}}

    @if($errors->any())

        <div class="product-alert product-alert-danger">

            <strong>لطفاً موارد زیر را بررسی کنید:</strong>

            <ul>

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    <form
        action="{{ route('admin.coupons.store') }}"
        method="POST"
        id="coupon-create-form"
        style="display:grid;gap:18px;"
    >

        @csrf


        {{-- اطلاعات اصلی تخفیف --}}

        <section class="products-filter-panel">

            <div class="products-filter-heading">

                <div>

                    <h2>اطلاعات اصلی تخفیف</h2>

                    <p>
                        نام، کد و نوع تخفیف را مشخص کنید.
                    </p>

                </div>

                <span class="filter-symbol">％</span>

            </div>

            <div class="coupon-form-panel">

                <div class="coupon-form-grid">


                    {{-- کد تخفیف --}}

                    <div class="product-field">

                        <label for="code">
                            کد تخفیف *
                        </label>

                        <input
                            type="text"
                            name="code"
                            id="code"
                            value="{{ old('code') }}"
                            maxlength="60"
                            pattern="[A-Za-z0-9_\-]+"
                            placeholder="SHAHBAZ20"
                            autocomplete="off"
                            dir="ltr"
                            required
                        >

                        <small>
                            فقط حروف انگلیسی، اعداد، خط تیره و زیرخط.
                        </small>

                        @error('code')

                            <span class="coupon-field-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>


                    {{-- عنوان تخفیف --}}

                    <div class="product-field">

                        <label for="name">
                            عنوان تخفیف
                        </label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name') }}"
                            maxlength="120"
                            placeholder="مثلاً جشنواره زمستانی"
                        >

                        <small>
                            عنوانی برای شناسایی تخفیف در پنل مدیریت.
                        </small>

                        @error('name')

                            <span class="coupon-field-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>


                    {{-- نوع تخفیف --}}

                    <div class="product-field">

                        <label for="type">
                            نوع تخفیف *
                        </label>

                        <select
                            name="type"
                            id="type"
                            required
                        >

                            <option
                                value="percentage"
                                @selected(old('type', 'percentage') === 'percentage')
                            >
                                تخفیف درصدی
                            </option>

                            <option
                                value="fixed"
                                @selected(old('type') === 'fixed')
                            >
                                تخفیف مبلغ ثابت
                            </option>

                        </select>

                    </div>


                    {{-- مقدار تخفیف --}}

                    <div class="product-field">

                        <label for="value" id="value-label">
                            مقدار تخفیف *
                        </label>

                        <input
                            type="number"
                            name="value"
                            id="value"
                            value="{{ old('value') }}"
                            min="1"
                            max="100"
                            step="1"
                            placeholder="20"
                            required
                        >

                        <small id="value-help">
                            درصد تخفیف باید بین ۱ تا ۱۰۰ باشد.
                        </small>

                        @error('value')

                            <span class="coupon-field-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                </div>

            </div>

        </section>


        {{-- پیش‌نمایش تخفیف --}}

        <section class="coupon-preview">

            <p>پیش‌نمایش کد تخفیف</p>

            <div
                class="coupon-preview-code"
                id="preview-code"
                dir="ltr"
            >
                SHAHBAZ
            </div>

            <strong
                class="coupon-preview-value"
                id="preview-value"
            >
                ۰٪
            </strong>

            <p>
                فروشگاه شهباز
            </p>

        </section>


        {{-- محدودیت‌های مالی --}}

        <section class="products-filter-panel">

            <div class="products-filter-heading">

                <div>

                    <h2>شرایط مالی تخفیف</h2>

                    <p>
                        حداقل مبلغ خرید و سقف تخفیف را تعیین کنید.
                    </p>

                </div>

                <span class="filter-symbol">◈</span>

            </div>

            <div class="coupon-form-panel">

                <div class="coupon-form-grid">

                    <div class="product-field">

                        <label for="minimum_order_amount">
                            حداقل مبلغ خرید (تومان) *
                        </label>

                        <input
                            type="number"
                            name="minimum_order_amount"
                            id="minimum_order_amount"
                            value="{{ old('minimum_order_amount', 0) }}"
                            min="0"
                            step="1"
                            required
                        >

                        <small>
                            مقدار صفر یعنی بدون محدودیت حداقل خرید.
                        </small>

                        @error('minimum_order_amount')

                            <span class="coupon-field-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                    <div class="product-field">

                        <label for="maximum_discount">
                            سقف مبلغ تخفیف (تومان)
                        </label>

                        <input
                            type="number"
                            name="maximum_discount"
                            id="maximum_discount"
                            value="{{ old('maximum_discount') }}"
                            min="1"
                            step="1"
                            placeholder="مثلاً 500000"
                        >

                        <small>
                            در صورت خالی بودن، سقف جداگانه اعمال نمی‌شود.
                        </small>

                        @error('maximum_discount')

                            <span class="coupon-field-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                </div>

            </div>

        </section>


        {{-- محدودیت تعداد استفاده --}}

        <section class="products-filter-panel">

            <div class="products-filter-heading">

                <div>

                    <h2>محدودیت تعداد استفاده</h2>

                    <p>
                        تعداد دفعات مجاز استفاده از کد تخفیف.
                    </p>

                </div>

                <span class="filter-symbol">▥</span>

            </div>

            <div class="coupon-form-panel">

                <div class="coupon-form-grid">

                    <div class="product-field">

                        <label for="usage_limit">
                            حداکثر تعداد استفاده کلی
                        </label>

                        <input
                            type="number"
                            name="usage_limit"
                            id="usage_limit"
                            value="{{ old('usage_limit') }}"
                            min="1"
                            max="4294967295"
                            step="1"
                            placeholder="100"
                        >

                        <small>
                            خالی بگذارید تا محدودیت کلی نداشته باشد.
                        </small>

                        @error('usage_limit')

                            <span class="coupon-field-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                    <div class="product-field">

                        <label for="usage_per_user">
                            حداکثر استفاده هر مشتری
                        </label>

                        <input
                            type="number"
                            name="usage_per_user"
                            id="usage_per_user"
                            value="{{ old('usage_per_user', 1) }}"
                            min="1"
                            max="4294967295"
                            step="1"
                            placeholder="1"
                        >

                        <small>
                            به‌صورت پیش‌فرض هر مشتری یک بار مجاز به استفاده است.
                            برای استفاده نامحدود خالی بگذارید.
                        </small>

                        @error('usage_per_user')

                            <span class="coupon-field-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                </div>

            </div>

        </section>


        {{-- بازه زمانی --}}

        <section class="products-filter-panel">

            <div class="products-filter-heading">

                <div>

                    <h2>بازه زمانی اعتبار تخفیف</h2>

                    <p>
                        زمان شروع و پایان اعتبار کد تخفیف.
                    </p>

                </div>

                <span class="filter-symbol">◷</span>

            </div>

            <div class="coupon-form-panel">

                <div class="coupon-form-grid">

                    <div class="product-field">

                        <label for="starts_at">
                            تاریخ و ساعت شروع
                        </label>

                        <input
                            type="datetime-local"
                            name="starts_at"
                            id="starts_at"
                            value="{{ old('starts_at') }}"
                        >

                        <small>
                            خالی بودن یعنی شروع فوری پس از فعال‌سازی.
                        </small>

                        @error('starts_at')

                            <span class="coupon-field-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                    <div class="product-field">

                        <label for="expires_at">
                            تاریخ و ساعت پایان
                        </label>

                        <input
                            type="datetime-local"
                            name="expires_at"
                            id="expires_at"
                            value="{{ old('expires_at') }}"
                        >

                        <small>
                            خالی بودن یعنی بدون تاریخ انقضا.
                        </small>

                        @error('expires_at')

                            <span class="coupon-field-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                </div>

                <p style="font-size:11px;color:var(--muted);margin-top:16px;">
                    منطقه زمانی سیستم:
                    {{ config('app.timezone') }}
                </p>

            </div>

        </section>

        {{-- وضعیت انتشار --}}

        <section class="products-filter-panel">

            <div class="products-filter-heading">
                <div>
                    <h2>وضعیت انتشار</h2>
                    <p>وضعیت کد تخفیف را تعیین کنید.</p>
                </div>

                <span class="filter-symbol">✓</span>
            </div>

            <div class="coupon-form-panel">

                <input type="hidden" name="is_active" value="0">

                <label class="coupon-check">

                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        @checked(old('is_active', 1))
                    >

                    <div>
                        <strong>کد تخفیف فعال باشد</strong>

                        <p style="margin:5px 0 0;color:var(--muted);">
                            امکان غیرفعال‌سازی از فهرست تخفیف‌ها وجود دارد.
                        </p>
                    </div>

                </label>

            </div>

            <div class="coupon-form-footer">

                <button type="submit" class="product-primary-btn">
                    ثبت و ایجاد کد تخفیف
                </button>

                <a
                    href="{{ route('admin.coupons.index') }}"
                    class="product-reset-btn"
                >
                    انصراف
                </a>

            </div>

        </section>

    </form>

</div>

@endsection

@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const code = document.getElementById('code');
    const type = document.getElementById('type');
    const value = document.getElementById('value');
    const valueLabel = document.getElementById('value-label');
    const valueHelp = document.getElementById('value-help');
    const previewCode = document.getElementById('preview-code');
    const previewValue = document.getElementById('preview-value');
    const startsAt = document.getElementById('starts_at');
    const expiresAt = document.getElementById('expires_at');

    const formatter = new Intl.NumberFormat('fa-IR');

    function updatePreview() {

        previewCode.textContent =
            code.value.trim() || 'SHAHBAZ';

        previewValue.textContent =
            formatter.format(Number(value.value || 0))
            + (type.value === 'percentage' ? '٪' : ' تومان');

    }

    function updateType() {

        if (type.value === 'percentage') {

            valueLabel.textContent = 'درصد تخفیف *';
            valueHelp.textContent =
                'درصد تخفیف باید بین ۱ تا ۱۰۰ باشد.';

            value.max = '100';
            value.placeholder = '20';

        } else {

            valueLabel.textContent = 'مبلغ تخفیف (تومان) *';
            valueHelp.textContent =
                'مبلغ ثابت تخفیف را به تومان وارد کنید.';

            value.removeAttribute('max');
            value.placeholder = '200000';

        }

        updatePreview();

    }

    function updateDates() {

        if (startsAt.value) {
            expiresAt.min = startsAt.value;
        } else {
            expiresAt.removeAttribute('min');
        }

    }

    code.addEventListener('input', function () {

        this.value = this.value
            .toUpperCase()
            .replace(/[^A-Z0-9_-]/g, '');

        updatePreview();

    });

    type.addEventListener('change', updateType);
    value.addEventListener('input', updatePreview);
    startsAt.addEventListener('change', updateDates);

    updateType();
    updateDates();
    updatePreview();

});
</script>

@endpush