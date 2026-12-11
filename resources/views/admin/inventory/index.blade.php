
@extends('admin.layouts.app')

@section('title', 'مدیریت انبار')

@section('content')

@php
    $faNumber = fn ($number) => strtr(
        (string) $number,
        ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']
    );

    $filters = $filters ?? [];

    $stockLabels = [
        'all' => 'همه محصولات',
        'normal' => 'موجودی عادی',
        'low' => 'موجودی کم',
        'out' => 'ناموجود',
    ];

    $sortLabels = [
        'newest' => 'جدیدترین',
        'oldest' => 'قدیمی‌ترین',
        'name' => 'نام محصول',
        'quantity_asc' => 'کمترین موجودی',
        'quantity_desc' => 'بیشترین موجودی',
    ];
@endphp

<div class="inventory-page" dir="rtl">

    {{-- سربرگ صفحه --}}
    <div class="inventory-header">
        <div>
            <div class="inventory-breadcrumb">
                پنل مدیریت <span>/</span> انبارداری
            </div>

            <h1>مدیریت انبار</h1>

            <p>
                بررسی موجودی محصولات، وضعیت کالاها و گردش انبار
            </p>
        </div>

        <div class="inventory-header-icon">
            <i class="fa-solid fa-warehouse"></i>
        </div>
    </div>

    {{-- پیام‌های سیستم --}}
    @if(session('success'))
        <div class="inventory-alert success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="inventory-alert error">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="inventory-alert error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- کارت‌های آماری --}}
    <div class="inventory-stats">

        <div class="inventory-stat-card">
            <div class="stat-top">
                <span>کل محصولات انبار</span>
                <div class="stat-icon olive">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
            </div>

            <strong>
                {{ $faNumber($metrics['total_products'] ?? 0) }}
            </strong>

            <small>محصول دارای کنترل موجودی</small>
        </div>

        <div class="inventory-stat-card">
            <div class="stat-top">
                <span>موجودی کم</span>
                <div class="stat-icon warning">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
            </div>

            <strong>
                {{ $faNumber($metrics['low_stock'] ?? 0) }}
            </strong>

            <small>نیازمند بررسی و تأمین کالا</small>
        </div>

        <div class="inventory-stat-card">
            <div class="stat-top">
                <span>ناموجود</span>
                <div class="stat-icon danger">
                    <i class="fa-solid fa-box-open"></i>
                </div>
            </div>

            <strong>
                {{ $faNumber($metrics['out_of_stock'] ?? 0) }}
            </strong>

            <small>فاقد موجودی قابل فروش</small>
        </div>

        <div class="inventory-stat-card">
            <div class="stat-top">
                <span>گردش امروز</span>
                <div class="stat-icon blue">
                    <i class="fa-solid fa-arrow-right-arrow-left"></i>
                </div>
            </div>

            <strong>
                {{ $faNumber($metrics['today_movements'] ?? 0) }}
            </strong>

            <small>تعداد عملیات ثبت‌شده امروز</small>
        </div>

    </div>

    {{-- بخش فهرست محصولات --}}
    <div class="inventory-content">

        <div class="inventory-section-heading">
            <div>
                <h2>فهرست موجودی محصولات</h2>
                <p>وضعیت فعلی موجودی تمام محصولات تحت کنترل انبار</p>
            </div>

            <span class="inventory-result-count">
                {{ $faNumber($products->total()) }} محصول
            </span>
        </div>

        {{-- جست‌وجو و فیلتر --}}
        <form
            method="GET"
            action="{{ route('admin.inventory.index') }}"
            class="inventory-filters"
        >

            <div class="inventory-search">
                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    name="q"
                    value="{{ $filters['q'] ?? '' }}"
                    placeholder="جست‌وجوی نام محصول، SKU یا بارکد..."
                >
            </div>

            <select name="stock">
                @foreach($stockLabels as $value => $label)
                    <option
                        value="{{ $value }}"
                        @selected(($filters['stock'] ?? 'all') === $value)
                    >
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <select name="sort">
                @foreach($sortLabels as $value => $label)
                    <option
                        value="{{ $value }}"
                        @selected(($filters['sort'] ?? 'newest') === $value)
                    >
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="inventory-filter-button">
                <i class="fa-solid fa-filter"></i>
                اعمال فیلتر
            </button>

            <a
                href="{{ route('admin.inventory.index') }}"
                class="inventory-reset-button"
            >
                پاک‌کردن
            </a>

        </form>

        {{-- جدول موجودی --}}
        <div class="inventory-table-wrapper">

            <table class="inventory-table">

                <thead>
                    <tr>
                        <th>محصول</th>
                        <th>شناسه کالا</th>
                        <th>موجودی کل</th>
                        <th>رزروشده</th>
                        <th>قابل فروش</th>
                        <th>حد هشدار</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($products as $product)

                        @php
                            $inventory = $product->inventory;

                            $quantity = (int) ($inventory?->quantity ?? 0);
                            $reserved = (int) ($inventory?->reserved_quantity ?? 0);
                            $available = max(0, $quantity - $reserved);
                            $threshold = (int) ($inventory?->low_stock_threshold ?? 5);

                            if ($available <= 0) {
                                $status = 'out';
                                $statusLabel = 'ناموجود';
                            } elseif ($available <= $threshold) {
                                $status = 'low';
                                $statusLabel = 'موجودی کم';
                            } else {
                                $status = 'normal';
                                $statusLabel = 'موجود';
                            }
                        @endphp

                        <tr>

                            {{-- مشخصات محصول --}}
                            <td>
                                <div class="inventory-product">

                                    <div class="inventory-product-image">
                                        @if($product->image_path)
                                            <img
                                                src="{{ asset($product->image_path) }}"
                                                alt="{{ $product->image_alt ?: $product->name }}"
                                                loading="lazy"
                                            >
                                        @else
                                            <i class="fa-regular fa-image"></i>
                                        @endif
                                    </div>

                                    <div class="inventory-product-info">
                                        <strong>{{ $product->name }}</strong>

                                        <small>
                                            {{ $product->category?->name ?? 'بدون دسته‌بندی' }}
                                        </small>
                                    </div>

                                </div>
                            </td>

                            {{-- SKU --}}
                            <td>
                                <span class="inventory-code">
                                    {{ $product->sku ?: '—' }}
                                </span>
                            </td>

                            {{-- موجودی کل --}}
                            <td>
                                <strong class="quantity-value">
                                    {{ $faNumber($quantity) }}
                                </strong>
                            </td>

                            {{-- رزروشده --}}
                            <td>
                                <span class="reserved-value">
                                    {{ $faNumber($reserved) }}
                                </span>
                            </td>

                            {{-- قابل فروش --}}
                            <td>
                                <strong class="available-value {{ $available <= 0 ? 'empty' : '' }}">
                                    {{ $faNumber($available) }}
                                </strong>
                            </td>

                            {{-- حد هشدار --}}
                            <td>
                                {{ $faNumber($threshold) }}
                            </td>

                            {{-- وضعیت --}}
                            <td>
                                <span class="inventory-status {{ $status }}">
                                    <span></span>
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            {{-- عملیات --}}
                            <td>
                                <div class="inventory-actions">

                                    <a
                                        href="{{ route('admin.products.show', $product) }}"
                                        class="inventory-view-button"
                                        title="مشاهده محصول"
                                    >
                                        <i class="fa-solid fa-eye"></i>
                                        مشاهده
                                    </a>

                                    <button
                                        type="button"
                                        class="inventory-manage-button"
                                        data-product-name="{{ $product->name }}"
                                        data-quantity="{{ $quantity }}"
                                        data-reserved="{{ $reserved }}"
                                        data-available="{{ $available }}"
                                        data-receive-url="{{ route('admin.inventory.receive', $product) }}"
                                        data-issue-url="{{ route('admin.inventory.issue', $product) }}"
                                    >
                                        <i class="fa-solid fa-sliders"></i>
                                        مدیریت موجودی
                                    </button>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">
                                <div class="inventory-empty">
                                    <div>
                                        <i class="fa-solid fa-box-open"></i>
                                    </div>

                                    <strong>محصولی پیدا نشد</strong>

                                    <p>
                                        محصولی مطابق جست‌وجو یا فیلتر انتخاب‌شده وجود ندارد.
                                    </p>

                                    <a href="{{ route('admin.inventory.index') }}">
                                        نمایش همه محصولات
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- صفحه‌بندی --}}
        @if($products->hasPages())
            <div class="inventory-pagination">
                {{ $products->links('vendor.pagination.shahbaz') }}
            </div>
        @endif

    </div>

</div>

{{-- پنجره مدیریت موجودی --}}
<div
    class="inventory-modal"
    id="inventoryManageModal"
    aria-hidden="true"
>
    <div class="inventory-modal-backdrop" data-modal-close></div>

    <div
        class="inventory-modal-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="inventoryModalTitle"
    >

        <div class="inventory-modal-header">
            <div>
                <span class="inventory-modal-eyebrow">مدیریت انبار</span>
                <h2 id="inventoryModalTitle">مدیریت موجودی کالا</h2>
                <p id="inventoryModalProductName"></p>
            </div>

            <button
                type="button"
                class="inventory-modal-close"
                data-modal-close
                aria-label="بستن پنجره"
            >
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="inventory-modal-stock">
            <div>
                <span>موجودی کل</span>
                <strong id="inventoryModalQuantity">۰</strong>
            </div>

            <div>
                <span>رزروشده</span>
                <strong id="inventoryModalReserved">۰</strong>
            </div>

            <div>
                <span>قابل فروش</span>
                <strong id="inventoryModalAvailable">۰</strong>
            </div>
        </div>

        <form
            method="POST"
            id="inventoryManageForm"
            action=""
        >
            @csrf

            <div class="inventory-modal-field">
                <label for="inventoryOperation">نوع عملیات</label>

                <select
                    id="inventoryOperation"
                    class="inventory-modal-input"
                    required
                >
                    <option value="receive">ورود کالا به انبار</option>
                    <option value="issue">خروج کالا از انبار</option>
                </select>
            </div>

            <div class="inventory-modal-field">
                <label for="inventoryOperationQuantity" id="inventoryQuantityLabel">
                    تعداد کالای ورودی
                </label>

                <input
                    type="number"
                    name="quantity"
                    id="inventoryOperationQuantity"
                    class="inventory-modal-input"
                    min="1"
                    max="1000000"
                    step="1"
                    placeholder="تعداد را وارد کنید"
                    required
                >

                <small id="inventoryQuantityHint">
                    تعداد کالاهایی که به موجودی فعلی اضافه می‌شوند.
                </small>
            </div>

            <div class="inventory-modal-field">
                <label for="inventoryOperationNote">
                    توضیحات عملیات
                    <span>(اختیاری)</span>
                </label>

                <textarea
                    name="note"
                    id="inventoryOperationNote"
                    class="inventory-modal-input"
                    rows="3"
                    maxlength="500"
                    placeholder="مثلاً خرید جدید، مرجوعی یا خروج دستی کالا..."
                ></textarea>
            </div>

            <div class="inventory-modal-warning" id="inventoryIssueWarning">
                <i class="fa-solid fa-circle-info"></i>
                <span>
                    خروج کالا نمی‌تواند موجودی را از مقدار رزروشده کمتر کند.
                </span>
            </div>

            <div class="inventory-modal-actions">
                <button
                    type="button"
                    class="inventory-modal-cancel"
                    data-modal-close
                >
                    انصراف
                </button>

                <button
                    type="submit"
                    class="inventory-modal-submit"
                    id="inventoryModalSubmit"
                >
                    <i class="fa-solid fa-check"></i>
                    ثبت عملیات
                </button>
            </div>

        </form>

    </div>
</div>

@endsection

@push('styles')
<style>
.inventory-page {
    --inventory-olive: #747b50;
    --inventory-olive-dark: #626943;
    --inventory-bg: #f7f6f1;
    --inventory-border: #e9e7de;
    --inventory-text: #33372c;
    --inventory-muted: #929487;

    color: var(--inventory-text);
    width: 100%;
    padding-bottom: 35px;
}

.inventory-page *,
.inventory-modal * {
    box-sizing: border-box;
}

.inventory-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 25px;
}

.inventory-breadcrumb {
    color: var(--inventory-muted);
    font-size: 12px;
    margin-bottom: 10px;
}

.inventory-breadcrumb span {
    margin: 0 7px;
}

.inventory-header h1 {
    font-size: 25px;
    font-weight: 800;
    margin: 0 0 8px;
}

.inventory-header p {
    color: var(--inventory-muted);
    font-size: 13px;
    margin: 0;
}

.inventory-header-icon {
    width: 58px;
    height: 58px;
    border-radius: 17px;
    background: #eaece0;
    color: var(--inventory-olive);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 23px;
}

.inventory-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 25px;
}

.inventory-stat-card {
    background: #fff;
    border: 1px solid var(--inventory-border);
    border-radius: 15px;
    padding: 19px;
    min-width: 0;
}

.stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    color: #777a6d;
    font-size: 12px;
    margin-bottom: 18px;
}

.stat-icon {
    width: 37px;
    height: 37px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.stat-icon.olive {
    background: #edf0e5;
    color: #737b4e;
}

.stat-icon.warning {
    background: #fff2df;
    color: #c58a38;
}

.stat-icon.danger {
    background: #fbe9e6;
    color: #cb6859;
}

.stat-icon.blue {
    background: #eaf0f6;
    color: #6889a9;
}

.inventory-stat-card > strong {
    display: block;
    font-size: 27px;
    font-weight: 800;
    margin-bottom: 7px;
    direction: rtl;
}

.inventory-stat-card > small {
    color: var(--inventory-muted);
    font-size: 11px;
}

.inventory-content {
    background: #fff;
    border: 1px solid var(--inventory-border);
    border-radius: 16px;
    overflow: hidden;
}

.inventory-section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 22px 22px 17px;
}

.inventory-section-heading h2 {
    font-size: 17px;
    font-weight: 800;
    margin: 0 0 7px;
}

.inventory-section-heading p {
    color: var(--inventory-muted);
    font-size: 12px;
    margin: 0;
}

.inventory-result-count {
    color: var(--inventory-olive);
    background: #f0f1e9;
    border-radius: 8px;
    padding: 8px 12px;
    font-size: 12px;
    white-space: nowrap;
}

.inventory-filters {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    padding: 0 22px 20px;
}

.inventory-search {
    position: relative;
    flex: 1;
    min-width: 220px;
}

.inventory-search i {
    position: absolute;
    right: 13px;
    top: 50%;
    transform: translateY(-50%);
    color: #999b8e;
    font-size: 13px;
}

.inventory-search input,
.inventory-filters select {
    height: 42px;
    border: 1px solid var(--inventory-border);
    background: #fff;
    border-radius: 9px;
    outline: none;
    color: var(--inventory-text);
    font-family: inherit;
    font-size: 12px;
}

.inventory-search input {
    width: 100%;
    padding: 0 38px 0 12px;
}

.inventory-filters select {
    min-width: 135px;
    padding: 0 10px;
    cursor: pointer;
}

.inventory-search input:focus,
.inventory-filters select:focus {
    border-color: var(--inventory-olive);
}

.inventory-filter-button,
.inventory-reset-button {
    height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 0 15px;
    border-radius: 9px;
    font-family: inherit;
    font-size: 12px;
    text-decoration: none;
    cursor: pointer;
    transition: .2s;
}

.inventory-filter-button {
    border: none;
    background: var(--inventory-olive);
    color: #fff;
}

.inventory-filter-button:hover {
    background: var(--inventory-olive-dark);
}

.inventory-reset-button {
    border: 1px solid var(--inventory-border);
    color: #777a6d;
    background: #fff;
}

.inventory-reset-button:hover {
    background: var(--inventory-bg);
}

.inventory-table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.inventory-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1050px;
    text-align: right;
}

.inventory-table thead {
    background: #f8f8f5;
}

.inventory-table th {
    padding: 14px 15px;
    color: #858779;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
    border-top: 1px solid var(--inventory-border);
    border-bottom: 1px solid var(--inventory-border);
}

.inventory-table td {
    padding: 14px 15px;
    font-size: 12px;
    border-bottom: 1px solid #f0efe9;
    white-space: nowrap;
}

.inventory-table tbody tr:last-child td {
    border-bottom: none;
}

.inventory-table tbody tr:hover {
    background: #fcfcfa;
}

.inventory-product {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 210px;
}

.inventory-product-image {
    width: 44px;
    height: 50px;
    flex-shrink: 0;
    border-radius: 8px;
    background: #f2f1eb;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #aaa99d;
    overflow: hidden;
    font-size: 17px;
}

.inventory-product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.inventory-product-info {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 0;
}

.inventory-product-info strong {
    font-size: 12px;
    font-weight: 700;
    max-width: 220px;
    overflow: hidden;
    text-overflow: ellipsis;
}

.inventory-product-info small {
    color: var(--inventory-muted);
    font-size: 10px;
}

.inventory-code {
    color: #777a6d;
    font-family: monospace;
    font-size: 11px;
}

.quantity-value {
    font-size: 13px;
}

.reserved-value {
    color: #9a8b70;
}

.available-value {
    color: #687447;
    font-size: 13px;
}

.available-value.empty {
    color: #c45d50;
}

.inventory-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
}

.inventory-status > span {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.inventory-status.normal {
    color: #688052;
    background: #edf3e8;
}

.inventory-status.low {
    color: #bd8737;
    background: #fff4e3;
}

.inventory-status.out {
    color: #c46658;
    background: #fbece9;
}

.inventory-actions {
    display: flex;
    align-items: center;
    gap: 7px;
}

.inventory-view-button,
.inventory-manage-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 8px 10px;
    border-radius: 8px;
    font-family: inherit;
    font-size: 11px;
    white-space: nowrap;
    text-decoration: none;
    transition: .2s;
    cursor: pointer;
}

.inventory-view-button {
    border: 1px solid #e6e8dc;
    background: #f6f7f1;
    color: #6d754c;
}

.inventory-view-button:hover {
    background: #e9ecdf;
}

.inventory-manage-button {
    border: 1px solid #737b50;
    background: #737b50;
    color: #fff;
}

.inventory-manage-button:hover {
    background: #626943;
    border-color: #626943;
    transform: translateY(-1px);
}

.inventory-empty {
    padding: 55px 15px;
    text-align: center;
    white-space: normal;
}

.inventory-empty > div {
    width: 58px;
    height: 58px;
    margin: 0 auto 15px;
    border-radius: 17px;
    background: #f1f1eb;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #a0a18f;
    font-size: 23px;
}

.inventory-empty strong {
    display: block;
    font-size: 14px;
    margin-bottom: 8px;
}

.inventory-empty p {
    color: var(--inventory-muted);
    font-size: 12px;
    margin: 0 0 15px;
}

.inventory-empty a {
    display: inline-block;
    color: var(--inventory-olive);
    text-decoration: none;
    font-size: 12px;
}

.inventory-pagination {
    padding: 18px 22px;
    border-top: 1px solid var(--inventory-border);
}

.inventory-alert {
    padding: 13px 16px;
    border-radius: 10px;
    margin-bottom: 17px;
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 12px;
}

.inventory-alert.success {
    background: #edf4e9;
    color: #58744b;
}

.inventory-alert.error {
    background: #fbefec;
    color: #b55f52;
}

/* پنجره مدیریت موجودی */

.inventory-modal {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    visibility: hidden;
    opacity: 0;
    pointer-events: none;
    transition: opacity .2s, visibility .2s;
}

.inventory-modal.is-open {
    visibility: visible;
    opacity: 1;
    pointer-events: auto;
}

.inventory-modal-backdrop {
    position: absolute;
    inset: 0;
    background: rgba(31, 34, 26, .55);
    backdrop-filter: blur(5px);
}

.inventory-modal-dialog {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 490px;
    max-height: calc(100vh - 40px);
    overflow-y: auto;
    background: #fff;
    border: 1px solid #e9e7de;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 25px 80px rgba(0, 0, 0, .18);
    transform: translateY(12px) scale(.98);
    transition: transform .2s;
}

.inventory-modal.is-open .inventory-modal-dialog {
    transform: translateY(0) scale(1);
}

.inventory-modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 20px;
}

.inventory-modal-eyebrow {
    display: block;
    color: #858b65;
    font-size: 11px;
    margin-bottom: 8px;
}

.inventory-modal-header h2 {
    font-size: 19px;
    font-weight: 800;
    color: #33372c;
    margin: 0 0 8px;
}

.inventory-modal-header p {
    color: #8d9083;
    font-size: 12px;
    margin: 0;
    line-height: 1.8;
}

.inventory-modal-close {
    width: 35px;
    height: 35px;
    flex-shrink: 0;
    border: 1px solid #ecebe5;
    border-radius: 10px;
    background: #f8f8f5;
    color: #777a6d;
    cursor: pointer;
    font-size: 15px;
}

.inventory-modal-close:hover {
    background: #f0eee7;
}

.inventory-modal-stock {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 9px;
    margin-bottom: 22px;
}

.inventory-modal-stock > div {
    padding: 13px 9px;
    border-radius: 11px;
    background: #f7f7f2;
    border: 1px solid #eeede6;
    text-align: center;
}

.inventory-modal-stock span {
    display: block;
    color: #898b7e;
    font-size: 10px;
    margin-bottom: 8px;
}

.inventory-modal-stock strong {
    display: block;
    color: #525a3d;
    font-size: 18px;
    font-weight: 800;
}

.inventory-modal-field {
    margin-bottom: 17px;
}

.inventory-modal-field label {
    display: block;
    color: #55594b;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 9px;
}

.inventory-modal-field label span {
    color: #a0a092;
    font-weight: 400;
}

.inventory-modal-input {
    display: block;
    width: 100%;
    min-height: 44px;
    padding: 10px 12px;
    border: 1px solid #e7e6de;
    border-radius: 10px;
    outline: none;
    background: #fff;
    color: #33372c;
    font-family: inherit;
    font-size: 12px;
    transition: border-color .2s, box-shadow .2s;
}

.inventory-modal-input:focus {
    border-color: #858d60;
    box-shadow: 0 0 0 3px rgba(116, 123, 80, .1);
}

.inventory-modal-field textarea {
    resize: vertical;
    min-height: 85px;
}

.inventory-modal-field small {
    display: block;
    color: #999b8e;
    font-size: 10px;
    margin-top: 7px;
    line-height: 1.8;
}

.inventory-modal-warning {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    padding: 12px;
    border-radius: 10px;
    background: #fff6e8;
    color: #a77a36;
    font-size: 11px;
    line-height: 1.9;
    margin-bottom: 20px;
}

.inventory-modal-warning i {
    margin-top: 3px;
}

.inventory-modal-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

.inventory-modal-cancel,
.inventory-modal-submit {
    min-height: 44px;
    padding: 0 18px;
    border-radius: 10px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
}

.inventory-modal-cancel {
    flex: 1;
    border: 1px solid #e8e7df;
    background: #fff;
    color: #777a6d;
}

.inventory-modal-cancel:hover {
    background: #f7f6f1;
}

.inventory-modal-submit {
    flex: 1.5;
    border: 1px solid #737b50;
    background: #737b50;
    color: #fff;
}

.inventory-modal-submit:hover {
    background: #626943;
}

@media (max-width: 1100px) {
    .inventory-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 650px) {
    .inventory-page {
        padding-bottom: 20px;
    }

    .inventory-header h1 {
        font-size: 21px;
    }

    .inventory-header-icon {
        width: 47px;
        height: 47px;
        font-size: 19px;
    }

    .inventory-stats {
        gap: 9px;
    }

    .inventory-stat-card {
        padding: 13px;
        border-radius: 12px;
    }

    .stat-top {
        font-size: 10px;
        margin-bottom: 12px;
    }

    .stat-icon {
        width: 31px;
        height: 31px;
        border-radius: 9px;
        font-size: 12px;
    }

    .inventory-stat-card > strong {
        font-size: 23px;
    }

    .inventory-stat-card > small {
        font-size: 9px;
    }

    .inventory-section-heading {
        padding: 17px 14px;
    }

    .inventory-section-heading h2 {
        font-size: 14px;
    }

    .inventory-section-heading p {
        font-size: 10px;
    }

    .inventory-result-count {
        font-size: 10px;
        padding: 7px 8px;
    }

    .inventory-filters {
        padding: 0 14px 15px;
        gap: 8px;
    }

    .inventory-search {
        flex-basis: 100%;
    }

    .inventory-filters select {
        flex: 1;
        min-width: 0;
    }

    .inventory-filter-button,
    .inventory-reset-button {
        flex: 1;
        padding: 0 8px;
        font-size: 11px;
    }

    .inventory-pagination {
        padding: 15px 10px;
        overflow-x: auto;
    }

    .inventory-modal {
        padding: 12px;
    }

    .inventory-modal-dialog {
        padding: 19px;
        border-radius: 17px;
        max-height: calc(100vh - 24px);
    }

    .inventory-modal-header h2 {
        font-size: 17px;
    }

    .inventory-modal-stock {
        gap: 6px;
    }

    .inventory-modal-stock > div {
        padding: 11px 5px;
    }

    .inventory-modal-stock span {
        font-size: 9px;
    }

    .inventory-modal-stock strong {
        font-size: 16px;
    }
}
.inventory-modal-submit.is-issue {
    background: #b66b54;
    border-color: #b66b54;
}

.inventory-modal-submit.is-issue:hover {
    background: #9f5945;
}

</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('inventoryManageModal');

    if (!modal) {
        return;
    }

    const form = document.getElementById('inventoryManageForm');
    const operation = document.getElementById('inventoryOperation');
    const quantityInput = document.getElementById('inventoryOperationQuantity');

    const productName = document.getElementById('inventoryModalProductName');
    const totalQuantity = document.getElementById('inventoryModalQuantity');
    const reservedQuantity = document.getElementById('inventoryModalReserved');
    const availableQuantity = document.getElementById('inventoryModalAvailable');

    const quantityLabel = document.getElementById('inventoryQuantityLabel');
    const quantityHint = document.getElementById('inventoryQuantityHint');
    const issueWarning = document.getElementById('inventoryIssueWarning');
    const submitButton = document.getElementById('inventoryModalSubmit');

    let receiveUrl = '';
    let issueUrl = '';

    const toPersianNumber = function (value) {
        return String(value).replace(/[0-9]/g, function (digit) {
            return '۰۱۲۳۴۵۶۷۸۹'[Number(digit)];
        });
    };

    function updateOperation() {
        const isReceive = operation.value === 'receive';

        form.action = isReceive ? receiveUrl : issueUrl;

        quantityLabel.textContent = isReceive
            ? 'تعداد کالای ورودی'
            : 'تعداد کالای خروجی';

        quantityHint.textContent = isReceive
            ? 'این تعداد به موجودی فعلی محصول اضافه می‌شود.'
            : 'این تعداد از موجودی قابل فروش محصول کم می‌شود.';

        submitButton.innerHTML = isReceive
            ? '<i class="fa-solid fa-arrow-down"></i> ثبت ورود کالا'
            : '<i class="fa-solid fa-arrow-up"></i> ثبت خروج کالا';

        issueWarning.style.display = isReceive ? 'none' : 'flex';

        submitButton.classList.toggle('is-issue', !isReceive);
    }

    function openModal(button) {
        receiveUrl = button.dataset.receiveUrl;
        issueUrl = button.dataset.issueUrl;

        productName.textContent = button.dataset.productName;

        totalQuantity.textContent = toPersianNumber(button.dataset.quantity);
        reservedQuantity.textContent = toPersianNumber(button.dataset.reserved);
        availableQuantity.textContent = toPersianNumber(button.dataset.available);

        operation.value = 'receive';
        quantityInput.value = '';
        document.getElementById('inventoryOperationNote').value = '';

        updateOperation();

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('inventory-modal-open');

        setTimeout(function () {
            quantityInput.focus();
        }, 100);
    }

    function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('inventory-modal-open');
    }

    document.querySelectorAll('.inventory-manage-button').forEach(function (button) {
        button.addEventListener('click', function () {
            openModal(button);
        });
    });

    modal.querySelectorAll('[data-modal-close]').forEach(function (element) {
        element.addEventListener('click', closeModal);
    });

    operation.addEventListener('change', updateOperation);

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('is-open')) {
            closeModal();
        }
    });

    form.addEventListener('submit', function (event) {
        if (!form.action || form.action.endsWith('#')) {
            event.preventDefault();
            return;
        }

        if (!quantityInput.value || Number(quantityInput.value) < 1) {
            event.preventDefault();
            quantityInput.focus();
            return;
        }

        submitButton.disabled = true;
        submitButton.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> در حال ثبت...';
    });
});
</script>
@endpush

