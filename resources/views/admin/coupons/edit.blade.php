@extends('admin.layouts.app')

@section('title', 'ویرایش کد تخفیف')
@section('breadcrumb', 'ویرایش تخفیف')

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
        padding: 24px;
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
        font-size: 11px;
        color: var(--muted);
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

@php
    $faNumber = static fn ($value) => strtr(
        number_format((int) ($value ?? 0)),
        [
            '0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴',
            '5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹',
        ]
    );

    $selectedType = old('type', $coupon->type);
@endphp

<div class="products-page" dir="rtl">

    {{-- سربرگ --}}

    <header class="products-heading">

        <div>
            <div class="eyebrow">
                SHAHBAZ / EDIT COUPON
            </div>

            <h1>ویرایش کد تخفیف</h1>

            <p>
                مدیریت شرایط و محدودیت‌های تخفیف
                {{ $coupon->code }}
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

    {{-- آمار استفاده --}}

    <section style="
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(170px,1fr));
        gap:12px;
    ">

        @php
            $cards = [
                [
                    'تعداد استفاده',
                    $faNumber($coupon->used_count),
                    '↗'
                ],
                [
                    'ظرفیت کلی',
                    $coupon->usage_limit !== null
                        ? $faNumber($coupon->usage_limit)
                        : 'نامحدود',
                    '▣'
                ],
                [
                    'ظرفیت باقی‌مانده',
                    $coupon->usage_limit !== null
                        ? $faNumber(max(
                            0,
                            $coupon->usage_limit - $coupon->used_count
                        ))
                        : 'نامحدود',
                    '％'
                ],
            ];
        @endphp

        @foreach($cards as [$label, $amount, $icon])

            <article
                class="products-summary"
                style="width:100%;min-width:0;box-sizing:border-box;"
            >
                <div class="products-summary-icon">
                    {{ $icon }}
                </div>

                <div>
                    <span>{{ $label }}</span>
                    <strong>{{ $amount }}</strong>
                </div>
            </article>

        @endforeach

    </section>

    {{-- فرم ویرایش --}}

    <form
        action="{{ route('admin.coupons.update', $coupon) }}"
        method="POST"
        id="coupon-edit-form"
        style="display:grid;gap:18px;"
    >

        @csrf
        @method('PUT')

        {{-- اطلاعات اصلی --}}

        <section class="products-filter-panel">

            <div class="products-filter-heading">
                <div>
                    <h2>اطلاعات اصلی تخفیف</h2>
                    <p>ویرایش عنوان، کد و مقدار تخفیف.</p>
                </div>

                <span class="filter-symbol">％</span>
            </div>

            <div class="coupon-form-panel">
                <div class="coupon-form-grid">

                    <div class="product-field">

                        <label for="code">کد تخفیف *</label>

                        <input
                            type="text"
                            name="code"
                            id="code"
                            value="{{ old('code', $coupon->code) }}"
                            maxlength="60"
                            pattern="[A-Za-z0-9_\-]+"
                            autocomplete="off"
                            dir="ltr"
                            required
                        >

                        <small>
                            حروف انگلیسی، اعداد، خط تیره و زیرخط.
                        </small>

                        @error('code')
                            <span class="coupon-field-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

                    <div class="product-field">

                        <label for="name">عنوان تخفیف</label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            maxlength="120"
                            value="{{ old('name', $coupon->name) }}"
                        >

                        @error('name')
                            <span class="coupon-field-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

                    <div class="product-field">

                        <label for="type">نوع تخفیف *</label>

                        <select name="type" id="type" required>

                            <option
                                value="percentage"
                                @selected($selectedType === 'percentage')
                            >
                                تخفیف درصدی
                            </option>

                            <option
                                value="fixed"
                                @selected($selectedType === 'fixed')
                            >
                                تخفیف مبلغ ثابت
                            </option>

                        </select>

                    </div>

                    <div class="product-field">

                        <label for="value" id="value-label">
                            مقدار تخفیف *
                        </label>

                        <input
                            type="number"
                            name="value"
                            id="value"
                            value="{{ old('value', $coupon->value) }}"
                            min="1"
                            @if($selectedType === 'percentage')
                                max="100"
                            @endif
                            step="1"
                            required
                        >

                        <small id="value-help">
                            مقدار تخفیف را مشخص کنید.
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

        {{-- پیش‌نمایش --}}

        <section class="coupon-preview">

            <p>پیش‌نمایش کد تخفیف</p>

            <div
                class="coupon-preview-code"
                id="preview-code"
                dir="ltr"
            >
                {{ old('code', $coupon->code) }}
            </div>

            <strong
                class="coupon-preview-value"
                id="preview-value"
            >
                {{ $faNumber(old('value', $coupon->value)) }}

                {{ $selectedType === 'percentage' ? '٪' : 'تومان' }}
            </strong>

            <p>فروشگاه شهباز</p>

        </section>

        {{-- شرایط مالی --}}

        <section class="products-filter-panel">

            <div class="products-filter-heading">
                <div>
                    <h2>شرایط مالی تخفیف</h2>
                    <p>حداقل خرید و سقف مبلغ تخفیف.</p>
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
                            value="{{ old('minimum_order_amount', $coupon->minimum_order_amount) }}"
                            min="0"
                            step="1"
                            required
                        >

                        <small>صفر یعنی بدون محدودیت حداقل خرید.</small>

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
                            value="{{ old('maximum_discount', $coupon->maximum_discount) }}"
                            min="1"
                            step="1"
                        >

                        <small>خالی بودن یعنی بدون سقف جداگانه.</small>

                        @error('maximum_discount')
                            <span class="coupon-field-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

                </div>
            </div>

        </section>

        {{-- محدودیت مصرف --}}

        <section class="products-filter-panel">

            <div class="products-filter-heading">
                <div>
                    <h2>محدودیت تعداد استفاده</h2>
                    <p>مدیریت ظرفیت استفاده از کد تخفیف.</p>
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
                            value="{{ old('usage_limit', $coupon->usage_limit) }}"
                            min="1"
                            max="4294967295"
                            step="1"
                        >

                        <small>
                            خالی بودن یعنی استفاده نامحدود.
                            تاکنون {{ $faNumber($coupon->used_count) }}
                            بار استفاده شده است.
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
                            value="{{ old('usage_per_user', $coupon->usage_per_user) }}"
                            min="1"
                            max="4294967295"
                            step="1"
                        >

                        <small>خالی بودن یعنی استفاده نامحدود هر مشتری.</small>

                        @error('usage_per_user')
                            <span class="coupon-field-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

                </div>
            </div>

        </section>

        {{-- بازه اعتبار --}}

        <section class="products-filter-panel">

            <div class="products-filter-heading">
                <div>
                    <h2>بازه زمانی اعتبار تخفیف</h2>
                    <p>ویرایش زمان شروع و پایان.</p>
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
                            value="{{ old('starts_at', $coupon->starts_at?->format('Y-m-d\TH:i')) }}"
                        >

                        <small>خالی بودن یعنی شروع فوری.</small>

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
                            value="{{ old('expires_at', $coupon->expires_at?->format('Y-m-d\TH:i')) }}"
                        >

                        <small>خالی بودن یعنی بدون تاریخ انقضا.</small>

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
                    <p>فعال یا غیرفعال کردن تخفیف.</p>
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
                        @checked(old('is_active', $coupon->is_active))
                    >

                    <div>
                        <strong>کد تخفیف فعال باشد</strong>

                        <p style="margin:5px 0 0;color:var(--muted);">
                            غیرفعال‌سازی باعث حذف سوابق استفاده نمی‌شود.
                        </p>
                    </div>

                </label>

                <p style="font-size:11px;color:var(--muted);margin-top:16px;">
                    تاریخ ایجاد:
                    {{ $coupon->created_at?->format('Y/m/d H:i') }}
                </p>

            </div>

            <div class="coupon-form-footer">

                <button type="submit" class="product-primary-btn">
                    ذخیره تغییرات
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

        } else {

            valueLabel.textContent = 'مبلغ تخفیف (تومان) *';

            valueHelp.textContent =
                'مبلغ ثابت تخفیف را به تومان وارد کنید.';

            value.removeAttribute('max');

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