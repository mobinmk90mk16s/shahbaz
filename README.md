# SHAHBAZ — فروشگاه اینترنتی Laravel

پروژه فروشگاه پوشاک شهباز با Laravel MVC، Blade، CSS استاندارد ماژولار و JavaScript صفحه‌محور.

## فناوری‌ها

- PHP `^8.3`
- Laravel `^13.0`
- MySQL (پیکربندی پیش‌فرض محلی)
- Blade و Eloquent
- CSS خالص با CSS Variables و Vite برای Build
- JavaScript بدون فریم‌ورک در تعاملات فروشگاه
- PHPUnit و Playwright برای تست

## شروع سریع

راهنمای کامل نصب، تنظیم دیتابیس و SMS در `docs/INSTALLATION-LARAVEL-MVC.md` است. Seeder کاتالوگ فعلی شامل محصولات از پیش تعریف‌شده است؛ آن را در Production بدون جایگزینی با کاتالوگ واقعی اجرا نکن.

```powershell
composer install
npm install
npm run build
php artisan migrate
php artisan serve
```

## مستندات

- `docs/architecture-audit.md`: معماری فعال و مرزبندی مسئولیت‌ها.
- `docs/IMPLEMENTATION-STATUS.md`: تغییرات تحویلی، محدودیت‌ها و وضعیت تست.
- `docs/REFACTOR-DELIVERY.md`: گزارش کامل بازسازی، فایل‌های حذف‌شده، کنترل‌ها و موارد باقیمانده.
- `docs/DATABASE-COMPLETE-SCHEMA.md`: جداول تجاری و حدود قابلیت‌هایی که هنوز عملیاتی نشده‌اند.

## امنیت

فایل `.env`، `APP_KEY`، رمز دیتابیس و کلیدهای سرویس خارجی را خارج از Git نگه دار. در Production مقدار `APP_DEBUG=false` باشد و DocumentRoot وب‌سرور به `public/` اشاره کند.
