# راهنمای اعمال اصلاحات CSS شهباز

این بسته را مستقیماً در ریشه پروژه `shahbaz-laravel-work` استخراج کن و اجازه بده فقط فایل‌های هم‌نام جایگزین شوند.

این بسته شامل `.git`، `.env`، `vendor`، دیتابیس یا فایل‌های آپلود کاربران نیست و آن‌ها را تغییر نمی‌دهد.

## چه چیزی تغییر می‌کند؟

- ۲۳ Partial قابل ویرایش در `resources/css/modules/` باقی می‌مانند.
- هر Partial یک ورودی مستقل Vite است.
- خروجی‌ها جداگانه در `public/assets/css/` ساخته می‌شوند.
- Manifest در `public/assets/css/manifest.json` قرار می‌گیرد.
- Layout فقط استایل‌های مشترک و استایل صفحه فعلی را بارگذاری می‌کند.
- فایل تجمیع‌کننده‌ی `resources/css/app.css` دیگر استفاده نمی‌شود.
- `config/view.php` و مسیر `storage/framework/views` نیز برای رفع `View path not found` افزوده شده‌اند.

## پس از استخراج

از ریشه پروژه اجرا کن:

```powershell
npm run build
php artisan optimize:clear
```

سپس:

```powershell
php artisan serve
```

برای تغییر استایل‌ها، فایل‌های داخل `resources/css/modules/` را ویرایش کن؛ فایل‌های داخل `public/assets/css/` خروجی Build هستند و با اجرای مجدد `npm run build` بازتولید می‌شوند.

اگر `npm run build` خطا داد، خروجی کامل ترمینال را نگه دار؛ Manifest فعلی در بسته برای اجرای بدون Build اولیه نیز قرار داده شده است.
