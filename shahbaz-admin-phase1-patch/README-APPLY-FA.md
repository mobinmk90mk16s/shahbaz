بسته تغییرات مرحله اول بک‌اند پنل مدیریت شهباز

روش اعمال:
1) از پوشه فعلی پروژه یک کپی پشتیبان بگیر.
2) محتوای پوشه shahbaz-laravel-work داخل ZIP را در ریشه پروژه Laravel خودت کپی کن و فقط فایل‌های هم‌نام را جایگزین کن.
3) فایل .env واقعی در این بسته وجود ندارد و نباید جایگزین شود. مقدار ADMIN_DEV_OTP_CODE در config/admin.php در محیط local/testing به‌طور پیش‌فرض 123456 است.
4) پس از پشتیبان‌گیری دیتابیس، از ریشه پروژه اجرا کن: php artisan config:clear
5) برای مشاهده Routeهای جدید اجرا کن: php artisan route:list --path=admin
6) برای ایجاد/همگام‌سازی Roleها و Permissionها، فقط پس از Backup دیتابیس اجرا کن: php artisan db:seed --class=RolePermissionSeeder

این بسته شامل vendor، node_modules، .git و .env نیست. هیچ Migration جدیدی ندارد و هیچ فرمان دیتابیسی هنگام ساخت آن اجرا نشده است.
