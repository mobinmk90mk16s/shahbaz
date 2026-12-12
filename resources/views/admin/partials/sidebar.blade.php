<aside class="sidebar" id="sidebar">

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

    <div class="store">

        <div class="store-logo">SH</div>

        <div>
            <b>فروشگاه شهباز</b>
            <small><i></i> فروشگاه فعال</small>
        </div>

    </div>

    <small class="nav-caption">منوی اصلی</small>

    <nav>

        <a
            href="{{ route('admin.dashboard') }}"
            class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span>▦</span>
            داشبورد
        </a>

        @if(
            auth()->user()->isSuperAdmin()
            || auth()->user()->hasPermission('catalog.manage')
        )
            <a
                href="{{ route('admin.products.index') }}"
                class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <span>◇</span>
                محصولات
            </a>
        @endif

        @if(
            auth()->user()->isSuperAdmin()
            || auth()->user()->hasPermission('inventory.manage')
        )
            <a
                href="{{ route('admin.inventory.index') }}"
                class="nav-link {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}">
                <span>▣</span>
                انبارداری
            </a>
        @endif

        @if(
            auth()->user()->isSuperAdmin()
            || auth()->user()->hasPermission('users.manage')
        )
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

     @if(
    auth()->user()->isSuperAdmin()
    || auth()->user()->hasPermission('orders.view')
)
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

        <span class="nav-link nav-link-disabled" aria-disabled="true">
            <span>↩</span>
            مرجوعی و تعویض
            <em>به‌زودی</em>
        </span>

        <span class="nav-link nav-link-disabled" aria-disabled="true">
            <span>％</span>
            تخفیف‌ها
            <em>به‌زودی</em>
        </span>

        <span class="nav-link nav-link-disabled" aria-disabled="true">
            <span>◈</span>
            امور مالی
            <em>به‌زودی</em>
        </span>

        <span class="nav-link nav-link-disabled" aria-disabled="true">
            <span>▥</span>
            گزارش‌ها
            <em>به‌زودی</em>
        </span>

        <span class="nav-link nav-link-disabled" aria-disabled="true">
            <span>▧</span>
            بنرهای سایت
            <em>به‌زودی</em>
        </span>

    </nav>

    <small class="nav-caption">مدیریت</small>

    <nav>
        <span class="nav-link nav-link-disabled" aria-disabled="true">
            <span>⚙</span>
            تنظیمات فروشگاه
            <em>به‌زودی</em>
        </span>
    </nav>

    <div class="side-bottom">

        <div class="support">
            <b>✳ راهنمای شهباز</b>

            <p>
                پنل مدیریت شهباز به‌صورت مرحله‌ای در حال توسعه است.
                امکانات جدید به‌زودی اضافه خواهند شد.
            </p>
        </div>

        <div class="admin">

            <div class="avatar">
                {{ mb_substr($adminUser?->name ?? 'م', 0, 1, 'UTF-8') }}
            </div>

            <div>
                <b>{{ $adminUser?->name ?? 'مدیر شهباز' }}</b>
                <small>{{ $adminRoleLabel }}</small>
            </div>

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
