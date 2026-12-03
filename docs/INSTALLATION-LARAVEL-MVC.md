# راه‌اندازی پروژه SHAHBAZ

## پیش‌نیازها

- PHP نسخه `8.3` یا بالاتر و افزونه‌های متناسب با درایور دیتابیس انتخابی.
- Composer 2.
- MySQL مطابق تنظیمات محیط محلی، یا SQLite برای توسعه/تست در صورت فعال بودن `pdo_sqlite`.
- Node.js و npm برای ساخت ۲۳ فایل CSS مستقل با Vite؛ خروجی در `public/assets/css/` قرار می‌گیرد.
- Apache با `mod_rewrite` و `mod_headers` در صورت استفاده از XAMPP.

## نصب وابستگی‌ها

از پوشه‌ای که فایل `artisan` در آن است:

```powershell
composer install
Copy-Item .env.example .env -ErrorAction SilentlyContinue
php artisan key:generate
npm install
npm run build
```

اگر `.env` واقعی و `APP_KEY` قبلاً وجود دارد، آن را حفظ کن و دوباره `key:generate` اجرا نکن.

## تنظیم محیط

مقادیر DB، APP_URL، APP_ENV و APP_DEBUG را برای محیط خود تنظیم کن. برای Production مقدار `APP_ENV=production` و `APP_DEBUG=false` الزامی است. Secretها فقط در `.env` یا Secret Manager قرار بگیرند؛ `.env` را Commit یا برای دیگران ارسال نکن.

تنظیم پیامک:

```dotenv
OTP_TTL_MINUTES=5
OTP_MAX_ATTEMPTS=5
SMS_DRIVER=http
SMS_HTTP_URL=
SMS_HTTP_TOKEN=
SMS_SENDER_ID=
```

تا زمانی که ارائه‌دهنده‌ی واقعی انتخاب و Payload آن تطبیق داده نشده، OTP واقعی ارسال نخواهد شد.

## دیتابیس

پیش از Migration از دیتابیس فعلی Backup بگیر. سپس:

```powershell
php artisan optimize:clear
php artisan migrate:status
php artisan migrate
php artisan db:seed --class=RolePermissionSeeder
```

از `migrate:fresh`، `migrate:refresh` یا `db:wipe` روی دیتابیس دارای اطلاعات استفاده نکن.

`ProductSeeder` از `database/seeders/catalog.json` محصول و قیمت‌های از پیش تعریف‌شده وارد می‌کند؛ این داده‌ها را قبل از استفاده‌ی عملیاتی با کاتالوگ واقعی جایگزین کن. در Production بدون تأیید مالک فروشگاه `ProductSeeder` یا `DatabaseSeeder` را اجرا نکن. برای توسعه محلی می‌توانی `php artisan db:seed --class=DatabaseSeeder` را اجرا کنی.

## اجرا

برای توسعه:

```powershell
php artisan serve
npm run dev
```

برای ساخت مجدد CSSهای مستقل و Manifest در `public/assets/css` (هر Partial یک فایل خروجی جداگانه دارد):

```powershell
npm run build
```

در Apache/XAMPP، بهترین تنظیم این است که `DocumentRoot` دقیقاً به پوشه `public` اشاره کند. فایل `.htaccess` ریشه فقط fallback برای هاست‌هایی است که به اشتباه ریشه پروژه را DocumentRoot قرار می‌دهند.

## تست‌ها

```powershell
php artisan test
npx playwright install chromium
npm run test:e2e
```

تست PHPUnit از SQLite in-memory استفاده می‌کند؛ افزونه `pdo_sqlite` باید فعال باشد. Playwright نیاز به Build CSS و سرور محلی دارد.

## نقش مدیر

پس از ساخت حساب و تأیید موبایل:

```powershell
php artisan shahbaz:make-super-admin 09123456789
```

این فرمان فقط نقش را به کاربر موجود و تأییدشده اختصاص می‌دهد. اطلاعات نقش را از فرم یا ورودی عمومی مرورگر دریافت نکن.

## محدودیت عملیاتی

Checkout، پرداخت، مدیریت موجودی واقعی، مدیریت ارسال و پنل مدیریت در این نسخه گردش کامل ندارند. پیش از دریافت سفارش/وجه واقعی باید برای هرکدام Service، مجوزها، تراکنش، idempotency و تست عملیاتی تعریف شود.
