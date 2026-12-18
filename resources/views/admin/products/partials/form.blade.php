@php
    $editing = isset($product) && $product->exists;

    $sizes = old('sizes', $editing ? ($product->sizes ?? []) : []);
    $colors = old('colors', $editing ? ($product->colors ?? []) : []);

    $sizes = is_array($sizes) && count($sizes) ? $sizes : [''];
    $colors = is_array($colors) && count($colors) ? $colors : [''];

    $inventory = $editing ? $product->inventory : null;

    $trackingInventory = old(
        'track_inventory',
        $editing ? $product->track_inventory : false
    );

    $variantMode = (bool) old(
        'uses_variant_inventory',
        $editing && $product->uses_variant_inventory
    );

    $modeLocked = $editing;

    if ($editing) {
        $variantMode = (bool) $product->uses_variant_inventory;
    }

    $variantRows = old(
        'variants',
        $editing
            ? $product->variants
                ->where('is_active', true)
                ->map(fn ($variant) => [
                    'size' => $variant->size,
                    'color' => $variant->color,
                    'quantity' => $variant->quantity,
                ])->values()->all()
            : []
    );

    if (!is_array($variantRows)) {
        $variantRows = [];
    }

    if ($variantMode) {
        $trackingInventory = true;
    }

    $isActive = old(
        'is_active',
        $editing ? $product->is_active : true
    );

    $isFeatured = old(
        'is_featured',
        $editing ? $product->is_featured : false
    );

    $isLimited = old(
        'is_limited_collection',
        $editing ? $product->is_limited_collection : false
    );

    $publishedAt = old(
        'published_at',
        $editing && $product->published_at
            ? $product->published_at->format('Y-m-d\TH:i')
            : ''
    );
@endphp

<style>
    #variant-inventory-panel[hidden],
    #legacy-quantity-group[hidden],
    #legacy-backorder-group[hidden] {
        display: none !important;
    }

    .variant-table-wrapper {
        width: 100%;
        overflow-x: auto;
        margin-top: 16px;
    }

    .variant-inventory-table {
        width: 100%;
        border-collapse: collapse;
        text-align: right;
        min-width: 280px;
    }

    .variant-inventory-table th,
    .variant-inventory-table td {
        padding: 12px 8px;
        border-bottom: 1px solid rgba(128, 128, 128, 0.18);
    }

    .variant-inventory-table input {
        width: 100%;
        min-width: 70px;
    }

    .variant-total-box {
        margin-top: 16px;
        padding: 16px;
        border: 1px solid rgba(128, 128, 128, 0.22);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .variant-total-box strong {
        font-size: 20px;
    }
</style>

<div
    class="product-form-layout"
    data-locked-variant-mode="{{ $modeLocked && $variantMode ? 'true' : 'false' }}"
    data-variant-rows="{{ json_encode(array_values($variantRows), JSON_UNESCAPED_UNICODE) }}"
>
    {{-- اطلاعات اصلی محصول --}}

    <section class="product-form-card">

        <div class="product-form-section-heading">
            <span class="form-section-icon">01</span>

            <div>
                <h2>اطلاعات اصلی محصول</h2>
                <p>نام، شناسه و توضیحات محصول را وارد کن.</p>
            </div>
        </div>

        <div class="product-form-grid">

            <div class="product-input-group full">

                <label for="name">
                    نام محصول <span class="required">*</span>
                </label>

                <input
                    id="name"
                    name="name"
                    type="text"
                    maxlength="180"
                    value="{{ old('name', $product?->name) }}"
                    placeholder="مثلاً پیراهن مردانه زیتونی"
                    required
                >

                @error('name')
                    <small class="field-error">{{ $message }}</small>
                @enderror

            </div>

            <div class="product-input-group">

                <label for="slug">آدرس اختصاصی محصول (Slug)</label>

                <input
                    id="slug"
                    name="slug"
                    type="text"
                    maxlength="120"
                    dir="ltr"
                    value="{{ old('slug', $product?->slug) }}"
                    placeholder="olive-mens-shirt"
                >

                <small class="field-help">
                    در صورت خالی بودن، آدرس به‌صورت خودکار ساخته می‌شود.
                </small>

                @error('slug')
                    <small class="field-error">{{ $message }}</small>
                @enderror

            </div>

            <div class="product-input-group">

                <label for="sku">کد داخلی محصول (SKU)</label>

                <input
                    id="sku"
                    name="sku"
                    type="text"
                    maxlength="80"
                    dir="ltr"
                    value="{{ old('sku', $product?->sku) }}"
                    placeholder="SH-MEN-001"
                >

                @error('sku')
                    <small class="field-error">{{ $message }}</small>
                @enderror

            </div>

            <div class="product-input-group">

                <label for="barcode">بارکد</label>

                <input
                    id="barcode"
                    name="barcode"
                    type="text"
                    maxlength="100"
                    dir="ltr"
                    value="{{ old('barcode', $product?->barcode) }}"
                    placeholder="شناسه بارکد کالا"
                >

                @error('barcode')
                    <small class="field-error">{{ $message }}</small>
                @enderror

            </div>

            <div class="product-input-group full">

                <label for="description">توضیحات محصول</label>

                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    placeholder="توضیحات کامل محصول، جنس پارچه و ویژگی‌های آن..."
                >{{ old('description', $product?->description) }}</textarea>

                @error('description')
                    <small class="field-error">{{ $message }}</small>
                @enderror

            </div>

        </div>

    </section>


    {{-- دسته‌بندی --}}

    <section class="product-form-card">

        <div class="product-form-section-heading">

            <span class="form-section-icon">02</span>

            <div>
                <h2>دسته‌بندی محصول</h2>
                <p>محصول در کدام بخش فروشگاه نمایش داده شود؟</p>
            </div>

        </div>

        <div class="product-input-group">

            <label for="category_id">
                دسته‌بندی <span class="required">*</span>
            </label>

            <select id="category_id" name="category_id" required>

                <option value="">انتخاب دسته‌بندی</option>

                @foreach ($categories as $category)

                    <option
                        value="{{ $category->id }}"
                        @selected((string) old('category_id', $product?->category_id) === (string) $category->id)
                    >
                        {{ $category->parent ? $category->parent->name . ' / ' : '' }}{{ $category->name }}
                    </option>

                @endforeach

            </select>

            @error('category_id')
                <small class="field-error">{{ $message }}</small>
            @enderror

        </div>

    </section>


    {{-- قیمت‌گذاری --}}

    <section class="product-form-card">

        <div class="product-form-section-heading">

            <span class="form-section-icon">03</span>

            <div>
                <h2>قیمت‌گذاری</h2>
                <p>قیمت فروش و قیمت قبل از تخفیف را مشخص کن.</p>
            </div>

        </div>

        <div class="product-form-grid">

            <div class="product-input-group">

                <label for="price">
                    قیمت فروش <span class="required">*</span>
                </label>

                <div class="price-input-wrapper">

                    <input
                        id="price"
                        name="price"
                        type="number"
                        min="0"
                        step="1"
                        value="{{ old('price', $product?->price) }}"
                        placeholder="1200000"
                        required
                    >

                    <span>واحد پول</span>

                </div>

                <small class="field-help">
                    واحد پول باید با تنظیمات و مبالغ سفارش‌های فروشگاه هماهنگ باشد.
                </small>

                @error('price')
                    <small class="field-error">{{ $message }}</small>
                @enderror

            </div>

            <div class="product-input-group">

                <label for="compare_at_price">
                    قیمت قبل از تخفیف
                </label>

                <div class="price-input-wrapper">

                    <input
                        id="compare_at_price"
                        name="compare_at_price"
                        type="number"
                        min="0"
                        step="1"
                        value="{{ old('compare_at_price', $product?->compare_at_price) }}"
                        placeholder="1500000"
                    >

                    <span>واحد پول</span>

                </div>

                @error('compare_at_price')
                    <small class="field-error">{{ $message }}</small>
                @enderror

            </div>

            <div class="product-input-group">

                <label for="badge">نشان محصول</label>

                <input
                    id="badge"
                    name="badge"
                    type="text"
                    maxlength="80"
                    value="{{ old('badge', $product?->badge) }}"
                    placeholder="مثلاً جدید، پرفروش"
                >

                @error('badge')
                    <small class="field-error">{{ $message }}</small>
                @enderror

            </div>

            <div class="product-input-group">

                <label for="sort_order">ترتیب نمایش</label>

                <input
                    id="sort_order"
                    name="sort_order"
                    type="number"
                    min="0"
                    max="65535"
                    value="{{ old('sort_order', $product?->sort_order ?? 0) }}"
                >

                @error('sort_order')
                    <small class="field-error">{{ $message }}</small>
                @enderror

            </div>

        </div>

    </section>


    {{-- ویژگی‌های محصول --}}

    <section class="product-form-card">

        <div class="product-form-section-heading">

            <span class="form-section-icon">04</span>

            <div>
                <h2>رنگ و سایز محصول</h2>
                <p>رنگ‌ها و سایزهای قابل انتخاب مشتری را وارد کن.</p>
            </div>

        </div>

        <div class="product-form-grid">

            <div class="product-input-group">

                <label>سایزها</label>

                <div
                    class="dynamic-field-list"
                    data-dynamic-list="sizes"
                >

                    @foreach ($sizes as $size)

                        <div class="dynamic-field-row">

                            <input
                                type="text"
                                name="sizes[]"
                                maxlength="40"
                                value="{{ $size }}"
                                placeholder="مثلاً L یا XL"
                            >

                            <button
                                type="button"
                                class="dynamic-remove-btn"
                                aria-label="حذف سایز"
                            >
                                ×
                            </button>

                        </div>

                    @endforeach

                </div>

                <button
                    type="button"
                    class="dynamic-add-btn"
                    data-add-field="sizes"
                >
                    ＋ افزودن سایز
                </button>

                @error('sizes.*')
                    <small class="field-error">{{ $message }}</small>
                @enderror

            </div>

            <div class="product-input-group">

                <label>رنگ‌ها</label>

                <div
                    class="dynamic-field-list"
                    data-dynamic-list="colors"
                >

                    @foreach ($colors as $color)

                        <div class="dynamic-field-row">

                            <input
                                type="text"
                                name="colors[]"
                                maxlength="60"
                                value="{{ $color }}"
                                placeholder="مثلاً مشکی"
                            >

                            <button
                                type="button"
                                class="dynamic-remove-btn"
                                aria-label="حذف رنگ"
                            >
                                ×
                            </button>

                        </div>

                    @endforeach

                </div>

                <button
                    type="button"
                    class="dynamic-add-btn"
                    data-add-field="colors"
                >
                    ＋ افزودن رنگ
                </button>

                @error('colors.*')
                    <small class="field-error">{{ $message }}</small>
                @enderror

            </div>

        </div>

        <div class="product-form-note">
            برای تعیین موجودی مستقل هر ترکیب، گزینه موجودی مستقل
            را در بخش مدیریت موجودی فعال کن.
        </div>

    </section>


    {{-- تصاویر محصول --}}

    <section class="product-form-card">

        <div class="product-form-section-heading">

            <span class="form-section-icon">05</span>

            <div>
                <h2>تصاویر محصول</h2>
                <p>تصویر اصلی و تصاویر تکمیلی محصول را بارگذاری کن.</p>
            </div>

        </div>

        <div class="product-form-grid">

            <div class="product-input-group full">

                <label for="image">تصویر اصلی محصول</label>

                <div class="image-upload-area">

                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    >

                    <div class="image-upload-content">

                        <span>＋</span>

                        <strong>انتخاب تصویر اصلی</strong>

                        <small>
                            JPG، PNG یا WebP · حداکثر ۵ مگابایت
                        </small>

                    </div>

                </div>

                <div
                    class="main-image-preview"
                    id="main-image-preview"
                >

                    @if ($product?->image_path)

                        <img
                            src="{{ $product->image_url }}"
                            alt="{{ $product->image_alt ?: $product->name }}"
                        >

                    @endif

                </div>

                @error('image')
                    <small class="field-error">{{ $message }}</small>
                @enderror

            </div>

            <div class="product-input-group full">

                <label for="images">تصاویر گالری</label>

                <input
                    type="file"
                    id="images"
                    name="images[]"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    multiple
                    class="gallery-file-input"
                >

                <small class="field-help">
                    حداکثر ۸ تصویر جدید، هرکدام تا ۵ مگابایت.
                </small>

                @error('images')
                    <small class="field-error">{{ $message }}</small>
                @enderror

                @error('images.*')
                    <small class="field-error">{{ $message }}</small>
                @enderror

                @if ($product?->images?->isNotEmpty())

                    <div class="existing-gallery">

                        <strong>تصاویر گالری فعلی</strong>

                        <div class="gallery-preview-grid">

                            @foreach ($product->images as $image)

                                <img
                                    src="{{ asset($image->path) }}"
                                    alt="{{ $image->alt ?: $product->name }}"
                                    loading="lazy"
                                >

                            @endforeach

                        </div>

                        <small class="field-help">
                            تصاویر قبلی محصول حفظ می‌شوند.
                        </small>

                    </div>

                @endif

                <div
                    class="gallery-preview-grid"
                    id="gallery-preview"
                ></div>

            </div>

            <div class="product-input-group full">

                <label for="image_alt">
                    متن جایگزین تصویر اصلی
                </label>

                <input
                    id="image_alt"
                    name="image_alt"
                    type="text"
                    maxlength="180"
                    value="{{ old('image_alt', $product?->image_alt) }}"
                    placeholder="توضیح کوتاه تصویر برای SEO"
                >

                @error('image_alt')
                    <small class="field-error">{{ $message }}</small>
                @enderror

            </div>

        </div>

    </section>


    {{-- مدیریت موجودی --}}

    <section class="product-form-card">

        <div class="product-form-section-heading">

            <span class="form-section-icon">06</span>

            <div>
                <h2>مدیریت موجودی</h2>
                <p>موجودی کلی یا مستقل رنگ و سایز را تعیین کن.</p>
            </div>

        </div>

        <input
            type="hidden"
            name="track_inventory"
            value="0"
        >

        <label class="product-toggle-row">

            <input
                type="checkbox"
                name="track_inventory"
                value="1"
                id="track_inventory"
                @checked((bool) $trackingInventory)
            >

            <span class="custom-toggle"></span>

            <span>
                <strong>فعال‌سازی کنترل موجودی</strong>
                <small>مدیریت تعداد کالا توسط سیستم انبار</small>
            </span>

        </label>

        <div
            class="product-inventory-fields"
            id="product-inventory-fields"
            @style(['display: none' => ! (bool) $trackingInventory])
        >

            {{-- فعال‌سازی موجودی مستقل --}}

            <input
                type="hidden"
                name="uses_variant_inventory"
                value="{{ $modeLocked && $variantMode ? 1 : 0 }}"
            >

            <label class="product-toggle-row">

                <input
                    type="checkbox"
                    name="uses_variant_inventory"
                    id="uses_variant_inventory"
                    value="1"
                    @checked($variantMode)
                    @disabled($modeLocked)
                >

                <span class="custom-toggle"></span>

                <span>
                    <strong>موجودی مستقل برای هر رنگ و سایز</strong>

                    <small>
                        {{ $modeLocked
                            ? 'نوع موجودی محصول ثبت‌شده فعلاً ثابت است.'
                            : 'برای هر ترکیب رنگ و سایز موجودی جداگانه ثبت کن.' }}
                    </small>
                </span>

            </label>

            @error('uses_variant_inventory')
                <small class="field-error">{{ $message }}</small>
            @enderror

            {{-- جدول موجودی مستقل --}}

            <div
                id="variant-inventory-panel"
                class="product-input-group"
                hidden
            >

                <div class="product-form-note">
                    محصول دارای موجودی مستقل تا تکمیل سیستم خرید
                    به‌صورت غیرفعال ذخیره می‌شود.
                    برای حذف یک ترکیب ثبت‌شده، ابتدا موجودی آن
                    را صفر و ذخیره کن.
                </div>

                <div
                    id="variant-matrix-message"
                    class="field-error"
                    aria-live="polite"
                ></div>

                <div class="variant-table-wrapper">

                    <table class="variant-inventory-table">

                        <thead>
                            <tr>
                                <th scope="col">رنگ</th>
                                <th scope="col">سایز</th>
                                <th scope="col">موجودی</th>
                            </tr>
                        </thead>

                        <tbody id="variant-matrix-body">
                        </tbody>

                    </table>

                </div>

                <div class="variant-total-box">

                    <span>موجودی کل محصول</span>

                    <div>
                        <strong id="variant-total">۰</strong>
                        عدد
                    </div>

                </div>

                @error('variants')
                    <small class="field-error">{{ $message }}</small>
                @enderror

                @error('variants.*.quantity')
                    <small class="field-error">{{ $message }}</small>
                @enderror

                <noscript>
                    برای ثبت موجودی مستقل باید جاوااسکریپت مرورگر فعال باشد.
                </noscript>

            </div>

            {{-- موجودی عادی --}}

            <div class="product-form-grid">

                <div
                    class="product-input-group"
                    id="legacy-quantity-group"
                >

                    <label for="inventory_quantity">
                        تعداد کل موجودی
                    </label>

                    <input
                        id="inventory_quantity"
                        name="inventory_quantity"
                        type="number"
                        min="0"
                        step="1"
                        value="{{ old('inventory_quantity', $inventory?->quantity ?? 0) }}"
                    >

                    @error('inventory_quantity')
                        <small class="field-error">{{ $message }}</small>
                    @enderror

                </div>

                <div class="product-input-group">

                    <label for="low_stock_threshold">
                        حد هشدار موجودی کم
                    </label>

                    <input
                        id="low_stock_threshold"
                        name="low_stock_threshold"
                        type="number"
                        min="0"
                        step="1"
                        value="{{ old('low_stock_threshold', $inventory?->low_stock_threshold ?? ($defaultLowStockThreshold ?? 5)) }}"
                    >

                    @error('low_stock_threshold')
                        <small class="field-error">{{ $message }}</small>
                    @enderror

                </div>

            </div>

            <label
                class="product-check-row"
                id="legacy-backorder-group"
            >

                <input
                    type="checkbox"
                    name="allow_backorder"
                    value="1"
                    @checked((bool) old('allow_backorder', $inventory?->allow_backorder ?? false))
                >

                <span>اجازه ثبت سفارش در زمان اتمام موجودی</span>

            </label>

        </div>

        @error('inventory_quantity')
            <small class="field-error">{{ $message }}</small>
        @enderror

    </section>


    {{-- انتشار و SEO --}}

    <section class="product-form-card">

        <div class="product-form-section-heading">

            <span class="form-section-icon">07</span>

            <div>
                <h2>انتشار و تنظیمات SEO</h2>
                <p>وضعیت نمایش و اطلاعات موتورهای جست‌وجو.</p>
            </div>

        </div>

        <div class="product-checkbox-grid">

            <label class="product-check-row">

                <input
                    type="hidden"
                    name="is_active"
                    value="0"
                >

                <input
                    type="checkbox"
                    name="is_active"
                    id="product_is_active"
                    value="1"
                    @checked((bool) $isActive)
                >

                <span>محصول فعال و قابل نمایش باشد</span>

            </label>

            <label class="product-check-row">

                <input
                    type="checkbox"
                    name="is_featured"
                    value="1"
                    @checked((bool) $isFeatured)
                >

                <span>محصول ویژه باشد</span>

            </label>

            <label class="product-check-row">

                <input
                    type="checkbox"
                    name="is_limited_collection"
                    value="1"
                    @checked((bool) $isLimited)
                >

                <span>عضو مجموعه محدود باشد</span>

            </label>

        </div>

        <div class="product-form-grid product-seo-fields">

            <div class="product-input-group">

                <label for="published_at">زمان انتشار</label>

                <input
                    id="published_at"
                    name="published_at"
                    type="datetime-local"
                    value="{{ $publishedAt }}"
                >

                @error('published_at')
                    <small class="field-error">{{ $message }}</small>
                @enderror

            </div>

            <div class="product-input-group">

                <label for="weight_grams">وزن (گرم)</label>

                <input
                    id="weight_grams"
                    name="weight_grams"
                    type="number"
                    min="0"
                    value="{{ old('weight_grams', $product?->weight_grams) }}"
                    placeholder="مثلاً ۵۰۰"
                >

                @error('weight_grams')
                    <small class="field-error">{{ $message }}</small>
                @enderror

            </div>

            <div class="product-input-group full">

                <label for="meta_title">عنوان SEO</label>

                <input
                    id="meta_title"
                    name="meta_title"
                    type="text"
                    maxlength="180"
                    value="{{ old('meta_title', $product?->meta_title) }}"
                    placeholder="عنوان مناسب برای موتورهای جست‌وجو"
                >

                @error('meta_title')
                    <small class="field-error">{{ $message }}</small>
                @enderror

            </div>

            <div class="product-input-group full">

                <label for="meta_description">توضیحات SEO</label>

                <textarea
                    id="meta_description"
                    name="meta_description"
                    rows="3"
                    maxlength="320"
                    placeholder="توضیح مختصر محصول برای موتورهای جست‌وجو"
                >{{ old('meta_description', $product?->meta_description) }}</textarea>

                @error('meta_description')
                    <small class="field-error">{{ $message }}</small>
                @enderror

            </div>

        </div>

    </section>


    {{-- دکمه‌های فرم --}}

    <div class="product-form-footer">

        <a
            href="{{ route('admin.products.index') }}"
            class="product-form-cancel"
        >
            انصراف
        </a>

        <button
            type="submit"
            class="product-form-submit"
        >
            {{ $editing ? 'ذخیره تغییرات محصول' : 'ثبت محصول جدید' }}
            <span>←</span>
        </button>

    </div>

</div>


@push('scripts')

<script>
(() => {

    const formRoot = document.querySelector(
        '.product-form-layout'
    );

    if (!formRoot) return;

    const inventoryToggle = document.getElementById(
        'track_inventory'
    );

    const inventoryFields = document.getElementById(
        'product-inventory-fields'
    );

    const variantToggle = document.getElementById(
        'uses_variant_inventory'
    );

    const variantPanel = document.getElementById(
        'variant-inventory-panel'
    );

    const variantBody = document.getElementById(
        'variant-matrix-body'
    );

    const totalEl = document.getElementById(
        'variant-total'
    );

    const matrixMessage = document.getElementById(
        'variant-matrix-message'
    );

    const legacyQuantity = document.getElementById(
        'inventory_quantity'
    );

    const legacyQuantityGroup = document.getElementById(
        'legacy-quantity-group'
    );

    const backorderGroup = document.getElementById(
        'legacy-backorder-group'
    );

    const backorder = backorderGroup.querySelector('input');

    const publishCheckbox = document.getElementById(
        'product_is_active'
    );

const lockedVariantMode =
    formRoot.dataset.lockedVariantMode === 'true';

const initialRows = JSON.parse(
    formRoot.dataset.variantRows || '[]'
);

    const values = new Map();

    let publishChoice = publishCheckbox.checked;

    let previousVariantMode = false;


    /*
    |--------------------------------------------------------------------------
    | تولید کلید ترکیب رنگ و سایز
    |--------------------------------------------------------------------------
    */

    function key(size, color) {
        return JSON.stringify([
            String(size ?? '').trim().toLowerCase(),
            String(color ?? '').trim().toLowerCase()
        ]);
    }

    for (const row of initialRows) {
        if (row && typeof row === 'object') {

            values.set(
                key(row.size, row.color),
                String(row.quantity ?? 0)
            );

        }
    }


    /*
    |--------------------------------------------------------------------------
    | دریافت رنگ‌ها و سایزها
    |--------------------------------------------------------------------------
    */

    function options(field) {

        const unique = new Map();

        const inputs = formRoot.querySelectorAll(
            'input[name="' + field + '[]"]'
        );

        for (const input of inputs) {

            const value = input.value.trim();

            if (
                value
                && !unique.has(value.toLowerCase())
            ) {
                unique.set(
                    value.toLowerCase(),
                    value
                );
            }
        }

        return [...unique.values()];
    }


    /*
    |--------------------------------------------------------------------------
    | محاسبه موجودی کل
    |--------------------------------------------------------------------------
    */

    function updateTotal() {

        let total = 0;

        const inputs = variantBody.querySelectorAll(
            'input[type="number"]'
        );

        for (const input of inputs) {

            const number = Number(input.value);

            if (
                Number.isFinite(number)
                && number >= 0
            ) {
                total += number;
            }

        }

        totalEl.textContent = total.toLocaleString(
            'fa-IR'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | ساخت جدول خودکار موجودی
    |--------------------------------------------------------------------------
    */

    function renderVariantMatrix() {

        const enabled =
            inventoryToggle.checked
            && variantToggle.checked;

        variantPanel.hidden = !enabled;

        legacyQuantityGroup.hidden = enabled;

        backorderGroup.hidden = enabled;

        legacyQuantity.disabled = enabled;

        backorder.disabled = enabled;

        variantBody.replaceChildren();

        matrixMessage.textContent = '';

        if (!enabled) return;

        const sizes = options('sizes');
        const colors = options('colors');

        if (!sizes.length && !colors.length) {

            matrixMessage.textContent =
                'ابتدا حداقل یک رنگ یا سایز وارد کن.';

            updateTotal();

            return;
        }

        const sizeOptions = sizes.length
            ? sizes
            : [''];

        const colorOptions = colors.length
            ? colors
            : [''];

        if (
            sizeOptions.length * colorOptions.length > 100
        ) {

            matrixMessage.textContent =
                'حداکثر ۱۰۰ ترکیب قابل ثبت است.';

            updateTotal();

            return;
        }

        let index = 0;

        for (const color of colorOptions) {

            for (const size of sizeOptions) {

                const row = document.createElement('tr');

                const colorCell = document.createElement('td');

                const sizeCell = document.createElement('td');

                const amountCell = document.createElement('td');

                colorCell.textContent = color || '—';

                sizeCell.textContent = size || '—';

                const pair = key(size, color);

                for (const [field, value] of [
                    ['size', size],
                    ['color', color]
                ]) {

                    const hidden = document.createElement(
                        'input'
                    );

                    hidden.type = 'hidden';

                    hidden.name =
                        'variants[' + index + '][' + field + ']';

                    hidden.value = value;

                    amountCell.appendChild(hidden);
                }

                const amount = document.createElement(
                    'input'
                );

                amount.type = 'number';

                amount.name =
                    'variants[' + index + '][quantity]';

                amount.min = '0';

                amount.max = '1000000';

                amount.step = '1';

                amount.required = true;

                amount.setAttribute(
                    'aria-label',
                    'موجودی ' + (color || '') + ' ' + (size || '')
                );

                amount.value = values.get(pair) ?? '0';

                amount.addEventListener('input', () => {

                    values.set(pair, amount.value);

                    updateTotal();

                });

                amountCell.appendChild(amount);

                row.append(
                    colorCell,
                    sizeCell,
                    amountCell
                );

                variantBody.appendChild(row);

                index++;
            }

        }

        updateTotal();

    }


    /*
    |--------------------------------------------------------------------------
    | افزودن و حذف رنگ و سایز
    |--------------------------------------------------------------------------
    */

    formRoot.addEventListener('click', (event) => {

        const addButton = event.target.closest(
            '[data-add-field]'
        );

        if (addButton) {

            const fieldName = addButton.dataset.addField;

            const list = formRoot.querySelector(
                '[data-dynamic-list="' + fieldName + '"]'
            );

            if (!list) return;

            if (
                list.querySelectorAll('.dynamic-field-row').length >= 30
            ) {
                return;
            }

            const row = document.createElement('div');

            row.className = 'dynamic-field-row';

            const input = document.createElement('input');

            input.type = 'text';

            input.name = fieldName + '[]';

            input.maxLength = fieldName === 'sizes'
                ? 40
                : 60;

            input.placeholder = fieldName === 'sizes'
                ? 'مثلاً L یا XL'
                : 'مثلاً مشکی';

            const remove = document.createElement(
                'button'
            );

            remove.type = 'button';

            remove.className = 'dynamic-remove-btn';

            remove.textContent = '×';

            remove.setAttribute(
                'aria-label',
                'حذف مورد'
            );

            row.append(input, remove);

            list.appendChild(row);

            input.focus();

            return;
        }

        const removeButton = event.target.closest(
            '.dynamic-remove-btn'
        );

        if (removeButton) {

            const list = removeButton.closest(
                '[data-dynamic-list]'
            );

            const rows = list?.querySelectorAll(
                '.dynamic-field-row'
            );

            if (!list || !rows) return;

            if (rows.length === 1) {

                const input = rows[0].querySelector('input');

                if (input) input.value = '';

            } else {

                removeButton.closest(
                    '.dynamic-field-row'
                )?.remove();

            }

            renderVariantMatrix();
        }

    });


    /*
    |--------------------------------------------------------------------------
    | مدیریت وضعیت موجودی
    |--------------------------------------------------------------------------
    */

    function syncInventoryUI() {

        if (lockedVariantMode) {
            inventoryToggle.checked = true;
        }

        if (
            !inventoryToggle.checked
            && !lockedVariantMode
        ) {
            variantToggle.checked = false;
        }

        inventoryFields.style.display =
            inventoryToggle.checked ? 'block' : 'none';

        const enabled =
            inventoryToggle.checked
            && variantToggle.checked;

        if (enabled && !previousVariantMode) {
            publishChoice = publishCheckbox.checked;
        }

        if (enabled) {
            publishCheckbox.checked = false;
            publishCheckbox.disabled = true;
        } else {
            publishCheckbox.disabled = false;

            if (previousVariantMode) {
                publishCheckbox.checked = publishChoice;
            }
        }

        previousVariantMode = enabled;

        renderVariantMatrix();
    }

    inventoryToggle.addEventListener(
        'change',
        syncInventoryUI
    );

    variantToggle.addEventListener(
        'change',
        syncInventoryUI
    );

    formRoot.addEventListener('input', (event) => {

        if (
            event.target.matches(
                'input[name="sizes[]"], input[name="colors[]"]'
            )
        ) {
            renderVariantMatrix();
        }

    });

    syncInventoryUI();


    /*
    |--------------------------------------------------------------------------
    | پیش‌نمایش تصویر اصلی
    |--------------------------------------------------------------------------
    */

    const mainInput = document.getElementById('image');

    const mainPreview = document.getElementById(
        'main-image-preview'
    );

    mainInput?.addEventListener('change', () => {

        const file = mainInput.files?.[0];

        if (!file || !mainPreview) return;

        mainPreview.replaceChildren();

        const image = document.createElement('img');

        image.alt = 'پیش‌نمایش تصویر اصلی محصول';

        image.src = URL.createObjectURL(file);

        mainPreview.appendChild(image);

    });


    /*
    |--------------------------------------------------------------------------
    | پیش‌نمایش تصاویر گالری
    |--------------------------------------------------------------------------
    */

    const galleryInput = document.getElementById('images');

    const galleryPreview = document.getElementById(
        'gallery-preview'
    );

    galleryInput?.addEventListener('change', () => {

        if (!galleryPreview) return;

        galleryPreview.replaceChildren();

        Array.from(galleryInput.files || []).forEach(
            (file) => {

                const image = document.createElement('img');

                image.alt = 'پیش‌نمایش تصویر گالری';

                image.src = URL.createObjectURL(file);

                    galleryPreview.appendChild(image);

                }
            );

        });

    })();
    </script>

    @endpush
