
@extends('layouts.storefront')

@section('robots', 'noindex,nofollow')
@section('title', 'حساب کاربری | شهباز')
@section('page-type', 'account')

@section('page-styles')
<link rel="stylesheet" href="{{ asset('css/account-dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/account-dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/account-returns.css') }}?v=1">
@endsection

@section('content')

@php
   
$tabs = [
    'overview' => [
        'label' => 'نمای کلی',
        'icon' => '⌂',
    ],

    'orders' => [
        'label' => 'سفارش‌های من',
        'icon' => '▤',
    ],

    'returns' => [
        'label' => 'مرجوعی کالا',
        'icon' => '↩',
    ],

    'addresses' => [
        'label' => 'آدرس‌های من',
        'icon' => '⌖',
    ],

    'wishlist' => [
        'label' => 'علاقه‌مندی‌ها',
        'icon' => '♡',
    ],

    'profile' => [
        'label' => 'اطلاعات شخصی',
        'icon' => '♙',
    ],

    'security' => [
        'label' => 'امنیت حساب',
        'icon' => '◇',
    ],
];

    $tabTitles = [
        'overview' => 'داشبورد من',
        'orders' => 'سفارش‌های من',
        'returns' => 'درخواست‌های مرجوعی من',
        'addresses' => 'مدیریت آدرس‌ها',
        'wishlist' => 'علاقه‌مندی‌های من',
        'profile' => 'اطلاعات شخصی',
        'security' => 'امنیت حساب کاربری',
    ];

    $money = fn ($amount) => number_format((int) $amount);
@endphp

<section class="account-page container">

    {{-- PAGE HEADER --}}

    <header class="account-heading">

        <div>
            <span class="account-kicker">
                SHAHBAZ / MY ACCOUNT
            </span>

            <h1>
                @if($customer)
                    سلام {{ $customer->name }} عزیز
                @else
                    حساب کاربری من
                @endif
            </h1>

            <p>
                مدیریت سفارش‌ها، اطلاعات شخصی و خریدهای شما در شهباز
            </p>
        </div>

        @if($customer)
            <div class="account-member-badge">
                <span>✓</span>
                حساب مشتری
            </div>
        @endif

    </header>


    {{-- GUEST ACCOUNT --}}

    @if(! $customer)

        <div class="guest-dashboard">

            <div class="guest-welcome">

                <div class="guest-icon">♙</div>

                <div>
                    <h2>به حساب کاربری شهباز خوش آمدی</h2>

                    <p>
                        برای مشاهده سفارش‌ها، پیگیری مرسوله‌ها
                        و مدیریت خریدهایت وارد حساب کاربری شو.
                    </p>
                </div>

            </div>

            <div class="guest-actions">

                <a href="{{ route('login') }}" class="account-primary-button">
                    ورود به حساب کاربری
                </a>

                <a href="{{ route('register') }}" class="account-secondary-button">
                    ساخت حساب جدید
                </a>

            </div>

            <div class="guest-profile-box">

                <h3>ذخیره اطلاعات خرید مهمان</h3>

                <p>
                    می‌توانی اطلاعات تماس خود را برای خریدهای مهمان ذخیره کنی.
                </p>

                @if($guestProfile)
                    <div class="guest-saved-info">
                        اطلاعات مهمان قبلی شما پیدا شد.
                    </div>
                @endif

                <form
                    action="{{ route('account.guest-profile') }}"
                    method="POST"
                    class="account-form"
                >
                    @csrf

                    <div class="account-form-grid">

                        <label>
                            نام و نام خانوادگی

                            <input
                                type="text"
                                name="name"
                                required
                                value="{{ old('name', $guestProfile?->name) }}"
                            >
                        </label>

                        <label>
                            شماره موبایل

                            <input
                                type="tel"
                                name="mobile"
                                value="{{ old('mobile', $guestProfile?->mobile) }}"
                            >
                        </label>

                        <label class="field-full">
                            ایمیل

                            <input
                                type="email"
                                name="email"
                                value="{{ old('email', $guestProfile?->email) }}"
                            >
                        </label>

                    </div>

                    <button class="account-primary-button" type="submit">
                        ذخیره اطلاعات
                    </button>

                </form>

            </div>

        </div>

    @else

        {{-- CUSTOMER DASHBOARD --}}

        <div class="account-layout">

            {{-- SIDEBAR --}}

            <aside class="account-sidebar">

                <div class="account-user">

                    <div class="account-avatar">
                        {{ mb_substr($customer->name, 0, 1) }}
                    </div>

                    <strong>{{ $customer->name }}</strong>

                    <span>{{ $customer->mobile }}</span>

                    @if($customer->email)
                        <small>{{ $customer->email }}</small>
                    @endif

                </div>


                <nav class="account-nav" aria-label="منوی حساب کاربری">

                    @foreach($tabs as $key => $tab)

                        <a
                            href="{{ route('account.index', ['tab' => $key]) }}"
                            class="{{ $activeTab === $key ? 'active' : '' }}"
                            @if($activeTab === $key)
                                aria-current="page"
                            @endif
                        >

                            <span class="nav-icon">
                                {{ $tab['icon'] }}
                            </span>

                            <span>{{ $tab['label'] }}</span>

                                @if($key === 'orders' && ($orderStats['open'] ?? 0) > 0)

    <span class="nav-count">
        {{ $orderStats['open'] }}
    </span>

@elseif($key === 'returns' && ($returnStats['pending'] ?? 0) > 0)

    <span class="nav-count">
        {{ $returnStats['pending'] }}
    </span>

@endif

                        </a>

                    @endforeach

                </nav>


                <div class="sidebar-summary">

                    <div>
                        <span>کل سفارش‌ها</span>
                        <strong>{{ $orderStats['total'] }}</strong>
                    </div>

                    <div>
                        <span>آدرس‌ها</span>
                        <strong>{{ $addressCount }}</strong>
                    </div>

                    <div>
                        <span>علاقه‌مندی‌ها</span>
                        <strong>{{ $wishlistCount }}</strong>
                    </div>

                </div>


                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="account-logout">
                        <span>↪</span>
                        خروج از حساب کاربری
                    </button>
                </form>

            </aside>


            {{-- MAIN CONTENT --}}

            <main class="account-main">

                <div class="account-content-heading">

                    <div>
                        <span>پنل اختصاصی مشتری</span>

                        <h2>
                            {{ $tabTitles[$activeTab] }}
                        </h2>
                    </div>

                    <span class="account-date">
                        {{ now()->format('Y/m/d') }}
                    </span>

                </div>


                {{-- TAB 1: OVERVIEW --}}

                @if($activeTab === 'overview')

                    <div class="account-stat-grid">

                        <article class="account-stat-card">
                            <span class="stat-icon">▤</span>

                            <div>
                                <small>تمام سفارش‌ها</small>
                                <strong>{{ $orderStats['total'] }}</strong>
                            </div>
                        </article>

                        <article class="account-stat-card">
                            <span class="stat-icon">◷</span>

                            <div>
                                <small>در جریان</small>
                                <strong>{{ $orderStats['open'] }}</strong>
                            </div>
                        </article>

                        <article class="account-stat-card">
                            <span class="stat-icon">✓</span>

                            <div>
                                <small>تکمیل‌شده</small>
                                <strong>{{ $orderStats['completed'] }}</strong>
                            </div>
                        </article>

                        <article class="account-stat-card">
                            <span class="stat-icon">♡</span>

                            <div>
                                <small>علاقه‌مندی‌ها</small>
                                <strong>{{ $wishlistCount }}</strong>
                            </div>
                        </article>

                    </div>


                    <section class="account-section">

                        <div class="section-title-row">

                            <div>
                                <h3>آخرین سفارش‌های من</h3>
                                <p>آخرین خریدهای ثبت‌شده شما</p>
                            </div>

                            <a href="{{ route('account.index', ['tab' => 'orders']) }}">
                                مشاهده همه
                                ←
                            </a>

                        </div>


                        @forelse($recentOrders as $order)

                            @include(
                                'account.partials.order-card',
                                ['order' => $order]
                            )

                        @empty

                            <div class="account-empty">

                                <span>▤</span>

                                <h3>هنوز سفارشی ثبت نکرده‌ای</h3>

                                <p>
                                    پس از ثبت اولین خرید، اطلاعات سفارش
                                    و وضعیت آن در این قسمت نمایش داده می‌شود.
                                </p>

                                <a href="{{ route('storefront.home') }}">
                                    مشاهده محصولات
                                </a>

                            </div>

                        @endforelse

                    </section>


                    <section class="account-section">

                        <div class="section-title-row">
                            <div>
                                <h3>دسترسی سریع</h3>
                                <p>بخش‌های پرکاربرد حساب کاربری</p>
                            </div>
                        </div>

                        <div class="quick-links">

                            <a href="{{ route('account.index', ['tab' => 'addresses']) }}">
                                <span>⌖</span>
                                <div>
                                    <strong>آدرس‌های من</strong>
                                    <small>مدیریت محل تحویل سفارش</small>
                                </div>
                                ←
                            </a>

                            <a href="{{ route('account.index', ['tab' => 'wishlist']) }}">
                                <span>♡</span>
                                <div>
                                    <strong>علاقه‌مندی‌ها</strong>
                                    <small>محصولات ذخیره‌شده</small>
                                </div>
                                ←
                            </a>

                            <a href="{{ route('account.index', ['tab' => 'profile']) }}">
                                <span>♙</span>
                                <div>
                                    <strong>اطلاعات شخصی</strong>
                                    <small>ویرایش مشخصات حساب</small>
                                </div>
                                ←
                            </a>

                        </div>

                    </section>


                {{-- TAB 2: ORDERS --}}

                @elseif($activeTab === 'orders')

                    <section class="account-section">

                        <div class="section-title-row">

                            <div>
                                <h3>تاریخچه سفارش‌ها</h3>
                                <p>
                                    سفارش‌ها و آخرین وضعیت پردازش آن‌ها
                                </p>
                            </div>

                        </div>


                        <form
                            action="{{ route('account.index') }}"
                            method="GET"
                            class="order-search"
                        >

                            <input
                                type="hidden"
                                name="tab"
                                value="orders"
                            >

                            <input
                                type="search"
                                name="q"
                                value="{{ request('q') }}"
                                placeholder="جستجو با شماره سفارش..."
                            >

                            <button type="submit">
                                جستجو
                            </button>

                        </form>


                        @forelse($orders as $order)

                            @include(
                                'account.partials.order-card',
                                ['order' => $order]
                            )

                        @empty

                            <div class="account-empty">

                                <span>⌕</span>

                                <h3>سفارشی پیدا نشد</h3>

                                <p>
                                    هنوز سفارشی با این مشخصات ثبت نشده است.
                                </p>

                            </div>

                        @endforelse


                        @if($orders && $orders->hasPages())
                            <div class="account-pagination">
                                {{ $orders->links() }}
                            </div>
                        @endif

                    </section>


                {{-- TAB 3: ADDRESSES --}}


                {{-- TAB: RETURNS --}}

@elseif($activeTab === 'returns')

    @include('account.partials.returns', [
        'returnRequests' => $returnRequests,
        'returnOrders' => $returnOrders,
        'returnStats' => $returnStats,
    ])


                @elseif($activeTab === 'addresses')

                    <section class="account-section">

                        <div class="section-title-row">

                            <div>
                                <h3>آدرس‌های ذخیره‌شده</h3>
                                <p>
                                    آدرس‌های مورد استفاده برای ارسال سفارش‌ها
                                </p>
                            </div>

                            <span class="section-count">
                                {{ $addresses->count() }} آدرس
                            </span>

                        </div>


                        <div class="address-list">

                            @forelse($addresses as $address)

                                <article class="address-card">

                                    <div class="address-card-header">

                                        <div>
                                            <strong>
                                                {{ $address->label ?: 'آدرس من' }}
                                            </strong>

                                            @if($address->is_default)
                                                <span class="default-address-badge">
                                                    پیش‌فرض
                                                </span>
                                            @endif
                                        </div>

                                        <span>⌖</span>

                                    </div>


                                    <div class="address-details">

                                        <p>
                                            <strong>گیرنده:</strong>
                                            {{ $address->recipient_name }}
                                        </p>

                                        <p>
                                            <strong>موبایل:</strong>
                                            {{ $address->mobile }}
                                        </p>

                                        <p>
                                            <strong>استان و شهر:</strong>
                                            {{ $address->province }}
                                            -
                                            {{ $address->city }}
                                        </p>

                                        <p>
                                            <strong>نشانی:</strong>
                                            {{ $address->address_line }}
                                        </p>

                                        @if($address->plaque)
                                            <p>
                                                <strong>پلاک:</strong>
                                                {{ $address->plaque }}
                                            </p>
                                        @endif

                                        @if($address->unit)
                                            <p>
                                                <strong>واحد:</strong>
                                                {{ $address->unit }}
                                            </p>
                                        @endif

                                        @if($address->postal_code)
                                            <p>
                                                <strong>کد پستی:</strong>
                                                {{ $address->postal_code }}
                                            </p>
                                        @endif

                                    </div>


                                    <div class="address-actions">

                                        @unless($address->is_default)

                                            <form
                                                action="{{ route('account.addresses.default', $address) }}"
                                                method="POST"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit">
                                                    انتخاب به‌عنوان پیش‌فرض
                                                </button>

                                            </form>

                                        @endunless


                                        <details class="address-edit">

                                            <summary>ویرایش آدرس</summary>

                                            <form
                                                action="{{ route('account.addresses.update', $address) }}"
                                                method="POST"
                                                class="account-form"
                                            >
                                                @csrf
                                                @method('PUT')

                                                <div class="account-form-grid">

                                                    <label>
                                                        عنوان آدرس

                                                        <input
                                                            name="label"
                                                            value="{{ $address->label }}"
                                                        >
                                                    </label>

                                                    <label>
                                                        نام گیرنده

                                                        <input
                                                            name="recipient_name"
                                                            required
                                                            value="{{ $address->recipient_name }}"
                                                        >
                                                    </label>

                                                    <label>
                                                        موبایل

                                                        <input
                                                            name="mobile"
                                                            required
                                                            value="{{ $address->mobile }}"
                                                        >
                                                    </label>

                                                    <label>
                                                        استان

                                                        <input
                                                            name="province"
                                                            required
                                                            value="{{ $address->province }}"
                                                        >
                                                    </label>

                                                    <label>
                                                        شهر

                                                        <input
                                                            name="city"
                                                            required
                                                            value="{{ $address->city }}"
                                                        >
                                                    </label>

                                                    <label>
                                                        منطقه

                                                        <input
                                                            name="district"
                                                            value="{{ $address->district }}"
                                                        >
                                                    </label>

                                                    <label class="field-full">
                                                        نشانی کامل

                                                        <textarea
                                                            name="address_line"
                                                            required
                                                        >{{ $address->address_line }}</textarea>
                                                    </label>

                                                    <label>
                                                        پلاک

                                                        <input
                                                            name="plaque"
                                                            value="{{ $address->plaque }}"
                                                        >
                                                    </label>

                                                    <label>
                                                        واحد

                                                        <input
                                                            name="unit"
                                                            value="{{ $address->unit }}"
                                                        >
                                                    </label>

                                                    <label>
                                                        کد پستی

                                                        <input
                                                            name="postal_code"
                                                            value="{{ $address->postal_code }}"
                                                        >
                                                    </label>

                                                    <label class="field-full">
                                                        توضیحات تحویل

                                                        <textarea
                                                            name="delivery_note"
                                                        >{{ $address->delivery_note }}</textarea>
                                                    </label>

                                                </div>

                                                <label class="account-checkbox">
                                                    <input
                                                        type="checkbox"
                                                        name="is_default"
                                                        value="1"
                                                        @checked($address->is_default)
                                                    >
                                                    آدرس پیش‌فرض من باشد
                                                </label>

                                                <button
                                                    type="submit"
                                                    class="account-primary-button"
                                                >
                                                    ذخیره تغییرات
                                                </button>

                                            </form>

                                        </details>


                                        <form
                                            action="{{ route('account.addresses.destroy', $address) }}"
                                            method="POST"
                                            onsubmit="return confirm('از حذف این آدرس مطمئنی؟')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="delete-address"
                                            >
                                                حذف آدرس
                                            </button>

                                        </form>

                                    </div>

                                </article>

                            @empty

                                <div class="account-empty">
                                    <span>⌖</span>
                                    <h3>هنوز آدرسی ثبت نکرده‌ای</h3>
                                    <p>
                                        برای خرید سریع‌تر، آدرس خود را ذخیره کن.
                                    </p>
                                </div>

                            @endforelse

                        </div>


                        {{-- NEW ADDRESS FORM --}}

                        <div class="account-section address-create">

                            <div class="section-title-row">
                                <div>
                                    <h3>ثبت آدرس جدید</h3>
                                    <p>اطلاعات محل تحویل سفارش را وارد کن.</p>
                                </div>
                            </div>

                            <form
                                action="{{ route('account.addresses.store') }}"
                                method="POST"
                                class="account-form"
                            >
                                @csrf

                                <div class="account-form-grid">

                                    <label>
                                        عنوان آدرس

                                        <input
                                            name="label"
                                            placeholder="مثلاً خانه یا محل کار"
                                            value="{{ old('label') }}"
                                        >
                                    </label>

                                    <label>
                                        نام گیرنده

                                        <input
                                            name="recipient_name"
                                            required
                                            value="{{ old('recipient_name') }}"
                                        >
                                    </label>

                                    <label>
                                        شماره موبایل

                                        <input
                                            name="mobile"
                                            required
                                            value="{{ old('mobile') }}"
                                        >
                                    </label>

                                    <label>
                                        استان

                                        <input
                                            name="province"
                                            required
                                            value="{{ old('province') }}"
                                        >
                                    </label>

                                    <label>
                                        شهر

                                        <input
                                            name="city"
                                            required
                                            value="{{ old('city') }}"
                                        >
                                    </label>

                                    <label>
                                        منطقه

                                        <input
                                            name="district"
                                            value="{{ old('district') }}"
                                        >
                                    </label>

                                    <label class="field-full">
                                        نشانی کامل

                                        <textarea
                                            name="address_line"
                                            required
                                            placeholder="خیابان، کوچه، پلاک و..."
                                        >{{ old('address_line') }}</textarea>
                                    </label>

                                    <label>
                                        پلاک

                                        <input
                                            name="plaque"
                                            value="{{ old('plaque') }}"
                                        >
                                    </label>

                                    <label>
                                        واحد

                                        <input
                                            name="unit"
                                            value="{{ old('unit') }}"
                                        >
                                    </label>

                                    <label>
                                        کد پستی

                                        <input
                                            name="postal_code"
                                            value="{{ old('postal_code') }}"
                                        >
                                    </label>

                                    <label class="field-full">
                                        توضیحات تحویل

                                        <textarea
                                            name="delivery_note"
                                            placeholder="توضیحات تکمیلی برای تحویل سفارش"
                                        >{{ old('delivery_note') }}</textarea>
                                    </label>

                                </div>

                                <label class="account-checkbox">
                                    <input
                                        type="checkbox"
                                        name="is_default"
                                        value="1"
                                        @checked(old('is_default'))
                                    >
                                    این آدرس، آدرس پیش‌فرض من باشد
                                </label>

                                <button
                                    type="submit"
                                    class="account-primary-button"
                                >
                                    ثبت آدرس
                                </button>

                            </form>

                        </div>

                    </section>


                {{-- TAB 4: WISHLIST --}}

                @elseif($activeTab === 'wishlist')

                    <section class="account-section">

                        <div class="section-title-row">

                            <div>
                                <h3>محصولات موردعلاقه من</h3>
                                <p>
                                    محصولاتی که برای خریدهای بعدی ذخیره کرده‌ای
                                </p>
                            </div>

                            <span class="section-count">
                                {{ $wishlistCount }} محصول
                            </span>

                        </div>


                        @if($wishlistProducts->isNotEmpty())

                            <div class="account-wishlist-grid">

                                @foreach($wishlistProducts as $product)

                                    <article class="wishlist-product">

                                        <a
                                            href="{{ route('storefront.products.show', $product->slug) }}"
                                            class="wishlist-image"
                                        >

                                            @if($product->image_path)

                                                <img
                                                    src="{{ str_starts_with($product->image_path, 'http') ? $product->image_path : asset($product->image_path) }}"
                                                    alt="{{ $product->image_alt ?: $product->name }}"
                                                    loading="lazy"
                                                >

                                            @else

                                                <span>SHAHBAZ</span>

                                            @endif

                                        </a>

                                        <div class="wishlist-product-info">

                                            <a
                                                href="{{ route('storefront.products.show', $product->slug) }}"
                                            >
                                                {{ $product->name }}
                                            </a>

                                            <strong>
                                                {{ $money($product->price) }}
                                                تومان
                                            </strong>

                                        </div>

                                        <form
                                            action="{{ route('wishlist.destroy', $product) }}"
                                            method="POST"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit">
                                                حذف از علاقه‌مندی‌ها
                                            </button>

                                        </form>

                                    </article>

                                @endforeach

                            </div>

                        @else

                            <div class="account-empty">

                                <span>♡</span>

                                <h3>لیست علاقه‌مندی‌ها خالی است</h3>

                                <p>
                                    محصولات موردعلاقه‌ات را ذخیره کن
                                    تا بعداً راحت‌تر پیدایشان کنی.
                                </p>

                                <a href="{{ route('storefront.home') }}">
                                    مشاهده محصولات
                                </a>

                            </div>

                        @endif

                    </section>


                {{-- TAB 5: PROFILE --}}

                @elseif($activeTab === 'profile')

                    <section class="account-section">

                        <div class="section-title-row">
                            <div>
                                <h3>مشخصات شخصی</h3>
                                <p>
                                    اطلاعات پایه حساب کاربری خود را مدیریت کن.
                                </p>
                            </div>
                        </div>


                        <form
                            action="{{ route('account.profile.update') }}"
                            method="POST"
                            class="account-form"
                        >
                            @csrf
                            @method('PUT')

                            <div class="account-form-grid">

                                <label>
                                    نام و نام خانوادگی

                                    <input
                                        type="text"
                                        name="name"
                                        required
                                        value="{{ old('name', $customer->name) }}"
                                    >
                                </label>

                                <label>
                                    شماره موبایل

                                    <input
                                        type="text"
                                        value="{{ $customer->mobile }}"
                                        readonly
                                    >

                                    <small>
                                        تغییر شماره موبایل نیازمند فرایند تأیید جداگانه است.
                                    </small>
                                </label>

                                <label class="field-full">
                                    ایمیل

                                    <input
                                        type="email"
                                        name="email"
                                        value="{{ old('email', $customer->email) }}"
                                        placeholder="example@email.com"
                                    >
                                </label>

                            </div>

                            <button
                                type="submit"
                                class="account-primary-button"
                            >
                                ذخیره اطلاعات
                            </button>

                        </form>

                    </section>


                {{-- TAB 6: SECURITY --}}

                @elseif($activeTab === 'security')

                    <section class="account-section">

                        <div class="section-title-row">
                            <div>
                                <h3>وضعیت امنیت حساب</h3>
                                <p>
                                    وضعیت اطلاعات احراز هویت و حساب مشتری
                                </p>
                            </div>
                        </div>


                        <div class="security-list">

                            <article class="security-item">

                                <span class="security-icon">☎</span>

                                <div>
                                    <strong>شماره موبایل</strong>
                                    <p>{{ $customer->mobile }}</p>
                                </div>

                                <span class="{{ $customer->mobile_verified_at ? 'security-ok' : 'security-pending' }}">
                                    {{ $customer->mobile_verified_at ? 'تأیید شده' : 'تأیید نشده' }}
                                </span>

                            </article>


                            <article class="security-item">

                                <span class="security-icon">✉</span>

                                <div>
                                    <strong>ایمیل</strong>
                                    <p>{{ $customer->email ?: 'ایمیلی ثبت نشده است.' }}</p>
                                </div>

                                <span class="{{ $customer->email_verified_at ? 'security-ok' : 'security-pending' }}">
                                    {{ $customer->email_verified_at ? 'تأیید شده' : ($customer->email ? 'تأیید نشده' : 'ثبت نشده') }}
                                </span>

                            </article>


                            <article class="security-item">

                                <span class="security-icon">◇</span>

                                <div>
                                    <strong>وضعیت حساب</strong>
                                    <p>وضعیت دسترسی به حساب مشتری</p>
                                </div>

                                <span class="{{ $customer->is_active ? 'security-ok' : 'security-danger' }}">
                                    {{ $customer->is_active ? 'فعال' : 'غیرفعال' }}
                                </span>

                            </article>

                        </div>


                        <div class="security-information">

                            <strong>نکته امنیتی</strong>

                            <p>
                                اطلاعات سفارش‌ها و آدرس‌های شما فقط از طریق
                                حساب احراز هویت‌شده خودتان قابل دسترسی است.
                            </p>

                        </div>

                    </section>

                @endif

            </main>

        </div>

    @endif

</section>

@endsection

