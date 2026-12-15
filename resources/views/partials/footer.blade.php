@once
<style>
.site-footer {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    border-top: 1px solid rgb(255 255 255 / 8%);
    background: linear-gradient(
        135deg,
        #263B2D 0%,
        #304838 58%,
        #263B2D 100%
    );
    color: #F1F2EA;
    font-family: "Vazirmatn", Tahoma, Arial, sans-serif;
}

.site-footer::before,
.site-footer::after {
    position: absolute;
    z-index: -1;
    width: 340px;
    height: 340px;
    border: 1px solid rgb(214 210 187 / 10%);
    border-radius: 50%;
    content: "";
    pointer-events: none;
}

.site-footer::before {
    top: -225px;
    right: -80px;
    box-shadow:
        0 0 0 28px rgb(214 210 187 / 3%),
        0 0 0 58px rgb(214 210 187 / 2%);
}

.site-footer::after {
    bottom: -270px;
    left: -100px;
    box-shadow:
        0 0 0 30px rgb(214 210 187 / 3%),
        0 0 0 62px rgb(214 210 187 / 2%);
}

.footer-main {
    width: min(calc(100% - 48px), 1420px);
    margin-inline: auto;
    padding: 52px 0 42px;
}

.footer-grid {
    display: grid;
    grid-template-columns: 1.05fr 1.25fr 1fr 1fr 1fr 1.15fr;
    align-items: start;
    gap: 20px;
    direction: rtl;
}

.footer-section {
    display: flex;
    min-width: 0;
    min-height: 120px;
    flex-direction: column;
    align-items: flex-start;
    padding-inline: 16px;
}

.footer-section:not(:first-child) {
    border-right: 1px solid rgb(214 210 187 / 18%);
}

.section-title {
    margin: 0 0 17px;
    color: #E3E2CF;
    font-size: 11px;
    font-weight: 800;
}

.footer-links {
    display: flex;
    flex-direction: column;
    gap: 11px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.footer-links a,
.contact-link {
    color: #CBD2C6;
    font-size: 10px;
    line-height: 1.8;
    text-decoration: none;
    transition: color .2s ease, transform .2s ease;
}

.footer-links a:hover,
.contact-link:hover {
    transform: translateX(-2px);
    color: #fff;
}

.contact-link + .contact-link {
    margin-top: 8px;
}

.contact-section p.contact-link {
    margin: 8px 0 0;
}

/* Trust badges */

.trust-badges {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    direction: ltr;
}

.icon-slot {
    display: inline-flex;
    flex: 0 0 auto;
    align-items: center;
    justify-content: center;
    border: 1px dashed rgb(214 210 187 / 38%);
    border-radius: 8px;
    background: rgb(255 255 255 / 4%);
    transition: border-color .2s ease, background .2s ease;
}

.icon-slot:hover {
    border-color: #D6D2BB;
    background: rgb(255 255 255 / 8%);
}

.badge-slot {
    width: 38px;
    height: 42px;
}

/* Description and social */

.description-section {
    justify-content: center;
    gap: 7px;
}

.description-line {
    margin: 0;
    color: #DDE1D6;
    font-size: 10px;
    line-height: 1.9;
}

.description-second {
    color: #AEBBAA;
    font-size: 9px;
}

.social-links {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-top: 12px;
    direction: ltr;
}

.social-slot {
    width: 28px;
    height: 28px;
    border-radius: 50%;
}

/* Brand */

.brand-section {
    align-items: center;
    justify-content: center;
    text-align: center;
}

.brand-name {
    color: #F6F5E9;
    font-size: 23px;
    font-weight: 750;
    letter-spacing: .16em;
    line-height: 1.25;
}

.brand-caption {
    margin-top: 5px;
    color: #C4C7AD;
    font-size: 8px;
    letter-spacing: .22em;
}

/* Copyright */

.footer-bottom {
    display: flex;
    width: min(calc(100% - 48px), 1420px);
    min-height: 58px;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-inline: auto;
    border-top: 1px solid rgb(214 210 187 / 22%);
    color: #BFC8B9;
    font-size: 9px;
}

.footer-bottom a {
    color: #E1E3D7;
    text-decoration: none;
    transition: color .2s ease;
}

.footer-bottom a:hover {
    color: #fff;
}

/* Tablet */

@media (max-width: 1100px) {
    .footer-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 28px 8px;
    }

    .footer-section {
        min-height: 112px;
    }

    .footer-section:nth-child(3n + 1) {
        border-right: 0;
    }
}

/* Mobile */

@media (max-width: 680px) {
    .footer-main {
        width: calc(100% - 30px);
        padding: 35px 0 28px;
    }

    .footer-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px 4px;
    }

    .footer-section {
        min-height: 104px;
        padding-inline: 12px;
    }

    .footer-section:not(:first-child) {
        border-right: 1px solid rgb(214 210 187 / 18%);
    }

    .footer-section:nth-child(odd) {
        border-right: 0;
    }

    .section-title {
        margin-bottom: 12px;
        font-size: 10px;
    }

    .footer-links {
        gap: 8px;
    }

    .footer-links a,
    .contact-link {
        font-size: 9px;
    }

    .description-section {
        grid-column: 1 / -1;
        min-height: auto;
        align-items: center;
        padding: 16px 8px 0;
        border-top: 1px solid rgb(214 210 187 / 18%);
        border-right: 0 !important;
        text-align: center;
    }

    .brand-section {
        grid-column: 1 / -1;
        min-height: auto;
        align-items: center;
        padding: 18px 8px 0;
        border-top: 1px solid rgb(214 210 187 / 18%);
        border-right: 0 !important;
    }

    .brand-name {
        font-size: 21px;
    }

    .footer-bottom {
        width: calc(100% - 30px);
        min-height: 55px;
        font-size: 8px;
    }
}

@media (max-width: 360px) {
    .footer-grid {
        gap: 20px 0;
    }

    .footer-section {
        padding-inline: 8px;
    }

    .footer-bottom {
        flex-direction: column;
        align-items: flex-start;
        justify-content: center;
        gap: 4px;
        padding-block: 9px;
    }
}
</style>
@endonce

@php
    $storePhone = (string) \App\Models\StoreSetting::getValue(
        'store.phone',
        '+98 912 854 3630'
    );

    $storePhoneLink = preg_replace('/[^0-9+]/', '', $storePhone)
        ?: '+989128543630';

    $storeAddress = (string) \App\Models\StoreSetting::getValue(
        'store.address',
        'قم، بلوار شهید مفتح، مفتح ۱، محلهٔ بکایی'
    );
@endphp

<footer class="site-footer" id="site-footer">

    <div class="footer-main">
        <div class="footer-grid">

            <section class="footer-section trust-section">
                <h2 class="section-title">نمادهای اعتماد</h2>

                <div class="trust-badges"
                     aria-label="محل قرارگیری نمادهای اعتماد">

                    <span class="icon-slot badge-slot"></span>
                    <span class="icon-slot badge-slot"></span>
                    <span class="icon-slot badge-slot"></span>
                </div>
            </section>

            <section class="footer-section contact-section">
                <h2 class="section-title">اطلاعات تماس</h2>

                <a class="contact-link"
                   href="tel:{{ $storePhoneLink }}">
                    {{ $storePhone }}
                </a>

                <p class="contact-link">
                    {{ $storeAddress }}
                </p>
            </section>

            <section class="footer-section about-section">
                <h2 class="section-title">درباره ما</h2>

                <ul class="footer-links">
                    <li>
                        <a href="{{ route('storefront.home') }}#about">
                            داستان ما
                        </a>
                    </li>

                    <li>
                        <a href="tel:{{ $storePhoneLink }}">
                            تماس با ما
                        </a>
                    </li>

                    <li>
                        <a href="tel:{{ $storePhoneLink }}">
                            همکاری با ما
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('storefront.info', ['slug' => 'shipping']) }}">
                            راهنمای ارسال
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('storefront.info', ['slug' => 'returns']) }}">
                            شرایط مرجوعی
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('storefront.info', ['slug' => 'privacy']) }}">
                            حریم خصوصی
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('storefront.info', ['slug' => 'terms']) }}">
                            قوانین استفاده
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('storefront.info', ['slug' => 'faq']) }}">
                            پرسش‌های متداول
                        </a>
                    </li>
                </ul>
            </section>

            <section class="footer-section categories-section">
                <h2 class="section-title">دسته‌بندی‌ها</h2>

                <ul class="footer-links">
                    <li>
                        <a href="{{ route('storefront.categories.men') }}">
                            مردانه
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('storefront.categories.women') }}">
                            زنانه
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('storefront.categories.kids') }}">
                            بچگانه
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('storefront.categories.bags-shoes') }}">
                            کیف و کفش
                        </a>
                    </li>
                </ul>
            </section>

            <section class="footer-section description-section">
                <p class="description-line">
                    شهباز، همراه شما در مسیر استایل بهتر
                </p>

                <p class="description-line description-second">
                    با کیفیت بالاتر و تنوع بیشتر
                </p>

                <div class="social-links" aria-label="شبکه‌های اجتماعی">
                    <span class="icon-slot social-slot"></span>
                    <span class="icon-slot social-slot"></span>
                </div>
            </section>

            <section class="footer-section brand-section">
                <div class="brand-name">SHAHBAZ</div>
                <div class="brand-caption">FASHION STORE</div>
            </section>

        </div>
    </div>

    <div class="footer-bottom">
        <span>© {{ now()->year }} شهباز. تمامی حقوق محفوظ است.</span>
        <a href="#top">بازگشت به بالا ↑</a>
    </div>

</footer>
