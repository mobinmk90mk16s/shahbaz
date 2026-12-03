# گزارش تحویل بازسازی SHAHBAZ

## دامنه و نسخه مبنا

سورس اجرایی Laravel موجود در ریشه‌ی آرشیو مبنا قرار گرفت. پوشه‌ی هم‌نام تو‌در‌تو به‌عنوان یک snapshot موازی در نظر گرفته شد؛ قابلیت جدید تصویر کاشی دسته‌بندی (`tile_image_path`) و داده‌ها/تصاویر مربوط از آن به نسخه اصلی منتقل شدند. پوشه‌ی تکراری `shahbaz-database-patch` نیز محتوای اجرایی مستقلی نداشت و از بسته نهایی حذف شد.

این تحویل یک Refactor کم‌ریسک روی معماری موجود است، نه بازنویسی کامل Laravel و نه تأیید آماده‌بودن فروشگاه برای دریافت سفارش و پرداخت واقعی.

## تغییرات اعمال‌شده

### معماری و Backend

- حفظ Laravel MVC، Routeها، Controllerها، Form Requestها، Eloquent Modelها و Serviceهای موجود.
- اضافه‌کردن Migration افزایشی `2026_11_14_000001_add_tile_image_path_to_categories.php` با بررسی وجود ستون و مقداردهی تصویر کاشی برای دسته‌های اصلی.
- انتقال فیلد `tile_image_path` به مدل `Category` و Seeder.
- به‌روزرسانی Scope فعال‌بودن محصول تا محصول آینده‌انتشار‌یافته در کاتالوگ عمومی نمایش داده نشود.
- اتمیک‌کردن عملیات افزودن آیتم سبد و Toggle علاقه‌مندی با Transaction و قفل ردیف والد.
- جایگزینی بارگذاری گراف کامل سبد و علاقه‌مندی در Header با Queryهای تجمیعی شمارش.
- محدودسازی تعداد OTP و بازه عمر آن در Config.
- یکسان‌سازی پاسخ درخواست OTP ورود برای شماره‌های دارای حساب و فاقد حساب، با هدف کاهش امکان Account Enumeration.
- حفظ بررسی مالکیت CartItem در سمت سرور و افزودن Feature Test برای تلاش کاربر دیگر جهت تغییر ردیف سبد.

### Frontend، CSS و JavaScript

- انتقال CSS فعال فروشگاه از فایل‌های عمومی یکپارچه به ۲۳ Partial مستقل در `resources/css/modules/`.
- حفظ ترتیب اصلی Cascade؛ هر ماژول یک ورودی جداگانه Vite است و فایل‌ها در یک Bundle بزرگ ادغام نمی‌شوند.
- تنظیم Vite برای ساخت خروجی‌های CSS مجزا و نسخه‌دار در `public/assets/css/` به‌همراه `manifest.json`.
- تغییر Layout به بارگذاری مشترک/صفحه‌محور از طریق `@vite($stylesheetEntries, 'assets/css')`.
- حذف ورودی تجمیعی `resources/css/app.css` تا نتواند دوباره CSSها را به یک فایل واحد متصل کند.
- حفظ JavaScriptهای فعال صفحه‌محور و حذف اسکریپت‌های Scaffold یا Legacy اثباتاً بلااستفاده در Layout Laravel.
- بهبود Focus، Escape، Tab Trap، inert و بازگردانی Focus در منوی موبایل و جست‌وجوی زنده.
- جلوگیری از به‌روزرسانی UI با پاسخ خطای درخواست جست‌وجوی قدیمی.
- افزودن ابعاد تصاویر مهم و اولویت بارگذاری Hero برای کاهش Layout Shift.
- کاهش تعداد کارت‌های محصول صفحه اصلی به چهار محصول منتخب و حداکثر چهار آیتم کالکشن محدود.

### SEO و Hardening پایه

- اضافه‌کردن Canonical، Robots، Open Graph، Twitter Card و WebSite SearchAction JSON-LD.
- اضافه‌کردن Headerهای امنیتی پایه در Apache.
- تنظیم Rewrite ریشه به `public/` به‌عنوان fallback؛ تنظیم استاندارد همچنان قراردادن DocumentRoot روی پوشه `public` است.

## فایل‌ها/دارایی‌های حذف‌شده و دلیل

- `shahbaz-laravel-work/` تو‌در‌تو: snapshot موازی که قابلیت‌های مفیدش ادغام شد؛ نگهداری کپی دوم منشأ ابهام و واگرایی بود.
- `shahbaz-database-patch/`: کپی فایل‌های مهاجرت/سورس که با نسخه ریشه تکراری بود.
- `resources/js/` و فایل‌های Scaffold وابسته: ورودی پیش‌فرض Axios/Vite بود و Layout عملیاتی فروشگاه از آن استفاده نمی‌کرد.
- `resources/views/welcome.blade.php`: صفحه پیش‌فرض Laravel و بدون Route عملیاتی در فروشگاه.
- `public/assets/css/style.css` و `public/assets/css/storefront-mvc.css`: فایل‌های یکپارچه قدیمی حذف شدند؛ جایگزین آن‌ها ۲۳ خروجی CSS مستقل در همان پوشه است.
- `public/assets/js/app.js`، `catalog.js` و `storefront-experience.js`: در هیچ Blade/Route فعال بارگذاری نمی‌شدند؛ JavaScriptهای فعال جداگانه حفظ شدند.
- صفحات استاتیک قدیمی ریشه (`index.html`، `product.html` و پوشه‌های دسته‌بندی/سبد/حساب/جست‌وجو): مسیرهای `.html` در Routeهای Laravel به URLهای فعلی Redirect می‌شوند.
- پوشه‌ی ریشه‌ای `assets/`: فقط صفحات HTML قدیمی و اسکریپت‌ها/تصاویر استاتیک قبلی به آن وابسته بودند؛ فایل‌های مورد استفاده‌ی Laravel در `public/assets` نگهداری شدند.
- `database/database.sqlite` صفر بایت: دیتابیس معنادار یا اطلاعات عملیاتی در آن وجود نداشت.
- فایل‌های Log، View Cache و Manifestهای Cache تولیدشده: خروجی runtime بودند و نباید به‌عنوان سورس تحویل شوند.

## کنترل‌هایی که واقعاً اجرا شدند

| کنترل | نتیجه |
|---|---|
| `php artisan --version` | موفق؛ Laravel Framework 13.42.0 |
| `php artisan route:list --json` | موفق؛ ۴۱ Route ثبت شد |
| `php -l` روی PHPهای پروژه | بدون خطای Syntax |
| `node --check` روی JSهای فعال، Playwright و Vite config | بدون خطای Syntax |
| Blade Compiler روی ۱۵ فایل Blade | موفق؛ Compile-only |
| CSS parser روی ۲۳ Partial و ۲۳ خروجی مستقل | ۴۶ فایل، بدون خطا |
| Manifest در `public/assets/css/manifest.json` | ۲۳ ورودی و ۲۳ فایل موجود؛ بدون مسیر مفقود |
| PHP `Vite::asset()` با build directory سفارشی | URL خروجی CSS به `/assets/css/` رسید |
| بازسازی متن CSS قدیمی از ۲۲ ماژول | تطبیق کامل پس از نادیده‌گرفتن newline مرزی |
| PHPUnit / `php artisan test` | اجرا نشد؛ افزونه‌های `dom`، `mbstring` و `xmlwriter` غایب بودند |
| `php artisan view:cache` | خروجی CLI به‌علت نبود `DOMDocument` متوقف شد؛ Compile مستقل Blade جایگزین این دستور شد |
| Vite Build / Playwright | در این محیط اجرا نشد؛ `npm install` به Timeout برخورد کرد. اجرای Build در سیستم محلی همچنان لازم است |
| تست اتصال MySQL، SMS و Payment Gateway | درایورهای PDO دیتابیس (`pdo_mysql`/`pdo_sqlite`) و سرویس‌های بیرونی در محیط ساخت در دسترس نبودند و اجرا نشدند |

## مواردی که همچنان نیازمند توسعه یا تأییدند

- اتصال SMS به قرارداد واقعی ارائه‌دهنده و آزمایش end-to-end.
- پیاده‌سازی Checkout، ایجاد Order، رزرو/کسر موجودی و idempotency.
- اتصال درگاه پرداخت واقعی، اعتبارسنجی Callback امضاشده و مدیریت Refund.
- پیاده‌سازی Variant/SKU مستقل برای موجودی سایز/رنگ.
- تکمیل پنل مدیریت و مجوزسنجی همه عملیات آن.
- بررسی واقعی اطلاعات تماس، شبکه‌های اجتماعی و محتوای اعتمادساز Footer توسط مالک برند.
- اجرای تست PHPUnit با افزونه‌های لازم، `npm install`، `npm run build` و تست Playwright روی محیط محلی متصل به دیتابیس.
- ممیزی نفوذ مستقل، بررسی تنظیمات HTTPS/Cookie در Production، CSP متناسب با سرویس‌های خارجی و پایش لاگ‌ها.

## راه‌اندازی نسخه تحویلی

1. PHP `^8.3`، Composer، Node.js و MySQL را نصب کن.
2. در ریشه پروژه اجرا کن:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

3. اطلاعات DB و سرویس پیامک را در `.env` تنظیم کن. در Production مقدار `APP_DEBUG=false` و `APP_ENV=production` باشد.
4. سپس:

```powershell
npm install
npm run build
php artisan migrate
php artisan db:seed --class=RolePermissionSeeder
php artisan serve
```

قبل از Migration روی دیتابیس واقعی Backup بگیر؛ از `migrate:fresh` استفاده نکن. `ProductSeeder` از `catalog.json` داده‌های کاتالوگ از پیش تعریف‌شده را درج می‌کند؛ آن را در Production بدون جایگزینی داده‌ها با کاتالوگ واقعی اجرا نکن. `DatabaseSeeder` نیز همین ProductSeeder را فراخوانی می‌کند. DocumentRoot وب‌سرور را روی `public/` قرار بده.
