# پنل مدیریت شهباز — تحویل مرحله اول بک‌اند

## دامنه این مرحله

این مرحله هسته ورود اختصاصی اعضای پنل، بررسی عضویت مدیریتی، سازگاری نقش‌های قدیمی و داشبورد اولیه متصل به دیتابیس را اضافه می‌کند.

- جدول کاربران فعلی `users` استفاده می‌شود.
- جدول OTP فعلی `otp_challenges` با purpose جدید `admin_login` استفاده می‌شود.
- جدول‌های فعلی `roles`، `permissions`، `role_user` و `permission_role` استفاده می‌شوند.
- هیچ جدول جدیدی ایجاد نشده و هیچ Migration جدیدی لازم نیست.
- هیچ داده‌ای از دیتابیس اجرا، حذف یا بازنویسی نشده است.

## جریان ورود مدیر

1. مدیر شماره موبایل ثبت‌شده در حسابش را وارد می‌کند.
2. کد OTP برای همان شماره صادر می‌شود.
3. پس از تأیید OTP، فقط یک نشست کوتاه‌مدت برای ادامه فرایند ورود ایجاد می‌شود.
4. مدیر رمز عبور اختصاصی حسابش را وارد می‌کند.
5. فقط حساب فعال، دارای موبایل تأییدشده و دارای یکی از نقش‌های مدیریتی وارد پنل می‌شود.

در محیط `local` و `testing`، کد توسعه از `ADMIN_DEV_OTP_CODE` خوانده می‌شود و مقدار پیش‌فرض آن `123456` است. در محیط `production` این کد ثابت نادیده گرفته می‌شود و مسیر OTP به SmsGateway فعلی پروژه متصل است. این مرحله ادعای ارسال پیامک واقعی در محیط توسعه ندارد.

## نقش‌ها

Seeder اکنون نقش‌های استاندارد زیر را ایجاد/به‌روزرسانی می‌کند:

- `super_admin`
- `store_manager`
- `order_staff`

برای جلوگیری از قطع دسترسی حساب‌های موجود، کد تا پایان مهاجرت، slugهای قدیمی `super-admin` و `section-manager` را هم می‌شناسد. رکوردهای نقش قدیمی حذف نمی‌شوند.

سطح دسترسی‌های جدید در `RolePermissionSeeder` تعریف شده‌اند. اجرای Seeder، ارتباط نقش‌ها و مجوزها را برای نقش‌های استاندارد و قدیمی همگام می‌کند؛ پیش از اجرای آن از دیتابیس پشتیبان بگیر.

## مسیرهای جدید

| Method | Path | Name | Access |
|---|---|---|---|
| GET | `/admin/login` | `admin.login` | عمومی |
| POST | `/admin/login/otp` | `admin.login.otp.request` | عمومی + محدودیت درخواست |
| GET | `/admin/login/otp` | `admin.login.otp` | نشست ورود موقت |
| POST | `/admin/login/otp/verify` | `admin.login.otp.verify` | عمومی + محدودیت تلاش |
| GET | `/admin/login/password` | `admin.login.password` | پس از OTP معتبر |
| POST | `/admin/login/password` | `admin.login.password.submit` | پس از OTP معتبر |
| GET | `/admin` | `admin.dashboard` | عضو فعال پنل |
| POST | `/admin/logout` | `admin.logout` | عضو فعال پنل |

## داشبورد

داده‌ها از جدول‌های فعلی خوانده می‌شوند:

- سفارش‌ها و فروش پرداخت‌شده از `orders`
- محصولات فعال از `products`
- موجودی و کمبود موجودی از `inventories`
- فعالیت‌های اخیر مدیر اصلی از `admin_activity_logs`

برای نقش `order_staff` فقط شاخص‌های سفارش و آخرین سفارش‌ها نمایش داده می‌شود. هیچ داده نمونه یا عدد ثابت به داشبورد تزریق نشده است.

## فایل‌های اصلی تغییرکرده/جدید

- `app/Models/User.php`
- `app/Services/Admin/AdminOtpService.php`
- `app/Http/Controllers/Admin/AdminAuthController.php`
- `app/Http/Controllers/Admin/AdminDashboardController.php`
- `app/Http/Middleware/EnsureAdminMember.php`
- `app/Http/Requests/Admin/AdminPasswordRequest.php`
- `routes/admin.php`
- `routes/web.php`
- `bootstrap/app.php`
- `config/admin.php`
- `database/seeders/RolePermissionSeeder.php`
- `routes/console.php`
- `resources/views/admin/auth/*`
- `resources/views/admin/dashboard.blade.php`
- `tests/Feature/AdminAuthenticationTest.php`
- `.env.example`

## دستورهای پیشنهادی پس از گرفتن Backup

این دستورها را در ریشه پروژه و PowerShell اجرا کن. هنوز هیچ‌کدام از دستورهای Seeder را روی دیتابیس اصلی اجرا نکرده‌ایم:

```powershell
php artisan config:clear
php artisan route:list --path=admin
php artisan db:seed --class=RolePermissionSeeder
```

دستور Seeder نقش‌ها و مجوزها را ایجاد یا به‌روزرسانی می‌کند و داده کاربران، سفارش‌ها و محصولات را حذف نمی‌کند؛ بااین‌حال چون Pivotهای مجوز را همگام می‌کند، ابتدا Backup لازم است.

## بررسی‌های اجراشده در محیط ساخت

- `php -l` برای فایل‌های PHP در پوشه‌های `app`, `routes`, `config`, `database` و `tests` بدون خطای Syntax اجرا شد.
- `php artisan route:list --path=admin --json` اجرا شد و ۸ Route مدیریتی جدید ثبت‌شده را نشان داد.
- اجرای PHPUnit در این محیط به دلیل نبود افزونه‌های PHP موردنیاز `dom`، `mbstring` و `xmlwriter` متوقف شد؛ همچنین این محیط درایور SQLite/PDO لازم برای تست دیتابیسی را ندارد. بنابراین تست Feature روی دیتابیس اجراشده تلقی نمی‌شود.

## موارد خارج از دامنه مرحله اول

مدیریت اعضا، CRUD محصولات، تصاویر، دسته‌بندی‌ها، عملیات سفارش و مرسوله، تخفیف‌ها، بنرها، پیام‌ها و تنظیمات هنوز پیاده‌سازی نشده‌اند. این‌ها مراحل بعدی هستند و نباید از وجود داشبورد اولیه، تکمیل بودن آن بخش‌ها برداشت شود.
