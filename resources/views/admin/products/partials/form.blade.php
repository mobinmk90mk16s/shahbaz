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

    $isActive = old('is_active', $editing ? $product->is_active : true);
    $isFeatured = old('is_featured', $editing ? $product->is_featured : false);
    $isLimited = old('is_limited_collection', $editing ? $product->is_limited_collection : false);

    $publishedAt = old(
        'published_at',
        $editing && $product->published_at
            ? $product->published_at->format('Y-m-d\TH:i')
            : ''
    );
@endphp

<div class="product-form-layout">

    {{-- اطلاعات اصلی --}}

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
                <label for="name">نام محصول <span class="required">*</span></label>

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

                <small class="field-help">در صورت خالی بودن، آدرس به‌صورت خودکار ساخته می‌شود.</small>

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
                    placeholder="توضیحات کامل محصول، جنس پارچه، مدل و ویژگی‌های آن..."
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

            <small class="field-help">
                دسته‌بندی انتخاب‌شده تعیین می‌کند محصول در کدام صفحه فروشگاه نمایش داده شود.
            </small>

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
                <label for="price">قیمت فروش <span class="required">*</span></label>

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

                <small class="field-help">واحد پول باید با تنظیمات و مبالغ سفارش‌های فروشگاه هماهنگ باشد.</small>

                @error('price')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="product-input-group">
                <label for="compare_at_price">قیمت قبل از تخفیف</label>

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


    {{-- رنگ و سایز --}}

    <section class="product-form-card">

        <div class="product-form-section-heading">
            <span class="form-section-icon">04</span>
            <div>
                <h2>ویژگی‌های محصول</h2>
                <p>رنگ‌ها و سایزهای قابل انتخاب مشتری را ثبت کن.</p>
            </div>
        </div>

        <div class="product-form-grid">

            <div class="product-input-group">

                <label>سایزها</label>

                <div class="dynamic-field-list" data-dynamic-list="sizes">

                    @foreach ($sizes as $size)
                        <div class="dynamic-field-row">
                            <input
                                type="text"
                                name="sizes[]"
                                maxlength="40"
                                value="{{ $size }}"
                                placeholder="مثلاً L یا XL"
                            >

                            <button type="button" class="dynamic-remove-btn" aria-label="حذف سایز">
                                ×
                            </button>
                        </div>
                    @endforeach

                </div>

                <button type="button" class="dynamic-add-btn" data-add-field="sizes">
                    ＋ افزودن سایز
                </button>

                @error('sizes.*')
                    <small class="field-error">{{ $message }}</small>
                @enderror

            </div>


            <div class="product-input-group">

                <label>رنگ‌ها</label>

                <div class="dynamic-field-list" data-dynamic-list="colors">

                    @foreach ($colors as $color)
                        <div class="dynamic-field-row">
                            <input
                                type="text"
                                name="colors[]"
                                maxlength="60"
                                value="{{ $color }}"
                                placeholder="مثلاً زیتونی"
                            >

                            <button type="button" class="dynamic-remove-btn" aria-label="حذف رنگ">
                                ×
                            </button>
                        </div>
                    @endforeach

                </div>

                <button type="button" class="dynamic-add-btn" data-add-field="colors">
                    ＋ افزودن رنگ
                </button>

                @error('colors.*')
                    <small class="field-error">{{ $message }}</small>
                @enderror

            </div>

        </div>

        <div class="product-form-note">
            در نسخه فعلی، رنگ و سایز به‌عنوان ویژگی‌های کلی محصول ذخیره می‌شوند.
            موجودی مستقل هر ترکیب رنگ و سایز هنوز در سیستم تنوع محصول پیاده‌سازی نشده است.
        </div>

    </section>


    {{-- تصاویر --}}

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
                        <small>JPG، PNG یا WebP · حداکثر ۵ مگابایت</small>
                    </div>

                </div>

                <div class="main-image-preview" id="main-image-preview">

                    @if ($product?->image_path)
                        <img
                            src="{{ asset($product->image_path) }}"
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
                            تصاویر فعلی حفظ می‌شوند؛ حذف تصاویر موجود را در مرحله مدیریت گالری فعال می‌کنیم.
                        </small>

                    </div>
                @endif

                <div class="gallery-preview-grid" id="gallery-preview"></div>

            </div>


            <div class="product-input-group full">
                <label for="image_alt">متن جایگزین تصویر اصلی</label>

                <input
                    id="image_alt"
                    name="image_alt"
                    type="text"
                    maxlength="180"
                    value="{{ old('image_alt', $product?->image_alt) }}"
                    placeholder="توضیح کوتاه تصویر برای دسترس‌پذیری و SEO"
                >

                @error('image_alt')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

        </div>

    </section>


    {{-- موجودی --}}

    <section class="product-form-card">

        <div class="product-form-section-heading">
            <span class="form-section-icon">06</span>
            <div>
                <h2>مدیریت موجودی</h2>
                <p>کنترل تعداد کالا و هشدار کمبود موجودی.</p>
            </div>
        </div>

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
                <small>موجودی این محصول توسط سیستم انبار کنترل شود.</small>
            </span>

        </label>


        <div
            class="product-inventory-fields"
            id="product-inventory-fields"
            @style(['display: none' => ! (bool) $trackingInventory])
        >

            <div class="product-form-grid">

                <div class="product-input-group">
                    <label for="inventory_quantity">تعداد کل موجودی</label>

                    <input
                        id="inventory_quantity"
                        name="inventory_quantity"
                        type="number"
                        min="0"
                        value="{{ old('inventory_quantity', $inventory?->quantity ?? 0) }}"
                    >

                    @error('inventory_quantity')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>


                <div class="product-input-group">
                    <label for="low_stock_threshold">حد هشدار موجودی کم</label>

                    <input
                        id="low_stock_threshold"
                        name="low_stock_threshold"
                        type="number"
                        min="0"
                        value="{{ old('low_stock_threshold', $inventory?->low_stock_threshold ?? ($defaultLowStockThreshold ?? 5)) }}"
                    >

                    @error('low_stock_threshold')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

            </div>


            <label class="product-check-row">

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
                    type="checkbox"
                    name="is_active"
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

        <button type="submit" class="product-form-submit">
            {{ $editing ? 'ذخیره تغییرات محصول' : 'ثبت محصول جدید' }}
            <span>←</span>
        </button>

    </div>

</div>


@push('scripts')
<script>
(() => {
    const formRoot = document.querySelector('.product-form-layout');

    if (!formRoot) return;

    // افزودن و حذف سایز و رنگ
    formRoot.addEventListener('click', (event) => {
        const addButton = event.target.closest('[data-add-field]');

        if (addButton) {
            const fieldName = addButton.dataset.addField;
            const list = formRoot.querySelector(
                `[data-dynamic-list="${fieldName}"]`
            );

            if (!list) return;

            const row = document.createElement('div');
            row.className = 'dynamic-field-row';

            const input = document.createElement('input');
            input.type = 'text';
            input.name = fieldName + '[]';
            input.maxLength = fieldName === 'sizes' ? 40 : 60;
            input.placeholder = fieldName === 'sizes'
                ? 'مثلاً L یا XL'
                : 'مثلاً زیتونی';

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'dynamic-remove-btn';
            remove.setAttribute('aria-label', 'حذف مورد');
            remove.textContent = '×';

            row.append(input, remove);
            list.appendChild(row);
            input.focus();

            return;
        }

        const removeButton = event.target.closest('.dynamic-remove-btn');

        if (removeButton) {
            const list = removeButton.closest('[data-dynamic-list]');
            const rows = list?.querySelectorAll('.dynamic-field-row');

            if (!list || !rows) return;

            if (rows.length === 1) {
                const input = rows[0].querySelector('input');
                if (input) input.value = '';
            } else {
                removeButton.closest('.dynamic-field-row')?.remove();
            }
        }
    });

    // نمایش و پنهان‌سازی فیلدهای موجودی
    const inventoryToggle = document.getElementById('track_inventory');
    const inventoryFields = document.getElementById('product-inventory-fields');

    inventoryToggle?.addEventListener('change', () => {
        if (inventoryFields) {
            inventoryFields.style.display = inventoryToggle.checked
                ? 'block'
                : 'none';
        }
    });

    // پیش‌نمایش تصویر اصلی
    const mainInput = document.getElementById('image');
    const mainPreview = document.getElementById('main-image-preview');

    mainInput?.addEventListener('change', () => {
        const file = mainInput.files?.[0];

        if (!file || !mainPreview) return;

        mainPreview.replaceChildren();

        const image = document.createElement('img');
        image.alt = 'پیش‌نمایش تصویر اصلی محصول';
        image.src = URL.createObjectURL(file);

        mainPreview.appendChild(image);
    });

    // پیش‌نمایش تصاویر گالری جدید
    const galleryInput = document.getElementById('images');
    const galleryPreview = document.getElementById('gallery-preview');

    galleryInput?.addEventListener('change', () => {
        if (!galleryPreview) return;

        galleryPreview.replaceChildren();

        Array.from(galleryInput.files || []).forEach((file) => {
            const image = document.createElement('img');
            image.alt = 'پیش‌نمایش تصویر گالری';
            image.src = URL.createObjectURL(file);

            galleryPreview.appendChild(image);
        });
    });
})();
</script>
@endpush
