
@extends('admin.layouts.app')

@section('title', 'مدیریت محصولات')
@section('breadcrumb', 'محصولات')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-products.css') }}">
@endpush

@section('content')

@php
    $faNumber = static function ($value): string {
        return strtr(number_format((float) ($value ?? 0)), [
            '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
            '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹',
        ]);
    };
@endphp

<div class="products-page">

    {{-- عنوان صفحه --}}

    <div class="products-heading">
        <div>
            <div class="eyebrow">SHAHBAZ / CATALOG</div>
            <h1>مدیریت محصولات</h1>
            <p>محصولات فروشگاه را مشاهده، جست‌وجو و مدیریت کن.</p>
        </div>

        <a href="{{ route('admin.products.create') }}" class="product-primary-btn">
            <span>＋</span>
            افزودن محصول جدید
        </a>
    </div>


    {{-- پیام عملیات --}}

    @if (session('success'))
        <div class="product-alert product-alert-success">
            <span>✓</span>
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="product-alert product-alert-danger">
            <strong>عملیات با خطا مواجه شد.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- خلاصه فهرست --}}

    <div class="products-summary">
        <div class="products-summary-icon">▦</div>

        <div>
            <span>تعداد کل محصولات مطابق فیلتر</span>
            <strong>{{ $faNumber($products->total()) }}</strong>
        </div>
    </div>


    {{-- جست‌وجو و فیلتر --}}

    <section class="products-filter-panel">

        <div class="products-filter-heading">
            <div>
                <h2>جست‌وجو و فیلتر محصولات</h2>
                <p>محصول موردنظر را بر اساس مشخصاتش پیدا کن.</p>
            </div>
            <span class="filter-symbol">⌕</span>
        </div>

        <form
            method="GET"
            action="{{ route('admin.products.index') }}"
            class="products-filter-form"
        >

            <div class="products-filter-grid">

                <div class="product-field product-search-field">
                    <label for="product-search">جست‌وجو</label>

                    <input
                        type="search"
                        id="product-search"
                        name="q"
                        value="{{ $filters['q'] ?? '' }}"
                        placeholder="نام محصول، کد کالا یا بارکد..."
                    >
                </div>


                <div class="product-field">
                    <label for="category_id">دسته‌بندی</label>

                    <select id="category_id" name="category_id">
                        <option value="">همه دسته‌بندی‌ها</option>

                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)
                            >
                                {{ $category->parent ? $category->parent->name . ' / ' : '' }}{{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>


                <div class="product-field">
                    <label for="status">وضعیت انتشار</label>

                    <select id="status" name="status">
                        <option value="all" @selected(($filters['status'] ?? 'all') === 'all')>
                            همه وضعیت‌ها
                        </option>

                        <option value="active" @selected(($filters['status'] ?? '') === 'active')>
                            فعال
                        </option>

                        <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>
                            غیرفعال
                        </option>
                    </select>
                </div>


                <div class="product-field">
                    <label for="stock">وضعیت موجودی</label>

                    <select id="stock" name="stock">
                        <option value="all" @selected(($filters['stock'] ?? 'all') === 'all')>
                            همه موجودی‌ها
                        </option>

                        <option value="available" @selected(($filters['stock'] ?? '') === 'available')>
                            دارای موجودی
                        </option>

                        <option value="low" @selected(($filters['stock'] ?? '') === 'low')>
                            موجودی کم
                        </option>

                        <option value="out" @selected(($filters['stock'] ?? '') === 'out')>
                            ناموجود
                        </option>

                        <option value="untracked" @selected(($filters['stock'] ?? '') === 'untracked')>
                            بدون کنترل موجودی
                        </option>
                    </select>
                </div>


                <div class="product-field">
                    <label for="sort">مرتب‌سازی</label>

                    <select id="sort" name="sort">
                        <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>
                            جدیدترین
                        </option>

                        <option value="oldest" @selected(($filters['sort'] ?? '') === 'oldest')>
                            قدیمی‌ترین
                        </option>

                        <option value="name" @selected(($filters['sort'] ?? '') === 'name')>
                            نام محصول
                        </option>

                        <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>
                            قیمت: کم به زیاد
                        </option>

                        <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>
                            قیمت: زیاد به کم
                        </option>
                    </select>
                </div>

            </div>

            <div class="products-filter-actions">
                <button type="submit" class="product-primary-btn">
                    اعمال فیلترها
                </button>

                <a
                    href="{{ route('admin.products.index') }}"
                    class="product-reset-btn"
                >
                    پاک کردن فیلترها
                </a>
            </div>

        </form>

    </section>


    {{-- جدول محصولات --}}

    <section class="products-table-panel">

        <div class="products-table-heading">
            <div>
                <h2>فهرست محصولات</h2>
                <p>اطلاعات ثبت‌شده محصولات در فروشگاه شهباز</p>
            </div>

            <span class="products-count">
                {{ $faNumber($products->count()) }} مورد در این صفحه
            </span>
        </div>


        <div class="products-table-wrap">

            <table class="products-table">

                <thead>
                    <tr>
                        <th>محصول</th>
                        <th>دسته‌بندی</th>
                        <th>قیمت</th>
                        <th>موجودی</th>
                        <th>تصاویر</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($products as $product)

                        <tr>

                            {{-- تصویر و نام --}}

                            <td>
                                <div class="product-identity">

                                    @if ($product->image_path)
                                        <img
                                            src="{{ asset($product->image_path) }}"
                                            alt="{{ $product->image_alt ?: $product->name }}"
                                            class="product-thumbnail"
                                            loading="lazy"
                                        >
                                    @else
                                        <div class="product-thumbnail product-no-image">
                                            ◇
                                        </div>
                                    @endif

                                    <div class="product-identity-info">
                                        <strong>{{ $product->name }}</strong>

                                        <small>
                                            {{ $product->sku ?: 'بدون کد کالا' }}
                                        </small>
                                    </div>

                                </div>
                            </td>


                            {{-- دسته‌بندی --}}

                            <td>
                                <span class="product-category">
                                    {{ $product->category?->name ?? 'بدون دسته‌بندی' }}
                                </span>
                            </td>


                            {{-- قیمت --}}

                            <td>
                                <div class="product-price">
                                    <strong>{{ $faNumber($product->price) }}</strong>
                                    <small>مبلغ ثبت‌شده</small>
                                </div>
                            </td>


                            {{-- موجودی --}}

                            <td>
                                @if ($product->track_inventory)
                                    @php
                                        $available = $product->inventory?->available_quantity ?? 0;
                                    @endphp

                                    <span class="stock-value {{ $available <= 0 ? 'stock-empty' : ($available <= ($product->inventory?->low_stock_threshold ?? 5) ? 'stock-low' : 'stock-ok') }}">
                                        {{ $faNumber($available) }}
                                    </span>
                                @else
                                    <span class="stock-untracked">بدون کنترل</span>
                                @endif
                            </td>


                            {{-- تعداد تصاویر --}}

                            <td>
                                <span class="product-image-count">
                                    {{ $faNumber($product->images_count + ($product->image_path ? 1 : 0)) }}
                                    تصویر
                                </span>
                            </td>


                            {{-- وضعیت انتشار --}}

                            <td>
                                @if (! $product->is_active)
                                    <span class="product-status status-inactive">
                                        غیرفعال
                                    </span>
                                @elseif ($product->published_at && $product->published_at->isFuture())
                                    <span class="product-status status-scheduled">
                                        زمان‌بندی‌شده
                                    </span>
                                @else
                                    <span class="product-status status-active">
                                        فعال
                                    </span>
                                @endif
                            </td>


                            {{-- عملیات --}}

                            <td>
                                <div class="product-actions">

                                    <a
                                        href="{{ route('admin.products.show', $product) }}"
                                        class="product-action product-action-view"
                                        title="مشاهده"
                                    >
                                        مشاهده
                                    </a>

                                    <a
                                        href="{{ route('admin.products.edit', $product) }}"
                                        class="product-action product-action-edit"
                                        title="ویرایش"
                                    >
                                        ویرایش
                                    </a>

                                    @if ($product->is_active)
                                        <form
                                            action="{{ route('admin.products.destroy', $product) }}"
                                            method="POST"
                                            onsubmit="return confirm('محصول از فروشگاه خارج و بایگانی شود؟')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="product-action product-action-delete"
                                            >
                                                بایگانی
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="products-empty">
                                    <span>◇</span>
                                    <strong>محصولی پیدا نشد</strong>
                                    <p>عبارت جست‌وجو یا فیلترهای انتخابی را تغییر بده.</p>

                                    <a href="{{ route('admin.products.create') }}" class="product-primary-btn">
                                        افزودن اولین محصول
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- صفحه‌بندی --}}

        @if ($products->hasPages())
            <div class="products-pagination">
                {{ $products->links('vendor.pagination.shahbaz') }}
            </div>
        @endif

    </section>

</div>

@endsection
