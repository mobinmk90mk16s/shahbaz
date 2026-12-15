@php
    $editing = $banner->exists;

    $startsAt = old(
        'starts_at',
        $banner->starts_at?->format('Y-m-d\TH:i')
    );

    $endsAt = old(
        'ends_at',
        $banner->ends_at?->format('Y-m-d\TH:i')
    );
@endphp

@push('styles')
<style>
    .banner-admin-page {
        --bf-ink: #26342a;
        --bf-muted: #788379;
        --bf-green: #354638;
        --bf-green-dark: #29372b;
        --bf-line: #e4e9e2;
        --bf-soft: #f3f6f1;
        color: var(--bf-ink);
        direction: rtl;
    }

    .banner-admin-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 22px;
    }

    .banner-admin-heading > div > span {
        color: #71836c;
        font-size: 11px;
        font-weight: 700;
    }

    .banner-admin-heading h1 {
        margin: 5px 0;
        color: var(--bf-ink);
        font-size: clamp(23px, 2.4vw, 29px);
        font-weight: 800;
    }

    .banner-admin-heading p {
        margin: 0;
        color: var(--bf-muted);
        font-size: 12px;
        line-height: 1.8;
    }

    .banner-back-link {
        display: inline-flex;
        min-height: 41px;
        align-items: center;
        padding: 0 14px;
        border: 1px solid var(--bf-line);
        border-radius: 10px;
        background: #fff;
        color: var(--bf-green);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .banner-form-errors {
        margin-bottom: 17px;
        padding: 13px 15px;
        border: 1px solid #f0d7d0;
        border-radius: 12px;
        background: #fff3f0;
        color: #8c4a3f;
        font-size: 12px;
        line-height: 1.9;
    }

    .banner-form-errors ul {
        margin: 5px 0 0;
        padding-right: 20px;
    }

    .banner-form-card {
        overflow: hidden;
        border: 1px solid var(--bf-line);
        border-radius: 17px;
        background: #fff;
        box-shadow: 0 5px 20px rgba(32,43,34,.045);
    }

    .banner-form-section {
        padding: 22px;
        border-bottom: 1px solid #edf0eb;
    }

    .banner-form-section:last-of-type {
        border-bottom: 0;
    }

    .banner-form-section h2 {
        margin: 0 0 4px;
        color: var(--bf-ink);
        font-size: 15px;
        font-weight: 800;
    }

    .banner-form-section > p {
        margin: 0 0 18px;
        color: var(--bf-muted);
        font-size: 11px;
        line-height: 1.8;
    }

    .banner-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .banner-field {
        min-width: 0;
    }

    .banner-field-full {
        grid-column: 1 / -1;
    }

    .banner-field label {
        display: block;
        margin-bottom: 7px;
        color: #39463c;
        font-size: 12px;
        font-weight: 700;
    }

    .banner-field input,
    .banner-field textarea {
        display: block;
        width: 100%;
        min-height: 44px;
        padding: 10px 12px;
        border: 1px solid #dfe5dc;
        border-radius: 10px;
        outline: none;
        background: #fcfdfb;
        color: var(--bf-ink);
        font: inherit;
        font-size: 12px;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .banner-field textarea {
        min-height: 105px;
        resize: vertical;
        line-height: 1.9;
    }

    .banner-field input:focus,
    .banner-field textarea:focus {
        border-color: #71836c;
        box-shadow: 0 0 0 3px rgba(113,131,108,.14);
    }

    .banner-field-help {
        display: block;
        margin-top: 6px;
        color: #879188;
        font-size: 10px;
        line-height: 1.8;
    }

    .banner-field-error {
        display: block;
        margin-top: 6px;
        color: #b42318;
        font-size: 11px;
    }

    .banner-image-preview {
        display: flex;
        min-height: 120px;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin-top: 10px;
        border: 1px dashed #d6dfd3;
        border-radius: 12px;
        background: #f8faf7;
        color: #879188;
        font-size: 11px;
    }

    .banner-image-preview img {
        display: block;
        width: 100%;
        max-height: 300px;
        object-fit: contain;
    }

    .banner-active-row {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 13px;
        border: 1px solid var(--bf-line);
        border-radius: 11px;
        background: #fbfcfa;
        cursor: pointer;
    }

    .banner-active-row input {
        width: 17px;
        height: 17px;
        flex: 0 0 17px;
        margin-top: 2px;
        accent-color: var(--bf-green);
    }

    .banner-active-row strong {
        display: block;
        color: #39463c;
        font-size: 12px;
    }

    .banner-active-row small {
        display: block;
        margin-top: 3px;
        color: var(--bf-muted);
        font-size: 10px;
        line-height: 1.7;
    }

    .banner-form-actions {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 10px;
        padding: 17px 22px;
        background: #fbfcfa;
    }

    .banner-submit,
    .banner-cancel {
        display: inline-flex;
        min-height: 43px;
        align-items: center;
        justify-content: center;
        padding: 0 17px;
        border: 1px solid transparent;
        border-radius: 10px;
        font: inherit;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .banner-submit {
        background: var(--bf-green);
        color: #fff;
    }

    .banner-submit:hover {
        background: var(--bf-green-dark);
    }

    .banner-cancel {
        border-color: var(--bf-line);
        background: #fff;
        color: var(--bf-muted);
    }

    @media (max-width: 650px) {
        .banner-admin-heading {
            align-items: stretch;
            flex-direction: column;
        }

        .banner-form-section {
            padding: 17px;
        }

        .banner-form-grid {
            grid-template-columns: 1fr;
        }

        .banner-field-full {
            grid-column: auto;
        }

        .banner-form-actions {
            align-items: stretch;
            flex-direction: column;
            padding: 15px 17px;
        }

        .banner-submit,
        .banner-cancel {
            width: 100%;
        }
    }

    body.dark .banner-form-card,
    body.dark .banner-form-actions,
    body.dark .banner-cancel,
    body.dark .banner-back-link {
        border-color: #39483c;
        background: #202c23;
        color: #edf2ed;
    }

    body.dark .banner-field label,
    body.dark .banner-active-row strong {
        color: #dfe8df;
    }

    body.dark .banner-field input,
    body.dark .banner-field textarea,
    body.dark .banner-active-row,
    body.dark .banner-image-preview {
        border-color: #39483c;
        background: #1d2921;
        color: #edf2ed;
    }
</style>
@endpush

<form
    class="banner-form-card"
    method="POST"
    action="{{ $editing ? route('admin.banners.update', $banner) : route('admin.banners.store') }}"
    enctype="multipart/form-data"
>
    @csrf

    @if ($editing)
        @method('PUT')
    @endif

    <section class="banner-form-section">
        <h2>محتوای اسلاید</h2>
        <p>عنوان و توضیحی را وارد کن که روی تصویر اسلایدر دیده می‌شود.</p>

        <div class="banner-form-grid">
            <div class="banner-field">
                <label for="eyebrow">عبارت بالای عنوان</label>
                <input
                    id="eyebrow"
                    name="eyebrow"
                    type="text"
                    maxlength="120"
                    value="{{ old('eyebrow', $banner->eyebrow) }}"
                    placeholder="مثلاً کالکشن جدید شهباز"
                >
                @error('eyebrow')
                    <span class="banner-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="banner-field">
                <label for="title">عنوان اسلاید <span aria-hidden="true">*</span></label>
                <input
                    id="title"
                    name="title"
                    type="text"
                    maxlength="180"
                    value="{{ old('title', $banner->title) }}"
                    placeholder="مثلاً استایل تازه برای روزهای تازه"
                    required
                >
                @error('title')
                    <span class="banner-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="banner-field banner-field-full">
                <label for="description">توضیحات</label>
                <textarea
                    id="description"
                    name="description"
                    maxlength="2000"
                    rows="4"
                    placeholder="یک توضیح کوتاه دربارهٔ این مجموعه یا پیشنهاد بنویس."
                >{{ old('description', $banner->description) }}</textarea>
                @error('description')
                    <span class="banner-field-error">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </section>

    <section class="banner-form-section">
        <h2>تصویرها</h2>
        <p>تصویر اصلی برای همهٔ نمایشگرها استفاده می‌شود. تصویر موبایل اختیاری است.</p>

        <div class="banner-form-grid">
            <div class="banner-field">
                <label for="image">
                    تصویر اصلی
                    @unless ($editing)<span aria-hidden="true">*</span>@endunless
                </label>

                <input
                    id="image"
                    name="image"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    @unless ($editing) required @endunless
                >

                <small class="banner-field-help">JPG، PNG یا WebP؛ حداکثر ۸ مگابایت.</small>

                <div class="banner-image-preview" id="main-image-preview">
                    @if ($editing && $banner->image_path)
                        <img
                            src="{{ asset('storage/'.$banner->image_path) }}"
                            alt="{{ $banner->image_alt ?: $banner->title }}"
                        >
                    @else
                        پیش‌نمایش تصویر اصلی
                    @endif
                </div>

                @error('image')
                    <span class="banner-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="banner-field">
                <label for="mobile_image">تصویر مخصوص موبایل</label>

                <input
                    id="mobile_image"
                    name="mobile_image"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                >

                <small class="banner-field-help">اختیاری؛ اگر انتخاب نشود تصویر اصلی در موبایل هم نمایش داده می‌شود.</small>

                <div class="banner-image-preview" id="mobile-image-preview">
                    @if ($editing && $banner->mobile_image_path)
                        <img
                            src="{{ asset('storage/'.$banner->mobile_image_path) }}"
                            alt="{{ $banner->image_alt ?: $banner->title }}"
                        >
                    @else
                        پیش‌نمایش تصویر موبایل
                    @endif
                </div>

                @error('mobile_image')
                    <span class="banner-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="banner-field banner-field-full">
                <label for="image_alt">متن جایگزین تصویر</label>
                <input
                    id="image_alt"
                    name="image_alt"
                    type="text"
                    maxlength="180"
                    value="{{ old('image_alt', $banner->image_alt) }}"
                    placeholder="توضیح کوتاه تصویر برای دسترس‌پذیری"
                >
                @error('image_alt')
                    <span class="banner-field-error">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </section>

    <section class="banner-form-section">
        <h2>دکمه و ترتیب نمایش</h2>
        <p>برای دکمه، متن و نشانی مقصد را وارد کن؛ نشانی می‌تواند لینک کامل یا مسیر داخلی سایت باشد.</p>

        <div class="banner-form-grid">
            <div class="banner-field">
                <label for="button_text">متن دکمه</label>
                <input
                    id="button_text"
                    name="button_text"
                    type="text"
                    maxlength="80"
                    value="{{ old('button_text', $banner->button_text) }}"
                    placeholder="مثلاً مشاهدهٔ محصولات"
                >
                @error('button_text')
                    <span class="banner-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="banner-field">
                <label for="button_url">نشانی مقصد دکمه</label>
                <input
                    id="button_url"
                    name="button_url"
                    type="text"
                    maxlength="2048"
                    dir="ltr"
                    value="{{ old('button_url', $banner->button_url) }}"
                    placeholder="/categories/men یا https://example.com"
                >
                @error('button_url')
                    <span class="banner-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="banner-field">
                <label for="sort_order">ترتیب نمایش</label>
                <input
                    id="sort_order"
                    name="sort_order"
                    type="number"
                    min="0"
                    max="65535"
                    value="{{ old('sort_order', $banner->sort_order ?? 0) }}"
                    required
                >
                <small class="banner-field-help">عدد کمتر زودتر نمایش داده می‌شود.</small>
                @error('sort_order')
                    <span class="banner-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="banner-field banner-field-full">
                <input type="hidden" name="is_active" value="0">
                <label class="banner-active-row" for="is_active">
                    <input
                        id="is_active"
                        name="is_active"
                        type="checkbox"
                        value="1"
                        @checked((bool) old('is_active', $banner->is_active ?? true))
                    >
                    <span>
                        <strong>نمایش اسلاید فعال باشد</strong>
                        <small>برای نمایش، تاریخ شروع و پایان هم باید با زمان فعلی سازگار باشند.</small>
                    </span>
                </label>
                @error('is_active')
                    <span class="banner-field-error">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </section>

    <section class="banner-form-section">
        <h2>زمان‌بندی نمایش</h2>
        <p>اگر تاریخ‌ها خالی باشند، اسلاید در بازهٔ زمانی محدود نمی‌شود.</p>

        <div class="banner-form-grid">
            <div class="banner-field">
                <label for="starts_at">شروع نمایش</label>
                <input
                    id="starts_at"
                    name="starts_at"
                    type="datetime-local"
                    value="{{ $startsAt }}"
                >
                @error('starts_at')
                    <span class="banner-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="banner-field">
                <label for="ends_at">پایان نمایش</label>
                <input
                    id="ends_at"
                    name="ends_at"
                    type="datetime-local"
                    value="{{ $endsAt }}"
                >
                @error('ends_at')
                    <span class="banner-field-error">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </section>

    <div class="banner-form-actions">
        <button type="submit" class="banner-submit">
            {{ $editing ? 'ذخیرهٔ تغییرات اسلاید' : 'ایجاد اسلاید' }}
        </button>

        <a href="{{ route('admin.banners.index') }}" class="banner-cancel">
            انصراف
        </a>
    </div>
</form>

@push('scripts')
<script>
(() => {
    const bindImagePreview = (inputId, previewId, altText) => {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);

        if (!input || !preview) {
            return;
        }

        input.addEventListener('change', () => {
            const file = input.files?.[0];

            if (!file) {
                return;
            }

            const image = document.createElement('img');
            image.src = URL.createObjectURL(file);
            image.alt = altText;

            preview.replaceChildren(image);
        });
    };

    bindImagePreview(
        'image',
        'main-image-preview',
        'پیش‌نمایش تصویر اصلی اسلایدر'
    );

    bindImagePreview(
        'mobile_image',
        'mobile-image-preview',
        'پیش‌نمایش تصویر موبایل اسلایدر'
    );
})();
</script>
@endpush