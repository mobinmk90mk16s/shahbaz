
<aside class="sidebar" id="sidebar">

    {{-- لوگو و برند --}}

    <div class="brand">

        <div class="brand-logo">ش</div>

        <div>
            <b>شهباز</b>
            <small>مدیریت هوشمند فروشگاه</small>
        </div>

        <button
            type="button"
            class="close mobile"
            id="closeMenu"
            aria-label="بستن منو">
            ×
        </button>

    </div>

    {{-- اطلاعات فروشگاه --}}

    <div class="store">

        <div class="store-logo">SH</div>

        <div>
            <b>فروشگاه شهباز</b>
            <small><i></i> فروشگاه فعال</small>
        </div>

    </div>

    @php
        $sidebarAdmin = auth('admin')->user();
    @endphp

    <small class="nav-caption">منوی اصلی</small>

    <nav>

        {{-- داشبورد --}}

        <a
            href="{{ route('admin.dashboard') }}"
            class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

            <span>▦</span>
            داشبورد

        </a>

        {{-- محصولات --}}

        @if($sidebarAdmin?->hasPermission('catalog.manage'))

            <a
                href="{{ route('admin.products.index') }}"
                class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">

                <span>◇</span>
                محصولات

            </a>

        @endif

        {{-- انبارداری --}}

        @if($sidebarAdmin?->hasPermission('inventory.manage'))

            <a
                href="{{ route('admin.inventory.index') }}"
                class="nav-link {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}">

                <span>▣</span>
                انبارداری

            </a>

        @endif

        {{-- مشتریان --}}

        @if($sidebarAdmin?->hasPermission('users.manage'))

            <a
                href="{{ route('admin.customers.index') }}"
                class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">

                <span>♙</span>
                مشتریان

            </a>

        @else

            <span class="nav-link nav-link-disabled" aria-disabled="true">
                <span>♙</span>
                مشتریان
                <em>بدون دسترسی</em>
            </span>

        @endif

        {{-- سفارش‌ها --}}

        @if($sidebarAdmin?->hasPermission('orders.view'))

            <a
                href="{{ route('admin.orders.index') }}"
                class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">

                <span>▤</span>
                سفارش‌ها

            </a>

        @else

            <span class="nav-link nav-link-disabled" aria-disabled="true">
                <span>▤</span>
                سفارش‌ها
                <em>بدون دسترسی</em>
            </span>

        @endif

        {{-- مرجوعی کالا --}}

        @if($sidebarAdmin?->hasPermission('returns.manage'))

            <a
                href="{{ route('admin.returns.index') }}"
                class="nav-link {{ request()->routeIs('admin.returns.*') ? 'active' : '' }}">

                <span>↩</span>
                مرجوعی کالا

            </a>

        @else

            <span class="nav-link nav-link-disabled" aria-disabled="true">
                <span>↩</span>
                مرجوعی کالا
                <em>بدون دسترسی</em>
            </span>

        @endif

        {{-- تخفیف‌ها --}}

        @if($sidebarAdmin?->hasPermission('coupons.manage'))

            <a
                href="{{ route('admin.coupons.index') }}"
                class="nav-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">

                <span>％</span>
                تخفیف‌ها

            </a>

        @else

            <span class="nav-link nav-link-disabled" aria-disabled="true">
                <span>％</span>
                تخفیف‌ها
                <em>بدون دسترسی</em>
            </span>

        @endif

        {{-- امور مالی --}}

        <span class="nav-link nav-link-disabled" aria-disabled="true">
            <span>◈</span>
            امور مالی
            <em>به‌زودی</em>
        </span>

        {{-- گزارش‌ها --}}

        <span class="nav-link nav-link-disabled" aria-disabled="true">
            <span>▥</span>
            گزارش‌ها
            <em>به‌زودی</em>
        </span>

        {{-- بنرهای سایت --}}

        <span class="nav-link nav-link-disabled" aria-disabled="true">
            <span>▧</span>
            بنرهای سایت
            <em>به‌زودی</em>
        </span>

    </nav>

    {{-- بخش مدیریت --}}

    <small class="nav-caption">مدیریت</small>

    <nav>

        <span class="nav-link nav-link-disabled" aria-disabled="true">
            <span>⚙</span>
            تنظیمات فروشگاه
            <em>به‌زودی</em>
        </span>

    </nav>

    {{-- قسمت پایین سایدبار --}}

    <div class="side-bottom">

        <div class="support">

            <b>✳ راهنمای شهباز</b>

            <p>
                پنل مدیریت شهباز به‌صورت مرحله‌ای در حال توسعه است.
                امکانات جدید به‌زودی اضافه خواهند شد.
            </p>

        </div>

        {{-- اطلاعات مدیر --}}

        <div class="admin">

            <div class="avatar">
                {{ mb_substr($sidebarAdmin?->name ?? 'م', 0, 1, 'UTF-8') }}
            </div>

            <div>

                <b>
                    {{ $sidebarAdmin?->name ?? 'مدیر شهباز' }}
                </b>

                <small>
                    {{ $sidebarAdmin?->role_label ?? $adminRoleLabel ?? 'عضو مدیریت' }}
                </small>

            </div>

            {{-- خروج از حساب مدیریت --}}

            <form
                action="{{ route('admin.logout') }}"
                method="POST"
                class="admin-logout-form">

                @csrf

                <button
                    type="submit"
                    class="admin-logout-button"
                    title="خروج از حساب"
                    aria-label="خروج از حساب">

                    ↪

                </button>

            </form>

        </div>

    </div>

</aside>

