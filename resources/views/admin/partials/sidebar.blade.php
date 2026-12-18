<aside class="sidebar" id="sidebar">
    <div class="brand">
        <div class="brand-logo">ش</div>
        <div>
            <b>شهباز</b>
            <small>مدیریت هوشمند فروشگاه</small>
        </div>
        <button type="button" class="close mobile" id="closeMenu" aria-label="بستن منو">×</button>
    </div>

    <div class="store">
        <div class="store-logo">SH</div>
        <div>
            <b>فروشگاه شهباز</b>
            <small><i></i> فروشگاه فعال</small>
        </div>
    </div>

    @php($sidebarAdmin = auth('admin')->user())

    <small class="nav-caption">منوی اصلی</small>
    <nav>
        @if ($sidebarAdmin?->hasPermission('dashboard.view'))
            <a href="{{ route('admin.dashboard') }}"
               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span>▦</span> داشبورد
            </a>
        @endif

        @if ($sidebarAdmin?->hasPermission('catalog.manage'))
            <a href="{{ route('admin.products.index') }}"
               class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <span>◇</span> محصولات
            </a>
        @endif

        @if ($sidebarAdmin?->hasPermission('inventory.manage'))
            <a href="{{ route('admin.inventory.index') }}"
               class="nav-link {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}">
                <span>▣</span> انبارداری
            </a>
        @endif

        @if ($sidebarAdmin?->hasPermission('users.manage'))
            <a href="{{ route('admin.customers.index') }}"
               class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                <span>♙</span> مشتریان
            </a>
        @endif

        @if ($sidebarAdmin?->hasPermission('orders.view'))
            <a href="{{ route('admin.orders.index') }}"
               class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <span>▤</span> سفارش‌ها
            </a>
        @endif

        @if ($sidebarAdmin?->hasPermission('returns.manage'))
            <a href="{{ route('admin.returns.index') }}"
               class="nav-link {{ request()->routeIs('admin.returns.*') ? 'active' : '' }}">
                <span>↩</span> مرجوعی کالا
            </a>
        @endif

        @if ($sidebarAdmin?->hasPermission('coupons.manage'))
            <a href="{{ route('admin.coupons.index') }}"
               class="nav-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
                <span>％</span> تخفیف‌ها
            </a>
        @endif

        @if ($sidebarAdmin?->hasPermission('banners.manage'))
            <a href="{{ route('admin.banners.index') }}"
               class="nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
                <span>▣</span> اسلایدر سایت
            </a>
        @endif
    </nav>
@if ($sidebarAdmin?->hasPermission('settings.manage'))
    <a href="{{ route('admin.settings.index') }}"
       class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
        <span>⚙</span> تنظیمات
    </a>
@endif

    @if ($sidebarAdmin?->hasPermission('admins.manage'))
        <small class="nav-caption">مدیریت</small>
        <nav>
            <a href="{{ route('admin.admins.index') }}"
               class="nav-link {{ request()->routeIs('admin.admins.*') ? 'active' : '' }}">
                <span>♙</span> ادمین‌ها
            </a>
        </nav>
    @endif

    
    <div class="side-bottom">
        <div class="support">
            <b>✳ راهنمای شهباز</b>
            <p>برای راهنمایی دربارهٔ پنل مدیریت با مدیر کل فروشگاه تماس بگیرید.</p>
        </div>

        <div class="admin">
            <div class="avatar">
                {{ mb_substr($sidebarAdmin?->name ?? 'م', 0, 1, 'UTF-8') }}
            </div>
            <div>
                <b>{{ $sidebarAdmin?->name ?? 'مدیر شهباز' }}</b>
                <small>{{ $sidebarAdmin?->role_label ?? 'عضو مدیریت' }}</small>
            </div>

            <form action="{{ route('admin.logout') }}" method="POST" class="admin-logout-form">
                @csrf
                <button type="submit"
                        class="admin-logout-button"
                        title="خروج از حساب"
                        aria-label="خروج از حساب">↪</button>
            </form>
        </div>
    </div>
</aside>