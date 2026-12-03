
@once

<style>
/* SHAHBAZ inline styles: footer. */
@layer components {
.site-footer {
position: relative;
  isolation: isolate;
  width: 100%;
  min-height: var(--footer-height);
  overflow: hidden;
  border-top: 1px solid rgba(250, 250, 247, 0.58);
  background-color: var(--forest);
  background-image: url("{{ asset('assets/images/footer-bg.png') }}");
  
  background-position: center center;
  background-size: 100% 100%;
  background-repeat: no-repeat;
  font-family: "Vazirmatn", Tahoma, Arial, sans-serif;
}
.footer-main {
position: relative;
  z-index: 1;
  height: 171px;
}
.footer-grid {
display: grid;
  grid-template-columns: 14.3fr 18.2fr 13.6fr 13.6fr 22.4fr 17.9fr;
  direction: rtl;
  width: 100%;
  height: 100%;
}
.footer-section {
position: relative;
  display: flex;
  flex-direction: column;
  align-items: center;
  min-width: 0;
  height: 105px;
  margin-top: 26px;
  padding: 0 12px;
  text-align: center;
}
.footer-section:not(:first-child) {
border-right: 1px solid var(--divider);
}
.section-title {
margin: 2px 0 13px;
  color: var(--sand);
  font-size: 12px;
  font-weight: 700;
  line-height: 1.5;
  white-space: nowrap;
}
.footer-links {
display: flex;
  flex-direction: column;
  align-items: center;
  gap: 6px;
  margin: 0;
  padding: 0;
  list-style: none;
}
.footer-links a,
.contact-link {
color: var(--footer-text);
  font-size: 12px;
  line-height: 1.5;
  white-space: nowrap;
  transition: color 180ms ease, opacity 180ms ease;
}
.footer-links a:hover,
.contact-link:hover {
color: var(--paper);
  opacity: 0.78;
}
.contact-section .section-title {
margin-bottom: 17px;
}
.contact-link+.contact-link {
margin-top: 7px;
}
.trust-section .section-title {
margin-bottom: 16px;
}
.trust-badges {
display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  direction: ltr;
}
.icon-slot {
display: inline-flex;
  flex: 0 0 auto;
  align-items: center;
  justify-content: center;
  border: 1px dashed var(--slot-border);
  border-radius: 5px;
  background: rgba(250, 250, 247, 0.045);
  transition: background-color 180ms ease, border-color 180ms ease;
}
.icon-slot:hover {
border-color: var(--sand);
  background: rgba(250, 250, 247, 0.09);
}
.badge-slot {
width: 35px;
  height: 40px;
}
.description-section {
padding-top: 8px;
}
.social-links {
display: flex;
  flex-direction: row;
  align-items: center;
  justify-content: center;
  gap: 19px;
  margin-top: 17px;
  direction: ltr;
}
.social-slot {
width: 25px;
  height: 25px;
  border-color: rgba(183, 165, 138, 0.36);
  border-radius: 50%;
  background: transparent;
}
.brand-section {
padding-top: 0;
}
.brand-name {
color: var(--paper);
  font-family: "Vazirmatn", sans-serif;
  font-size: 22px;
  font-weight: 600;
  letter-spacing: 3px;
  line-height: 1.15;
}
.brand-caption {
margin-top: 3px;
  color: var(--sand);
  font-family: "Vazirmatn", sans-serif;
  font-size: 9px;
  letter-spacing: 2.2px;
  line-height: 1.2;
}
.copyright {
position: relative;
  z-index: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 59px;
  margin: 0 24.5%;
  border-top: 1px solid rgba(183, 165, 138, 0.7);
  text-align: center;
}
.copyright p {
margin: 0;
  color: var(--footer-muted);
  font-size: 10px;
  line-height: 1.7;
}
@media (min-width: 1500px) {
.footer-section {
padding-right: 18px;
    padding-left: 18px;
}
.section-title,
.footer-links a,
.contact-link {
font-size: 13px;
}
}
@media (max-width: 900px) {
.site-footer {
background-size: auto 100%;
    background-position: center bottom;
}
.footer-main {
height: auto;
    padding: 18px 18px 20px;
}
.footer-grid {
grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px 0;
}
.footer-section {
height: auto;
    min-height: 112px;
    margin-top: 0;
    padding: 4px 10px 8px;
}
.footer-section:not(:first-child) {
border-right: 0;
}
.footer-section:nth-child(3n + 2),
.footer-section:nth-child(3n + 3) {
border-right: 1px solid var(--divider);
}
.description-section {
padding-top: 4px;
}
.copyright {
min-height: 52px;
    margin: 0 8%;
}
}
@media (max-width: 560px) {
.footer-main {
padding: 22px 12px 18px;
}
.footer-grid {
grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px 0;
}
.footer-section {
min-height: 112px;
    padding-right: 6px;
    padding-left: 6px;
}
.footer-section:nth-child(3n + 2),
.footer-section:nth-child(3n + 3) {
border-right: 0;
}
.footer-section:nth-child(even) {
border-right: 1px solid var(--divider);
}
.section-title {
font-size: 11px;
}
.footer-links a,
.contact-link {
font-size: 11px;
}
.trust-badges {
gap: 6px;
}
.badge-slot {
width: 30px;
    height: 36px;
}
.brand-name {
font-size: 19px;
}
.copyright {
margin: 0 5%;
}
.copyright p {
font-size: 9px;
}
}


@media (max-width: 1120px) {
.footer-main {
gap: 30px;
}
}
@media (max-width: 900px) {
.footer-main {
grid-template-columns: 1.2fr 1fr 1fr;
}
.footer-contact-column {
grid-column: 2 / -1;
}
}
@media (max-width: 680px) {
.footer-main {
grid-template-columns: 1fr 1fr;
    gap: 28px 18px;
    padding-top: 46px;
    padding-bottom: 38px;
}
.footer-brand-column {
grid-column: 1 / -1;
}
.footer-contact-column {
grid-column: 1 / -1;
}
.footer-link-column h2,
.footer-contact-column h2 {
margin-bottom: 10px;
    font-size: 11px;
}
.footer-link-column a,
.footer-contact-column>p {
font-size: 9px;
}
.footer-bottom-inner {
align-items: flex-start;
    flex-direction: column;
    justify-content: center;
    gap: 2px;
    min-height: 53px;
    padding-block: 9px;
    font-size: 8px;
}
}
}
</style>
@endonce
<footer class="site-footer" id="site-footer">
    <div class="footer-main"><div class="footer-grid">
        <section class="footer-section trust-section"><h2 class="section-title">نمادهای اعتماد</h2><div class="trust-badges" aria-label="محل قرارگیری نمادهای اعتماد"><span class="icon-slot badge-slot"></span><span class="icon-slot badge-slot"></span><span class="icon-slot badge-slot"></span></div></section>
        <section class="footer-section contact-section"><h2 class="section-title">اطلاعات تماس</h2><a class="contact-link" href="mailto:info@shahbaz.com">info@shahbaz.com</a><a class="contact-link" href="tel:02112345678">021-12345678</a></section>
        <section class="footer-section about-section"><h2 class="section-title">درباره ما</h2><ul class="footer-links"><li><a href="{{ route('storefront.home') }}#about">داستان ما</a></li><li><a href="mailto:info@shahbaz.com">تماس با ما</a></li><li><a href="mailto:info@shahbaz.com?subject=Cooperation">همکاری با ما</a></li></ul></section>
        <section class="footer-section categories-section"><h2 class="section-title">دسته‌بندی‌ها</h2><ul class="footer-links"><li><a href="{{ route('storefront.categories.men') }}">مردانه</a></li><li><a href="{{ route('storefront.categories.women') }}">زنانه</a></li><li><a href="{{ route('storefront.categories.kids') }}">بچگانه</a></li><li><a href="{{ route('storefront.categories.bags-shoes') }}">کیف و کفش</a></li></ul></section>
        <section class="footer-section description-section"><p class="description-line">شهباز، همراه شما در مسیر استایل بهتر</p><p class="description-line description-second">با کیفیت بالاتر و تنوع بیشتر</p><div class="social-links" aria-label="شبکه‌های اجتماعی"><span class="icon-slot social-slot"></span><span class="icon-slot social-slot"></span></div></section>
        <section class="footer-section brand-section"><div class="brand-name">SHAHBAZ</div><div class="brand-caption">FASHION STORE</div></section>
    </div></div>
    <div class="footer-bottom"><span>© {{ now()->year }} شهباز. تمامی حقوق محفوظ است.</span><a href="#top">بازگشت به بالا ↑</a></div>
</footer>
