<header class="topbar">

    <div class="top-right">

        <button
            type="button"
            class="hamb"
            id="openMenu"
            aria-label="باز کردن منو"
        >
            ☰
        </button>

        <div class="crumb">
            شهباز
            <b>/</b>
            <strong>@yield('breadcrumb', 'داشبورد')</strong>
        </div>

    </div>

    <div class="top-left">

        <button
            type="button"
            class="icon"
            id="theme"
            title="تغییر پوسته"
            aria-label="تغییر پوسته"
        >
            ◐
        </button>

        <button
            type="button"
            class="icon"
            title="اعلان‌ها به‌زودی فعال می‌شوند"
            aria-label="اعلان‌ها"
            disabled
        >
            ♧
        </button>

        <div class="top-admin">

            <div class="avatar">
                {{ mb_substr($adminUser?->name ?? 'م', 0, 1, 'UTF-8') }}
            </div>

            <div>
                <b>{{ $adminUser?->name ?? 'مدیر شهباز' }}</b>
                <small>خوش آمدی</small>
            </div>

        </div>

    </div>

</header>