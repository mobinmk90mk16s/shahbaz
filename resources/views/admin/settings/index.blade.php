@extends('admin.layouts.app')

@section('title', 'تنظیمات فروشگاه')
@section('breadcrumb', 'تنظیمات فروشگاه')

@push('styles')
<style>
    .store-settings {
        --settings-olive: #354638;
        --settings-olive-dark: #29372b;
        --settings-olive-soft: #eff3ed;
        --settings-sand: #b7a58a;
        --settings-text: #26342a;
        --settings-muted: #788379;
        --settings-border: #e5e9e2;
        --settings-surface: #fff;

        max-width: 1240px;
        margin: 0 auto;
        padding: 8px 0 34px;
        color: var(--settings-text);
    }

    .store-settings *,
    .store-settings *::before,
    .store-settings *::after {
        box-sizing: border-box;
    }

    .settings-hero {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        overflow: hidden;
        margin-bottom: 22px;
        padding: 28px 30px;
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 22px;
        background:
            radial-gradient(circle at 8% 15%, rgba(183,165,138,.22), transparent 28%),
            linear-gradient(125deg, #29372b, #435a45);
        color: #fff;
        box-shadow: 0 14px 36px rgba(32,43,34,.12);
    }

    .settings-hero::after {
        position: absolute;
        left: -44px;
        bottom: -96px;
        width: 220px;
        height: 220px;
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .settings-hero-content {
        position: relative;
        z-index: 1;
    }

    .settings-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        color: #d7ddcf;
        font-size: 12px;
        font-weight: 600;
    }

    .settings-eyebrow::before {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #d4c3a5;
        content: "";
    }

    .settings-hero h1 {
        margin: 0 0 8px;
        color: #fff;
        font-size: clamp(22px, 3vw, 30px);
        font-weight: 800;
    }

    .settings-hero p {
        max-width: 720px;
        margin: 0;
        color: rgba(255,255,255,.76);
        font-size: 13px;
        line-height: 2;
    }

    .settings-hero-icon {
        position: relative;
        z-index: 1;
        display: grid;
        width: 66px;
        height: 66px;
        flex: 0 0 66px;
        place-items: center;
        border: 1px solid rgba(255,255,255,.22);
        border-radius: 20px;
        background: rgba(255,255,255,.1);
        color: #f3eadc;
        font-size: 29px;
    }

    .settings-alert {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin-bottom: 18px;
        padding: 14px 16px;
        border: 1px solid;
        border-radius: 13px;
        font-size: 13px;
        line-height: 1.9;
    }

    .settings-alert-success {
        border-color: #d7e8d8;
        background: #f0f7f0;
        color: #315d39;
    }

    .settings-alert-error {
        border-color: #f0d2cf;
        background: #fff5f3;
        color: #8e3028;
    }

    .settings-alert-icon {
        display: grid;
        width: 24px;
        height: 24px;
        flex: 0 0 24px;
        place-items: center;
        border-radius: 50%;
        background: rgba(0,0,0,.06);
        font-weight: 800;
    }

    .settings-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .settings-card {
        min-width: 0;
        padding: 22px;
        border: 1px solid var(--settings-border);
        border-radius: 18px;
        background: var(--settings-surface);
        box-shadow: 0 5px 20px rgba(32,43,34,.045);
    }

    .settings-card-wide {
        grid-column: 1 / -1;
    }

    .settings-card-heading {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid #edf0eb;
    }

    .settings-card-icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border-radius: 13px;
        background: var(--settings-olive-soft);
        color: var(--settings-olive);
        font-size: 19px;
    }

    .settings-card-heading h2 {
        margin: 0 0 4px;
        color: var(--settings-text);
        font-size: 16px;
        font-weight: 750;
    }

    .settings-card-heading p {
        margin: 0;
        color: var(--settings-muted);
        font-size: 12px;
        line-height: 1.8;
    }

    .settings-fields {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .settings-field {
        min-width: 0;
    }

    .settings-field-full {
        grid-column: 1 / -1;
    }

    .settings-label {
        display: block;
        margin-bottom: 7px;
        color: #39463c;
        font-size: 12px;
        font-weight: 700;
    }

    .settings-control {
        display: block;
        width: 100%;
        min-height: 46px;
        padding: 10px 12px;
        border: 1px solid #dfe5dc;
        border-radius: 11px;
        outline: none;
        background: #fcfdfb;
        color: var(--settings-text);
        font: inherit;
        font-size: 13px;
        transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
    }

    .settings-control:hover {
        border-color: #cbd6c8;
    }

    .settings-control:focus {
        border-color: #71836c;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(113,131,108,.14);
    }

    textarea.settings-control {
        min-height: 92px;
        resize: vertical;
        line-height: 1.9;
    }

    .settings-help {
        display: block;
        margin-top: 6px;
        color: #879188;
        font-size: 11px;
        line-height: 1.8;
    }

    .settings-error {
        display: block;
        margin-top: 6px;
        color: #b42318;
        font-size: 11px;
    }

    .settings-check-row {
        display: flex;
        align-items: center;
        gap: 12px;
        min-height: 54px;
        padding: 12px 14px;
        border: 1px solid #e4e9e1;
        border-radius: 12px;
        background: #fbfcfa;
        cursor: pointer;
    }

    .settings-check-row input {
        width: 18px;
        height: 18px;
        flex: 0 0 18px;
        accent-color: var(--settings-olive);
    }

    .settings-check-copy strong {
        display: block;
        color: #39463c;
        font-size: 12px;
        font-weight: 700;
    }

    .settings-check-copy small {
        display: block;
        margin-top: 3px;
        color: var(--settings-muted);
        font-size: 11px;
        line-height: 1.7;
    }

    .settings-form-footer {
        position: sticky;
        z-index: 5;
        bottom: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-top: 20px;
        padding: 14px 18px;
        border: 1px solid rgba(223,229,220,.95);
        border-radius: 15px;
        background: rgba(255,255,255,.94);
        box-shadow: 0 8px 26px rgba(32,43,34,.09);
        backdrop-filter: blur(12px);
    }

    .settings-form-note {
        color: var(--settings-muted);
        font-size: 11px;
        line-height: 1.8;
    }

    .settings-submit {
        display: inline-flex;
        min-height: 45px;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 0 21px;
        border: 0;
        border-radius: 11px;
        background: var(--settings-olive);
        color: #fff;
        font: inherit;
        font-size: 12px;
        font-weight: 750;
        cursor: pointer;
        transition: background .18s ease, transform .18s ease, box-shadow .18s ease;
    }

    .settings-submit:hover {
        transform: translateY(-1px);
        background: var(--settings-olive-dark);
        box-shadow: 0 6px 16px rgba(41,55,43,.18);
    }

    .settings-submit:focus-visible {
        outline: 3px solid rgba(113,131,108,.4);
        outline-offset: 3px;
    }

    @media (max-width: 850px) {
        .settings-grid {
            grid-template-columns: 1fr;
        }

        .settings-card-wide {
            grid-column: auto;
        }
    }

    @media (max-width: 560px) {
        .store-settings {
            padding-top: 0;
        }

        .settings-hero {
            padding: 22px 18px;
            border-radius: 16px;
        }

        .settings-hero-icon {
            width: 50px;
            height: 50px;
            flex-basis: 50px;
            border-radius: 15px;
            font-size: 22px;
        }

        .settings-card {
            padding: 17px;
            border-radius: 15px;
        }

        .settings-fields {
            grid-template-columns: 1fr;
            gap: 13px;
        }

        .settings-field-full {
            grid-column: auto;
        }

        .settings-form-footer {
            align-items: stretch;
            flex-direction: column;
        }

        .settings-submit {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
@php
    $defaultSeoTitle = 'شهباز | فروشگاه اینترنتی پوشاک';
    $defaultSeoDescription = 'دنیای پوشاک شهباز؛ انتخابی برای هر سلیقه و هر سبک زندگی.';
@endphp

<div class="store-settings">

    <header class="settings-hero">
        <div class="settings-hero-content">
            <span class="settings-eyebrow">مدیریت فروشگاه</span>
            <h1>تنظیمات فروشگاه</h1>
            <p>
                اطلاعات تماس، هزینهٔ ارسال، مهلت مرجوعی و گزینه‌های عمومی فروشگاه را از این صفحه مدیریت کن.
            </p>
        </div>

        <div class="settings-hero-icon" aria-hidden="true">⚙</div>
    </header>

    @if (session('success'))
        <div class="settings-alert settings-alert-success" role="status">
            <span class="settings-alert-icon" aria-hidden="true">✓</span>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if ($errors->any())
        <div class="settings-alert settings-alert-error" role="alert">
            <span class="settings-alert-icon" aria-hidden="true">!</span>
            <div>
                <strong>تنظیمات ذخیره نشد.</strong>
                <div>خطاهای مشخص‌شده را بررسی کن و دوباره ذخیره کن.</div>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')

        <div class="settings-grid">

            <section class="settings-card">
                <div class="settings-card-heading">
                    <span class="settings-card-icon" aria-hidden="true">☎</span>
                    <div>
                        <h2>اطلاعات تماس</h2>
                        <p>راه‌های ارتباطی و نشانی فروشگاه.</p>
                    </div>
                </div>

                <div class="settings-fields">
                    <div class="settings-field settings-field-full">
                        <label class="settings-label" for="store_phone">شماره تماس فروشگاه</label>
                        <input
                            class="settings-control"
                            id="store_phone"
                            name="store_phone"
                            type="text"
                            maxlength="40"
                            value="{{ old('store_phone', \App\Models\StoreSetting::getValue('store.phone', '+98 912 854 3630')) }}"
                            placeholder="+98 912 854 3630"
                        >
                        @error('store_phone')
                            <span class="settings-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="settings-field settings-field-full">
                        <label class="settings-label" for="store_address">نشانی فروشگاه</label>
                        <textarea
                            class="settings-control"
                            id="store_address"
                            name="store_address"
                            maxlength="500"
                            rows="3"
                            placeholder="نشانی کامل فروشگاه"
                        >{{ old('store_address', \App\Models\StoreSetting::getValue('store.address', 'قم، بلوار شهید مفتح، مفتح ۱، محلهٔ بکایی')) }}</textarea>
                        @error('store_address')
                            <span class="settings-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </section>


            <section class="settings-card">
                <div class="settings-card-heading">
                    <span class="settings-card-icon" aria-hidden="true">➤</span>
                    <div>
                        <h2>هزینهٔ ارسال</h2>
                        <p>هزینه بر اساس تعداد واحد کالا در سفارش محاسبه می‌شود.</p>
                    </div>
                </div>

                <div class="settings-fields">
                    <div class="settings-field settings-field-full">
                        <input type="hidden" name="shipping_enabled" value="0">
                        <label class="settings-check-row" for="shipping_enabled">
                            <input
                                id="shipping_enabled"
                                name="shipping_enabled"
                                type="checkbox"
                                value="1"
                                @checked((bool) old('shipping_enabled', \App\Models\StoreSetting::getValue('shipping.standard.enabled', true)))
                            >
                            <span class="settings-check-copy">
                                <strong>ارسال استاندارد فعال باشد</strong>
                                <small>ارسال سفارش‌ها برای سراسر ایران فعال است.</small>
                            </span>
                        </label>
                        @error('shipping_enabled')
                            <span class="settings-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="settings-field">
                        <label class="settings-label" for="shipping_base_cost">هزینهٔ واحد اول (تومان)</label>
                        <input
                            class="settings-control"
                            id="shipping_base_cost"
                            name="shipping_base_cost"
                            type="number"
                            min="0"
                            step="1000"
                            value="{{ old('shipping_base_cost', \App\Models\StoreSetting::getValue('shipping.standard.base_cost', 140000)) }}"
                        >
                        <small class="settings-help">هزینهٔ ارسال اولین واحد کالا در سفارش.</small>
                        @error('shipping_base_cost')
                            <span class="settings-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="settings-field">
                        <label class="settings-label" for="shipping_additional_item_cost">هر واحد اضافه (تومان)</label>
                        <input
                            class="settings-control"
                            id="shipping_additional_item_cost"
                            name="shipping_additional_item_cost"
                            type="number"
                            min="0"
                            step="1000"
                            value="{{ old('shipping_additional_item_cost', \App\Models\StoreSetting::getValue('shipping.standard.additional_item_cost', 20000)) }}"
                        >
                        <small class="settings-help">برای هر واحد کالا پس از واحد اول اضافه می‌شود.</small>
                        @error('shipping_additional_item_cost')
                            <span class="settings-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </section>


            <section class="settings-card">
                <div class="settings-card-heading">
                    <span class="settings-card-icon" aria-hidden="true">↩</span>
                    <div>
                        <h2>قوانین مرجوعی</h2>
                        <p>مدت مجاز ثبت درخواست از زمان تحویل سفارش محاسبه می‌شود.</p>
                    </div>
                </div>

                <div class="settings-fields">
                    <div class="settings-field">
                        <label class="settings-label" for="return_window_hours">مهلت مرجوعی (ساعت)</label>
                        <input
                            class="settings-control"
                            id="return_window_hours"
                            name="return_window_hours"
                            type="number"
                            min="1"
                            max="720"
                            value="{{ old('return_window_hours', \App\Models\StoreSetting::getValue('returns.window_hours', 48)) }}"
                        >
                        <small class="settings-help">مقدار فعلی: ۴۸ ساعت پس از تحویل سفارش.</small>
                        @error('return_window_hours')
                            <span class="settings-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </section>


            <section class="settings-card">
                <div class="settings-card-heading">
                    <span class="settings-card-icon" aria-hidden="true">▦</span>
                    <div>
                        <h2>کاتالوگ و موجودی</h2>
                        <p>پیش‌فرض نمایش محصولات و هشدار موجودی کم.</p>
                    </div>
                </div>

                <div class="settings-fields">
                    <div class="settings-field">
                        <label class="settings-label" for="inventory_default_low_stock_threshold">آستانهٔ هشدار موجودی</label>
                        <input
                            class="settings-control"
                            id="inventory_default_low_stock_threshold"
                            name="inventory_default_low_stock_threshold"
                            type="number"
                            min="0"
                            max="100000"
                            value="{{ old('inventory_default_low_stock_threshold', \App\Models\StoreSetting::getValue('inventory.default_low_stock_threshold', 5)) }}"
                        >
                        <small class="settings-help">این مقدار برای محصولات جدید به‌عنوان پیش‌فرض استفاده می‌شود.</small>
                        @error('inventory_default_low_stock_threshold')
                            <span class="settings-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="settings-field">
                        <label class="settings-label" for="catalog_per_page">تعداد محصول در هر صفحه</label>
                        <select class="settings-control" id="catalog_per_page" name="catalog_per_page">
                            @foreach ([8, 12, 16, 24] as $count)
                                <option
                                    value="{{ $count }}"
                                    @selected((int) old('catalog_per_page', \App\Models\StoreSetting::getValue('catalog.per_page', 12)) === $count)
                                >
                                    {{ $count }} محصول
                                </option>
                            @endforeach
                        </select>
                        @error('catalog_per_page')
                            <span class="settings-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </section>


            <section class="settings-card settings-card-wide">
                <div class="settings-card-heading">
                    <span class="settings-card-icon" aria-hidden="true">⌕</span>
                    <div>
                        <h2>عنوان و توضیحات سایت</h2>
                        <p>مقادیر پیش‌فرض SEO؛ صفحه‌هایی که عنوان اختصاصی دارند از مقدار خودشان استفاده می‌کنند.</p>
                    </div>
                </div>

                <div class="settings-fields">
                    <div class="settings-field settings-field-full">
                        <label class="settings-label" for="seo_title">عنوان پیش‌فرض سایت</label>
                        <input
                            class="settings-control"
                            id="seo_title"
                            name="seo_title"
                            type="text"
                            maxlength="160"
                            value="{{ old('seo_title', \App\Models\StoreSetting::getValue('seo.title', $defaultSeoTitle)) }}"
                            placeholder="{{ $defaultSeoTitle }}"
                        >
                        @error('seo_title')
                            <span class="settings-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="settings-field settings-field-full">
                        <label class="settings-label" for="seo_description">توضیحات پیش‌فرض سایت</label>
                        <textarea
                            class="settings-control"
                            id="seo_description"
                            name="seo_description"
                            maxlength="320"
                            rows="3"
                            placeholder="{{ $defaultSeoDescription }}"
                        >{{ old('seo_description', \App\Models\StoreSetting::getValue('seo.description', $defaultSeoDescription)) }}</textarea>
                        <small class="settings-help">یک توضیح کوتاه و روشن دربارهٔ فروشگاه برای نمایش در نتایج جست‌وجو بنویس.</small>
                        @error('seo_description')
                            <span class="settings-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </section>

        </div>

        <div class="settings-form-footer">
            <span class="settings-form-note">
                پس از تغییر مقادیر، دکمهٔ ذخیره را بزن تا تنظیمات فروشگاه ثبت شود.
            </span>

            <button type="submit" class="settings-submit">
                <span aria-hidden="true">✓</span>
                ذخیرهٔ تنظیمات
            </button>
        </div>
    </form>
</div>
@endsection
