<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="theme-color" content="#263329">

    <title>@yield('title', 'پنل مدیریت') | شهباز</title>

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-overrides.css') }}">
    @stack('styles')
</head>

<body>

    @php
        $adminUser = auth()->user();

        $adminRoleLabel = 'عضو مدیریت';

        if ($adminUser && $adminUser->isSuperAdmin()) {
            $adminRoleLabel = 'مدیر کل';
        } elseif ($adminUser && $adminUser->hasRole('store_manager')) {
            $adminRoleLabel = 'مدیر فروشگاه';
        } elseif ($adminUser && $adminUser->hasRole('section-manager')) {
            $adminRoleLabel = 'مدیر بخش';
        }
    @endphp

    <div class="layout">

        @include('admin.partials.sidebar', [
            'adminUser' => $adminUser,
            'adminRoleLabel' => $adminRoleLabel,
        ])

        <div class="scrim" id="scrim"></div>

        <main class="main">

            @include('admin.partials.topbar', [
                'adminUser' => $adminUser,
            ])

            <section class="content">
                @yield('content')
            </section>

            <footer>
                © {{ now()->format('Y') }} شهباز — تمام حقوق محفوظ است.
                <span>مدیریت هوشمند فروشگاه شهباز</span>
            </footer>

        </main>

    </div>

    <script>
        (() => {
            const sidebar = document.getElementById('sidebar');
            const scrim = document.getElementById('scrim');

            const openButton = document.getElementById('openMenu');
            const closeButton = document.getElementById('closeMenu');

            const closeSidebar = () => {
                sidebar?.classList.remove('open');
                scrim?.classList.remove('show');
            };

            openButton?.addEventListener('click', () => {
                sidebar?.classList.add('open');
                scrim?.classList.add('show');
            });

            closeButton?.addEventListener('click', closeSidebar);
            scrim?.addEventListener('click', closeSidebar);

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closeSidebar();
                }
            });

            const themeButton = document.getElementById('theme');

            let savedTheme = null;

            try {
                savedTheme = localStorage.getItem('shahbaz_admin_theme');
            } catch (error) {
                savedTheme = null;
            }

            if (savedTheme === 'dark') {
                document.body.classList.add('dark');
            }

            themeButton?.addEventListener('click', () => {
                document.body.classList.toggle('dark');

                const theme = document.body.classList.contains('dark')
                    ? 'dark'
                    : 'light';

                try {
                    localStorage.setItem('shahbaz_admin_theme', theme);
                } catch (error) {
                    // ذخیره پوسته در صورت محدودیت مرورگر انجام نمی‌شود.
                }
            });
        })();
    </script>

    @stack('scripts')

</body>
</html>