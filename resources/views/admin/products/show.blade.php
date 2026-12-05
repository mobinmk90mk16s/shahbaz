
@extends('admin.layouts.app')

@section('title', 'جزئیات محصول')
@section('breadcrumb', 'جزئیات محصول')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-product-show.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-product-gallery.css') }}">
@endpush

@section('content')

@php
    $faNumber = static function ($value): string {
        return strtr(number_format((float) ($value ?? 0)), [
            '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
            '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹',
        ]);
    };

    $movementLabels = [
        'receipt' => 'ورود کالا',
        'sale' => 'فروش',
        'reservation' => 'رزرو کالا',
        'release' => 'آزادسازی رزرو',
        'adjustment' => 'اصلاح موجودی',
        'return' => 'مرجوعی',
    ];

    $category = $product->category;

    $isPubliclyAvailable = $product->is_active
        && $category?->is_active
        && (! $product->published_at || $product->published_at->lte(now()));

    $availableQuantity = $product->inventory?->available_quantity ?? 0;
@endphp

<div class="product-show-page">

    {{-- سربرگ --}}

    <div class="product-show-heading">

        <div>
            <div class="eyebrow">SHAHBAZ / PRODUCT DETAILS</div>

            <h1>جزئیات محصول</h1>

            <p>
                مشاهده و مدیریت اطلاعات محصول {{ $product->name }}
            </p>
        </div>

        <div class="product-show-actions">

            <a
                href="{{ route('admin.products.index') }}"
                class="show-secondary-btn"
            >
                بازگشت به محصولات
            </a>

            <a
                href="{{ route('admin.products.edit', $product) }}"
                class="show-primary-btn"
            >
                ✎ ویرایش محصول
            </a>

        </div>

    </div>


    {{-- پیام موفقیت --}}

    @if (session('success'))
        <div class="show-alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif


    {{-- معرفی محصول --}}

    <section class="product-show-card product-show-main">

        <div class="show-main-image">

            @if ($product->image_path)
                <img
                    src="{{ asset($product->image_path) }}"
                    alt="{{ $product->image_alt ?: $product->name }}"
                >
            @else
                <div class="show-no-image">
                    ◇
                    <span>تصویری ثبت نشده است</span>
                </div>
            @endif

        </div>

        <div class="show-main-info">

            <div class="show-product-badges">

                @if ($product->is_active)
                    <span class="show-status status-active">فعال</span>
                @else
                    <span class="show-status status-inactive">غیرفعال</span>
                @endif

                @if ($product->is_featured)
                    <span class="show-status status-featured">محصول ویژه</span>
                @endif

                @if ($product->is_limited_collection)
                    <span class="show-status status-limited">مجموعه محدود</span>
                @endif

                @if ($product->published_at?->isFuture())
                    <span class="show-status status-scheduled">زمان‌بندی‌شده</span>
                @endif

            </div>

            <h2>{{ $product->name }}</h2>

            <div class="show-product-price">
                {{ $faNumber($product->price) }}
            </div>

            @if ($product->compare_at_price && $product->compare_at_price > $product->price)
                <div class="show-old-price">
                    قیمت قبل از تخفیف:
                    {{ $faNumber($product->compare_at_price) }}

                    <span>
                        {{ $faNumber($product->discount_percent) }}٪ تخفیف
                    </span>
                </div>
            @endif

            <div class="show-product-identifiers">

                <div>
                    <small>شناسه محصول</small>
                    <strong>{{ $product->id }}</strong>
                </div>

                <div>
                    <small>کد کالا</small>
                    <strong>{{ $product->sku ?: 'ثبت نشده' }}</strong>
                </div>

                <div>
                    <small>بارکد</small>
                    <strong>{{ $product->barcode ?: 'ثبت نشده' }}</strong>
                </div>

            </div>

            @if ($isPubliclyAvailable)
                <a
                    class="show-store-link"
                    href="{{ route('storefront.products.show', $product->slug) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    مشاهده محصول در فروشگاه ↗
                </a>
            @endif

        </div>

    </section>


    {{-- مشخصات پایه --}}

    <section class="product-show-card">

        <div class="show-section-heading">
            <div>
                <h2>اطلاعات اصلی</h2>
                <p>مشخصات ثبت‌شده محصول</p>
            </div>
            <span>01</span>
        </div>

        <div class="show-information-grid">

            <div class="show-info-item">
                <small>نام محصول</small>
                <strong>{{ $product->name }}</strong>
            </div>

            <div class="show-info-item">
                <small>آدرس اختصاصی</small>
                <strong dir="ltr">{{ $product->slug }}</strong>
            </div>

            <div class="show-info-item">
                <small>دسته‌بندی</small>

                <strong>
                    {{ $category?->parent?->name
                        ? $category->parent->name . ' / '
                        : '' }}
                    {{ $category?->name ?? 'بدون دسته‌بندی' }}
                </strong>
            </div>

            <div class="show-info-item">
                <small>ترتیب نمایش</small>
                <strong>{{ $faNumber($product->sort_order) }}</strong>
            </div>

            <div class="show-info-item">
                <small>وزن محصول</small>
                <strong>
                    {{ $product->weight_grams !== null
                        ? $faNumber($product->weight_grams) . ' گرم'
                        : 'ثبت نشده' }}
                </strong>
            </div>

            <div class="show-info-item">
                <small>تاریخ ایجاد</small>
                <strong>{{ $product->created_at?->format('Y/m/d H:i') ?? '—' }}</strong>
            </div>

            <div class="show-info-item">
                <small>آخرین ویرایش</small>
                <strong>{{ $product->updated_at?->format('Y/m/d H:i') ?? '—' }}</strong>
            </div>

            <div class="show-info-item">
                <small>زمان انتشار</small>
                <strong>
                    {{ $product->published_at?->format('Y/m/d H:i') ?? 'انتشار بدون زمان‌بندی' }}
                </strong>
            </div>

        </div>

        @if ($product->description)
            <div class="show-description">
                <h3>توضیحات محصول</h3>

                <p>{{ $product->description }}</p>
            </div>
        @endif

    </section>


    {{-- ویژگی‌ها --}}

    <section class="product-show-card">

        <div class="show-section-heading">
            <div>
                <h2>رنگ و سایز محصول</h2>
                <p>ویژگی‌های قابل انتخاب مشتری</p>
            </div>
            <span>02</span>
        </div>

        <div class="show-attributes-grid">

            <div>
                <h3>سایزها</h3>

                <div class="show-chip-list">
                    @forelse ($product->sizes ?? [] as $size)
                        <span class="show-chip">{{ $size }}</span>
                    @empty
                        <small>سایزی ثبت نشده است.</small>
                    @endforelse
                </div>
            </div>

            <div>
                <h3>رنگ‌ها</h3>

                <div class="show-chip-list">
                    @forelse ($product->colors ?? [] as $color)
                        <span class="show-chip">{{ $color }}</span>
                    @empty
                        <small>رنگی ثبت نشده است.</small>
                    @endforelse
                </div>
            </div>

        </div>

    </section>


    {{-- گالری تصاویر --}}

    
{{-- گالری تصاویر --}}

<section class="product-show-card product-gallery-management">

    <div class="show-section-heading">
        <div>
            <h2>گالری تصاویر</h2>
            <p>افزودن، حذف، مرتب‌سازی و انتخاب تصویر اصلی محصول</p>
        </div>

        <span>03</span>
    </div>

    {{-- فرم افزودن تصاویر --}}

    <form
        action="{{ route('admin.products.gallery.store', $product) }}"
        method="POST"
        enctype="multipart/form-data"
        class="gallery-upload-form"
    >
        @csrf

        <div class="gallery-upload-content">
            <div>
                <strong>افزودن تصاویر جدید</strong>
                <p>فرمت‌های مجاز: JPG، JPEG، PNG و WEBP</p>
                <small>حداکثر ۸ تصویر، هر تصویر حداکثر ۵ مگابایت</small>
            </div>

            <input
                type="file"
                name="images[]"
                accept=".jpg,.jpeg,.png,.webp"
                multiple
                required
            >
        </div>

        @error('images')
            <div class="gallery-error">{{ $message }}</div>
        @enderror

        @foreach ($errors->get('images.*') as $messages)
            @foreach ($messages as $message)
                <div class="gallery-error">{{ $message }}</div>
            @endforeach
        @endforeach

        <button type="submit" class="show-primary-btn">
            افزودن به گالری
        </button>
    </form>

    {{-- نمایش تصاویر --}}

    <div class="show-gallery-grid gallery-management-grid">

        {{-- تصویر اصلی که هنوز در جدول گالری ثبت نشده است --}}

        @if (
            $product->image_path &&
            ! $product->images->contains('path', $product->image_path)
        )
            <div class="show-gallery-item gallery-managed-item">

                <img
                    src="{{ asset($product->image_path) }}"
                    alt="{{ $product->image_alt ?: $product->name }}"
                    loading="lazy"
                >

                <span class="gallery-primary-label">
                    تصویر اصلی محصول
                </span>

                <div class="gallery-image-actions">
                    <small>تصویر اصلی فعلی</small>
                </div>

            </div>
        @endif

        {{-- تصاویر ثبت‌شده در گالری --}}

        @forelse ($product->images as $index => $image)

            @php
                $isPrimary = $image->path === $product->image_path
                    || $image->is_primary;
            @endphp

            <div class="show-gallery-item gallery-managed-item">

                <img
                    src="{{ asset($image->path) }}"
                    alt="{{ $image->alt ?: $product->name }}"
                    loading="lazy"
                >

                @if ($isPrimary)
                    <span class="gallery-primary-label">
                        تصویر اصلی محصول
                    </span>
                @else
                    <span class="gallery-secondary-label">
                        تصویر تکمیلی
                    </span>
                @endif

                <div class="gallery-image-actions">

                    @if (! $isPrimary)
                        <form
                            action="{{ route('admin.products.gallery.primary', [$product, $image]) }}"
                            method="POST"
                        >
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="gallery-action-btn">
                                انتخاب به‌عنوان تصویر اصلی
                            </button>
                        </form>
                    @endif

                    <div class="gallery-order-actions">

                        <form
                            action="{{ route('admin.products.gallery.move', [$product, $image]) }}"
                            method="POST"
                        >
                            @csrf
                            @method('PATCH')

                            <input type="hidden" name="direction" value="up">

                            <button
                                type="submit"
                                class="gallery-action-btn"
                                @disabled($index === 0)
                            >
                                ↑ بالاتر
                            </button>
                        </form>

                        <form
                            action="{{ route('admin.products.gallery.move', [$product, $image]) }}"
                            method="POST"
                        >
                            @csrf
                            @method('PATCH')

                            <input type="hidden" name="direction" value="down">

                            <button
                                type="submit"
                                class="gallery-action-btn"
                                @disabled($index === $product->images->count() - 1)
                            >
                                ↓ پایین‌تر
                            </button>
                        </form>

                    </div>

                    <form
                        action="{{ route('admin.products.gallery.destroy', [$product, $image]) }}"
                        method="POST"
                        onsubmit="return confirm('آیا از حذف این تصویر مطمئن هستید؟')"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="gallery-delete-btn">
                            حذف تصویر
                        </button>
                    </form>

                </div>

            </div>

        @empty

            @if (! $product->image_path)
                <div class="show-gallery-empty">
                    هنوز تصویری برای این محصول ثبت نشده است.
                </div>
            @endif

        @endforelse

    </div>

</section>



    {{-- انبار --}}

    <section class="product-show-card">

        <div class="show-section-heading">
            <div>
                <h2>وضعیت انبار</h2>
                <p>اطلاعات موجودی و کالاهای رزروشده</p>
            </div>
            <span>04</span>
        </div>

        @if ($product->track_inventory && $product->inventory)

            <div class="show-stock-grid">

                <div class="show-stock-item">
                    <small>موجودی کل</small>
                    <strong>{{ $faNumber($product->inventory->quantity) }}</strong>
                </div>

                <div class="show-stock-item">
                    <small>موجودی رزروشده</small>
                    <strong>{{ $faNumber($product->inventory->reserved_quantity) }}</strong>
                </div>

                <div class="show-stock-item">
                    <small>موجودی قابل عرضه</small>
                    <strong>{{ $faNumber($availableQuantity) }}</strong>
                </div>

                <div class="show-stock-item">
                    <small>حد هشدار کمبود</small>
                    <strong>{{ $faNumber($product->inventory->low_stock_threshold) }}</strong>
                </div>

            </div>

            <div class="show-backorder">
                امکان پیش‌سفارش:
                <strong>
                    {{ $product->inventory->allow_backorder ? 'فعال' : 'غیرفعال' }}
                </strong>
            </div>

        @else

            <div class="show-gallery-empty">
                کنترل موجودی برای این محصول فعال نیست.
            </div>

        @endif

    </section>


    {{-- تاریخچه انبار --}}

    <section class="product-show-card">

        <div class="show-section-heading">
            <div>
                <h2>تاریخچه گردش موجودی</h2>
                <p>آخرین تغییرات ثبت‌شده در انبار</p>
            </div>
            <span>05</span>
        </div>

        @if ($product->inventoryMovements->isNotEmpty())

            <div class="show-table-wrap">

                <table class="show-table">

                    <thead>
                        <tr>
                            <th>نوع عملیات</th>
                            <th>مقدار تغییر</th>
                            <th>موجودی پس از عملیات</th>
                            <th>مدیر ثبت‌کننده</th>
                            <th>تاریخ</th>
                            <th>توضیحات</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($product->inventoryMovements as $movement)

                            <tr>
                                <td>
                                    {{ $movementLabels[$movement->type] ?? $movement->type }}
                                </td>

                                <td>
                                    <span class="{{ $movement->quantity_delta > 0 ? 'movement-increase' : ($movement->quantity_delta < 0 ? 'movement-decrease' : '') }}">
                                        {{ $movement->quantity_delta > 0 ? '+' : '' }}{{ $faNumber($movement->quantity_delta) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $movement->quantity_after !== null
                                        ? $faNumber($movement->quantity_after)
                                        : '—' }}
                                </td>

                                <td>
                                    {{ $movement->user?->name ?? 'سیستم' }}
                                </td>

                                <td>
                                    {{ $movement->created_at?->format('Y/m/d H:i') ?? '—' }}
                                </td>

                                <td>
                                    {{ $movement->note ?: '—' }}
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="show-gallery-empty">
                هنوز گردش موجودی برای این محصول ثبت نشده است.
            </div>

        @endif

    </section>


    {{-- SEO --}}

    <section class="product-show-card">

        <div class="show-section-heading">
            <div>
                <h2>تنظیمات SEO</h2>
                <p>اطلاعات مخصوص موتورهای جست‌وجو</p>
            </div>
            <span>06</span>
        </div>

        <div class="show-information-grid">

            <div class="show-info-item">
                <small>عنوان SEO</small>
                <strong>{{ $product->meta_title ?: 'تنظیم نشده' }}</strong>
            </div>

            <div class="show-info-item">
                <small>متن جایگزین تصویر</small>
                <strong>{{ $product->image_alt ?: 'تنظیم نشده' }}</strong>
            </div>

        </div>

        <div class="show-description">
            <h3>توضیحات SEO</h3>
            <p>{{ $product->meta_description ?: 'توضیحات SEO ثبت نشده است.' }}</p>
        </div>

    </section>


    {{-- عملیات نهایی --}}

    <div class="product-show-footer">

        <a
            href="{{ route('admin.products.edit', $product) }}"
            class="show-primary-btn"
        >
            ✎ ویرایش محصول
        </a>

        @if ($product->is_active)

            <form
                action="{{ route('admin.products.destroy', $product) }}"
                method="POST"
                onsubmit="return confirm('محصول بایگانی شود و از فروشگاه خارج شود؟')"
            >
                @csrf
                @method('DELETE')

                <button type="submit" class="show-archive-btn">
                    بایگانی محصول
                </button>
            </form>

        @endif

        <a
            href="{{ route('admin.products.index') }}"
            class="show-secondary-btn"
        >
            بازگشت به فهرست
        </a>

    </div>

</div>

@endsection
