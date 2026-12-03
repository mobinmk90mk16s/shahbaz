# SHAHBAZ — معماری اجرایی پس از بازسازی

## نسخه مبنا

- سورس اجرایی Laravel در ریشه پروژه قرار دارد؛ هیچ کپی تو‌در‌تویی از پروژه در سورس نهایی نگهداری نمی‌شود.
- فریم‌ورک از `composer.json` و `composer.lock` خوانده می‌شود؛ نسخه‌ی فعلی در بسته Laravel 13 و PHP موردنیاز `^8.3` است.
- هر Partial در `resources/css/modules/` یک ورودی مستقل Vite است؛ هیچ فایل تجمیع‌کننده‌ی `app.css` وجود ندارد. خروجی‌های مجزا و نسخه‌دار مستقیماً در `public/assets/css/` ساخته می‌شوند و Manifest همان پوشه از طریق `@vite($stylesheetEntries, 'assets/css')` خوانده می‌شود.
- Tailwind و Bootstrap در رابط فروشگاه استفاده نمی‌شوند.

## مسیر درخواست

```text
Browser
  -> routes/web.php
  -> account.active middleware
  -> routes/storefront.php / routes/auth.php
  -> FormRequest validation
  -> Controller
  -> Service (برای منطق تجاری)
  -> Eloquent Model / Database
  -> Blade view
```

## Backend

- `app/Http/Controllers`: کنترلرهای Storefront، Auth، Cart، Wishlist، Account و GuestMigration.
- `app/Http/Requests`: اعتبارسنجی و نرمال‌سازی درخواست‌های ورودی.
- `app/Http/Middleware`: وضعیت فعال حساب و کنترل مجوز.
- `app/Services`: OTP، هویت مهمان، سبد خرید، علاقه‌مندی، درگاه پیامک و ثبت رویدادهای مدیریتی.
- `app/Models`: مدل‌های Eloquent و روابط دیتابیس.
- `app/Contracts`: قراردادهای وابستگی خارجی مانند پیامک.
- `app/Support`: ابزارهای مشترک نظیر نرمال‌سازی شماره موبایل.

## Frontend

- `resources/css/modules`: ۲۳ Partial قابل ویرایش CSS در ترتیب حفظ‌کننده‌ی cascade؛ Vite هر فایل را مستقل Build می‌کند.
- `public/assets/css`: خروجی‌های مستقل و نسخه‌دار CSS به‌همراه `manifest.json`؛ فایل واحد ۷۵۰۰ خطی تولید نمی‌شود.
- `resources/views/layouts`: Layout اصلی و بارگذاری metadata/assetها.
- `resources/views/partials`: Header، Footer، Navigation و ProductCard.
- `resources/views/components`: اجزای کوچک Blade.
- `resources/views/storefront`, `auth`, `account`: صفحات سروررندرشده.
- `public/assets/js`: اسکریپت‌های صفحه‌محور؛ Layout فقط اسکریپت موردنیاز هر Route را بارگذاری می‌کند.
- `public/assets/images`: تصاویر بهینه و مسیرهای عمومی مورد استفاده‌ی Blade.

## داده و ایمنی

- Migration جدید `tile_image_path` افزایشی و دارای guard برای ستون موجود است؛ rollback آن عمداً ستون را حذف نمی‌کند.
- صفحات HTML استاتیک قدیمی و دارایی‌های تکراری ریشه حذف شدند؛ مسیرهای قدیمی به کمک Redirectهای Laravel سازگاری URL را حفظ می‌کنند.
- شناسه‌ی مهمان به‌صورت Cookie تصادفی HttpOnly نگهداری و Hash آن در دیتابیس ذخیره می‌شود.
- تغییر Cart line و Wishlist toggle در Transaction و با قفل ردیف اصلی انجام می‌شوند.
- تعداد سبد و علاقه‌مندی Header با Aggregate Query خوانده می‌شود؛ روابط کامل محصول برای نمایش آیکون‌ها بارگذاری نمی‌شوند.
- Login OTP پاسخ یکسانی برای شماره شناخته‌شده/ناشناخته دارد تا Enumeration از پاسخ مستقیم دشوارتر شود.
- نقش مدیر فقط با فرمان Console به حساب موجود و تأییدشده اختصاص داده می‌شود.

## مرز قابلیت‌ها

ثبت سفارش، پرداخت، Callback درگاه، مدیریت موجودی واقعی، رزرو موجودی، کوپن، ارسال، پنل مدیریت و اتصال واقعی پیامک هنوز قابلیت عملیاتی کامل نیستند. جدول‌ها و مدل‌های بخشی از این حوزه‌ها صرفاً زیرساخت داده‌اند و نباید به‌عنوان جریان کامل فروش معرفی شوند.
