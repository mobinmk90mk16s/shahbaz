
@once

<style>
/* SHAHBAZ inline styles: header, mobile menu and live search. */
@layer components {
.announcement-bar {
display: flex;
  align-items: center;
  justify-content: center;
  gap: 16px;
  min-height: 34px;
  padding: 4px 16px;
  background: var(--espresso);
  color: #FAFAF7;
  font-size: 10px;
  letter-spacing: .015em;
}
.announcement-bar i {
width: 3px;
  height: 3px;
  border-radius: 50%;
  background: var(--muted-gold);
}
.site-header {
position: sticky;
  z-index: 80;
  top: 0;
  border-bottom: 1px solid rgb(232 232 225 / 80%);
  background: rgb(250 250 247 / 96%);
  backdrop-filter: blur(16px);
}
.header-inner {
display: flex;
  align-items: center;
  gap: clamp(18px, 2.7vw, 38px);
  min-height: 84px;
}
.brand-mark {
display: grid;
  width: 42px;
  height: 42px;
  place-items: center;
  color: var(--terracotta);
}
.brand-mark svg {
width: 100%;
  height: 100%;
}
.brand-copy {
display: flex;
  flex-direction: column;
  align-items: flex-start;
  line-height: 1.2;
}
.brand-copy strong {
font-size: 25px;
  font-weight: 800;
  letter-spacing: -.07em;
}
.brand-copy small {
margin-top: 4px;
  color: var(--muted);
  font-size: 9px;
  font-weight: 400;
}
.main-nav {
display: flex;
  flex: 1 1 auto;
  align-items: center;
  justify-content: center;
  gap: clamp(14px, 2.1vw, 31px);
  min-width: 0;
  white-space: nowrap;
}
.nav-link {
position: relative;
  display: inline-flex;
  align-items: center;
  min-height: 42px;
  color: #6F746D;
  font-size: 12px;
  font-weight: 500;
  transition: color var(--ease);
}
.nav-link::after {
position: absolute;
  right: 0;
  bottom: 1px;
  left: 0;
  height: 1px;
  background: var(--terracotta);
  content: "";
  transform: scaleX(0);
  transform-origin: right;
  transition: transform var(--ease);
}
.nav-link:hover,
.nav-link.is-active {
color: var(--espresso);
}
.nav-link:hover::after,
.nav-link.is-active::after {
transform: scaleX(1);
}
.header-tools {
display: flex;
  flex: 0 0 auto;
  align-items: center;
  gap: clamp(10px, 1.4vw, 19px);
}
.search-form {
position: relative;
  display: flex;
  align-items: center;
  width: clamp(155px, 16vw, 215px);
  height: 41px;
  border: 1px solid #E5E5DE;
  border-radius: 999px;
  background: var(--white);
  transition: border-color var(--ease), box-shadow var(--ease);
}
.search-form:focus-within {
border-color: var(--muted-gold);
  box-shadow: 0 0 0 3px rgb(183 165 138 / 12%);
}
.search-form input {
width: 100%;
  min-width: 0;
  height: 100%;
  padding: 0 14px 1px 42px;
  border: 0;
  outline: 0;
  border-radius: inherit;
  background: transparent;
  color: var(--text);
  font-size: 10px;
}
.search-form input::placeholder {
color: #858585;
}
.search-form button {
position: absolute;
  top: 2px;
  left: 3px;
  display: grid;
  width: 35px;
  height: 35px;
  padding: 8px;
  place-items: center;
  border: 0;
  border-radius: 50%;
  background: transparent;
  color: var(--espresso);
  cursor: pointer;
}
.header-action {
display: inline-flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 2px;
  min-width: 46px;
  padding: 0;
  border: 0;
  background: transparent;
  color: #6F746D;
  font-size: 9px;
  cursor: pointer;
  white-space: nowrap;
  transition: color var(--ease);
}
.header-action:hover {
color: var(--terracotta);
}
.header-action>.icon {
width: 20px;
  height: 20px;
}
.site-header .header-inner>.mobile-menu-trigger,
.site-header .header-inner>.mobile-cart-trigger {
display: none;
}


.brand-mark-slot {
width: 76px;
  height: 53px;
  margin: -1px auto 0;
}
@media (max-width: 900px) {
.brand-mark-slot {
height: 43px;
}
}


.drawer-overlay {
position: fixed;
  z-index: 180;
  inset: 0;
  background: rgb(36 36 36 / 48%);
  opacity: 0;
  transition: opacity 240ms ease;
}


.drawer-overlay.is-visible {
opacity: 1;
}
.side-drawer {
position: fixed;
  z-index: 190;
  top: 0;
  right: 0;
  display: flex;
  flex-direction: column;
  width: min(440px, 92vw);
  height: 100dvh;
  background: var(--ivory);
  box-shadow: -18px 0 50px rgb(36 36 36 / 12%);
  transform: translateX(105%);
  transition: transform 280ms cubic-bezier(.2, .7, .2, 1);
}
.side-drawer.is-open {
transform: translateX(0);
}
.drawer-header {
display: flex;
  flex: 0 0 auto;
  align-items: center;
  justify-content: space-between;
  min-height: 91px;
  padding: 17px 23px;
  border-bottom: 1px solid var(--line);
}
.drawer-eyebrow {
color: var(--terracotta);
  font-size: 9px;
}
.drawer-header h2 {
margin: 2px 0 0;
  color: var(--espresso);
  font-size: 18px;
  font-weight: 600;
}
.drawer-header h2 small {
color: var(--muted);
  font-size: 11px;
  font-weight: 400;
}
.drawer-body {
flex: 1 1 auto;
  overflow-y: auto;
  padding: 18px 20px;
  overscroll-behavior: contain;
}
.drawer-product-row {
display: grid;
  grid-template-columns: 78px minmax(0, 1fr) 27px;
  align-items: start;
  gap: 12px;
  padding-bottom: 13px;
  border-bottom: 1px solid var(--line);
}
.drawer-product-image {
display: block;
  width: 78px;
  height: 91px;
  overflow: hidden;
  background: var(--surface-strong);
}
.drawer-product-image img {
width: 100%;
  height: 100%;
  object-fit: cover;
}
.drawer-product-info {
min-width: 0;
}
.drawer-product-info h3 {
margin: 0 0 5px;
  color: var(--espresso);
  font-size: 11px;
  font-weight: 600;
}
.drawer-product-info>strong {
display: block;
  color: var(--terracotta);
  font-size: 10px;
}
.drawer-product-info .quantity-control {
margin-top: 7px;
}
.drawer-footer {
flex: 0 0 auto;
  padding: 17px 22px calc(18px + env(safe-area-inset-bottom));
  border-top: 1px solid var(--line);
  background: #F2F2ED;
}
.drawer-footer[hidden] {
display: none !important;
}
.drawer-footer p {
margin: 5px 0 13px;
  color: #858585;
  font-size: 9px;
}
.drawer-footer small {
display: block;
  margin-top: 8px;
  color: #858585;
  font-size: 8px;
  text-align: center;
}
.mobile-menu-overlay {
position: fixed;
  z-index: 130;
  inset: 0;
  background: rgb(36 36 36 / 45%);
  opacity: 0;
  transition: opacity 240ms ease;
}


.mobile-menu-overlay.is-visible {
opacity: 1;
}
.mobile-menu {
position: fixed;
  z-index: 140;
  top: 0;
  right: 0;
  display: flex;
  flex-direction: column;
  width: min(360px, 88vw);
  height: 100dvh;
  padding: 18px 20px;
  background: var(--ivory);
  box-shadow: -12px 0 40px rgb(36 36 36 / 12%);
  transform: translateX(105%);
  transition: transform 270ms ease;
}
.mobile-menu.is-open {
transform: translateX(0);
}
.mobile-menu-head {
display: flex;
  align-items: center;
  justify-content: space-between;
  padding-bottom: 17px;
  border-bottom: 1px solid var(--line);
}
.mobile-nav-links {
display: flex;
  flex-direction: column;
  padding-top: 14px;
}
.mobile-nav-links a {
display: flex;
  align-items: center;
  justify-content: space-between;
  min-height: 52px;
  border-bottom: 1px solid #F2F2ED;
  color: var(--espresso);
  font-size: 12px;
}
.mobile-nav-links a .icon {
width: 17px;
  height: 17px;
  color: var(--terracotta);
}
.mobile-menu-note {
margin-top: auto;
  padding-top: 20px;
  color: #858585;
  font-size: 10px;
}


@media (max-width: 1120px) {
.header-inner {
gap: 18px;
}
.main-nav {
gap: 15px;
}
.search-form {
width: 165px;
}
.header-tools {
gap: 9px;
}
.header-action {
min-width: 40px;
}
}
@media (max-width: 900px) {
.main-nav {
gap: 11px;
}
.nav-link {
font-size: 10px;
}
.search-form {
width: 135px;
}
.header-action {
min-width: 34px;
    font-size: 8px;
}
.header-action>.icon {
width: 18px;
    height: 18px;
}
.brand-copy strong {
font-size: 22px;
}
.brand-mark {
width: 36px;
    height: 36px;
}
}
@media (max-width: 680px) {
.announcement-bar {
min-height: 29px;
    gap: 9px;
    font-size: 8px;
}
.header-inner {
min-height: 65px;
    gap: 9px;
}
.site-header .header-inner>.mobile-menu-trigger,
.site-header .header-inner>.mobile-cart-trigger {
display: grid;
    flex: 0 0 auto;
}
.mobile-menu-trigger {
width: 34px;
    height: 34px;
}
.brand-mark {
width: 34px;
    height: 34px;
}
.brand-copy strong {
font-size: 21px;
}
.brand-copy small {
font-size: 7px;
}
.main-nav,
.header-tools {
display: none;
}
.header-inner {
justify-content: space-between;
}
.mobile-cart-trigger {
position: relative;
    width: 38px;
    height: 38px;
}
.mobile-cart-trigger .cart-count {
top: 0;
    left: 0;
}
.side-drawer {
width: 100%;
}
.drawer-header {
min-height: 77px;
    padding: 12px 17px;
}
.drawer-body {
padding: 15px 15px;
}
.drawer-footer {
padding: 14px 16px calc(14px + env(safe-area-inset-bottom));
}
}
@media (max-width: 370px) {
.brand-copy strong {
font-size: 19px;
}
}


.site-header,
.announcement-bar {
will-change: opacity, transform;
  animation: shahbaz-header-arrive .48s cubic-bezier(.22, .68, 0, 1) both;
}
.site-header {
animation-delay: 35ms;
}
.announcement-bar {
animation-delay: 0ms;
}
@keyframes shahbaz-header-arrive {
  from {
    opacity: 0;
    transform: translateY(-9px);
  }

  to {
    opacity: 1;
    transform: translateY(0);
  }
}
body.page-leaving .site-header,
body.page-leaving .announcement-bar {
opacity: .72;
  transition: opacity 150ms ease;
}
.drawer-product-row {
transition: box-shadow .28s ease, border-color .28s ease, background-color .28s ease;
}
.header-action:active {
transform: scale(.97);
}
@media (prefers-reduced-motion: reduce) {
.site-header,
.announcement-bar {
animation: none !important;
}
}


body.search-open #site-shell,
body.search-open #page-main,
body.search-open #site-footer-mount {
filter: blur(8px);
  transform: translateZ(0);
  transition: filter .2s ease;
  pointer-events: none;
  user-select: none;
}
.search-glass {
position: fixed;
  z-index: 1000;
  inset: 0;
  display: grid;
  place-items: start center;
  overflow-y: auto;
  padding: clamp(50px, 9vh, 105px) 20px 40px;
  background: rgb(250 250 247 / 58%);
  -webkit-backdrop-filter: blur(12px) saturate(115%);
  backdrop-filter: blur(12px) saturate(115%);
  animation: search-glass-in .2s ease both;
}
.search-glass[hidden] {
display: none;
}
.search-glass.is-closing {
opacity: 0;
  transition: opacity .18s ease;
  animation: none;
}
.search-glass-panel {
width: min(760px, 100%);
  overflow: hidden;
  border: 1px solid rgb(255 255 255 / 82%);
  border-radius: 22px;
  background: rgb(255 255 255 / 94%);
  box-shadow: 0 28px 90px rgb(36 36 36 / 16%);
  animation: search-panel-in .34s cubic-bezier(.2, .7, .2, 1) both;
}
.search-glass-head {
display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 20px;
  padding: 23px 27px 17px;
}
.search-glass-head .eyebrow {
color: var(--olive);
  font-size: 9px;
}
.search-glass-head h2 {
margin: 3px 0 0;
  color: var(--espresso);
  font-size: 24px;
  font-weight: 550;
}
.search-glass-head .icon-button {
width: 38px;
  height: 38px;
  border: 1px solid var(--line);
  border-radius: 50%;
  background: var(--ivory);
  color: var(--espresso);
  font-size: 23px;
}
.search-glass-form {
display: flex;
  align-items: center;
  gap: 12px;
  min-height: 61px;
  margin: 0 27px;
  padding: 0 17px;
  border: 1px solid #D8D9D0;
  border-radius: 13px;
  background: #FAFAF7;
  transition: border-color .2s ease, box-shadow .2s ease;
}
.search-glass-form:focus-within {
border-color: var(--olive);
  box-shadow: 0 0 0 4px rgb(53 70 56 / 8%);
}
.search-glass-icon {
color: var(--olive);
  font-family: Georgia, serif;
  font-size: 32px;
  line-height: 1;
}
.search-glass-form input {
flex: 1;
  width: 0;
  min-width: 0;
  height: 50px;
  border: 0;
  outline: 0;
  background: transparent;
  color: var(--espresso);
  font-size: 12px;
}
.search-glass-form input::placeholder {
color: #999B92;
}
.search-glass-form button {
flex: 0 0 auto;
  padding: 8px 12px;
  border: 0;
  background: transparent;
  color: var(--olive);
  font-size: 9px;
  cursor: pointer;
}
.search-live-meta {
display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  padding: 22px 28px 10px;
  color: #96988F;
  font-size: 9px;
}
.search-live-meta span:first-child {
color: var(--espresso);
  font-weight: 600;
}
.search-live-results {
display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 8px;
  padding: 0 27px 22px;
}
.search-live-item {
display: grid;
  grid-template-columns: 58px minmax(0, 1fr) 18px;
  align-items: center;
  gap: 11px;
  min-width: 0;
  padding: 8px;
  border: 1px solid #EFEEE8;
  border-radius: 12px;
  background: white;
  transition: border-color .2s ease, transform .2s ease, box-shadow .2s ease;
}
.search-live-item:hover {
transform: translateY(-2px);
  border-color: #C7C9BD;
  box-shadow: 0 8px 22px rgb(36 36 36 / 6%);
}
.search-live-thumb {
width: 58px;
  height: 68px;
  overflow: hidden;
  background: var(--surface);
}
.search-live-thumb img {
width: 100%;
  height: 100%;
  object-fit: cover;
}
.search-live-info {
display: flex;
  flex-direction: column;
  min-width: 0;
  gap: 2px;
}
.search-live-info small {
overflow: hidden;
  color: #92948B;
  font-size: 8px;
  text-overflow: ellipsis;
  white-space: nowrap;
}
.search-live-info strong {
overflow: hidden;
  color: var(--espresso);
  font-size: 10px;
  font-weight: 600;
  text-overflow: ellipsis;
  white-space: nowrap;
}
.search-live-info>span {
color: var(--olive);
  font-size: 9px;
}
.search-live-arrow {
color: #A8A99E;
  font-size: 17px;
}
.search-live-more {
grid-column: 1 / -1;
  padding: 12px 5px 3px;
  color: var(--olive);
  font-size: 10px;
  text-align: center;
}
.search-live-empty {
grid-column: 1 / -1;
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 24px 12px 28px;
  color: var(--muted);
  text-align: center;
}
.search-live-empty>span {
display: grid;
  width: 43px;
  height: 43px;
  margin-bottom: 10px;
  place-items: center;
  border: 1px solid var(--line);
  border-radius: 50%;
  color: var(--olive);
  font-size: 27px;
}
.search-live-empty strong {
color: var(--espresso);
  font-size: 12px;
}
.search-live-empty p {
margin: 4px 0 0;
  font-size: 9px;
}
.search-glass-foot {
display: flex;
  justify-content: space-between;
  gap: 10px;
  padding: 12px 27px 16px;
  border-top: 1px solid #F0F0EB;
  color: #9A9B93;
  font-size: 8px;
}
.search-glass-foot kbd {
padding: 1px 7px;
  border: 1px solid #E5E5DE;
  border-radius: 4px;
  background: #FAFAF7;
  font-family: var(--font);
}


@media (max-width: 680px) {
body.search-open #site-shell,
body.search-open #page-main,
body.search-open #site-footer-mount {
filter: blur(6px);
}
.search-glass {
align-items: start;
    padding: 18px 10px calc(18px + env(safe-area-inset-bottom));
}
.search-glass-panel {
margin-top: 4vh;
    border-radius: 17px;
}
.search-glass-head {
padding: 17px 16px 13px;
}
.search-glass-head h2 {
font-size: 19px;
}
.search-glass-form {
min-height: 54px;
    margin-inline: 15px;
    padding-inline: 11px;
}
.search-glass-form input {
font-size: 10px;
}
.search-glass-form button {
display: none;
}
.search-live-meta {
padding: 17px 16px 9px;
    font-size: 8px;
}
.search-live-results {
grid-template-columns: 1fr;
    gap: 7px;
    padding: 0 14px 15px;
}
.search-live-item {
grid-template-columns: 52px minmax(0, 1fr) 17px;
}
.search-live-thumb {
width: 52px;
    height: 61px;
}
.search-live-info strong {
font-size: 9px;
}
.search-glass-foot {
padding: 10px 16px 13px;
    font-size: 7px;
}
}
@media (prefers-reduced-motion: reduce) {
.search-glass,
.search-glass-panel {
animation: none !important;
    transition: none !important;
}
}
}
</style>
@endonce
<div class="announcement-bar"><span>انتخاب‌های خوش‌سلیقه، برای هر روز</span><i></i><span>به دنیای شهباز خوش آمدی</span></div>
<header class="site-header" id="top">
    <div class="header-inner container">
        <button class="icon-button mobile-menu-trigger" type="button" data-mobile-menu-open aria-controls="mobile-menu" aria-expanded="false" aria-label="باز کردن منو"><x-icon name="menu" /></button>
        <a class="brand" href="{{ route('storefront.home') }}" aria-label="صفحه اصلی شهباز">
            <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 44 44" fill="none"><path d="M7 29.5C13.3 28.7 18.7 24.6 23.1 17.2C25.1 13.8 28.4 10.9 33.4 9.2C32.8 14.5 30.5 19.1 26.5 22.9C22.1 27.1 15.9 29.5 7 29.5Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.2 34.2C17.4 33.8 24.6 31.3 30.2 26.6C33.2 24.1 35.4 21 37 17.4M7 29.5l3.2 4.7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
            <span class="brand-copy"><strong>شهباز</strong><small>انتخابی برای سبک تو</small></span>
        </a>
        <nav class="main-nav" aria-label="منوی اصلی">
            <a class="nav-link @if(request()->routeIs('storefront.home')) is-active @endif" href="{{ route('storefront.home') }}">خانه</a>
            <a class="nav-link @if(request()->routeIs('storefront.categories.men')) is-active @endif" href="{{ route('storefront.categories.men') }}">مردانه</a>
            <a class="nav-link @if(request()->routeIs('storefront.categories.women')) is-active @endif" href="{{ route('storefront.categories.women') }}">زنانه</a>
            <a class="nav-link @if(request()->routeIs('storefront.categories.kids')) is-active @endif" href="{{ route('storefront.categories.kids') }}">بچگانه</a>
            <a class="nav-link @if(request()->routeIs('storefront.categories.bags-shoes')) is-active @endif" href="{{ route('storefront.categories.bags-shoes') }}">کیف و کفش</a>
        </nav>
        <div class="header-tools">
            <form id="search-form" class="search-form" action="{{ route('storefront.search') }}" method="GET" role="search">
                <label class="visually-hidden" for="site-search">جست‌وجوی محصولات</label>
                <input id="site-search" name="q" type="search" value="{{ request('q') }}" placeholder="جست‌وجو در شهباز..." autocomplete="off">
                <button type="submit" aria-label="جست‌وجو"><x-icon name="search" /></button>
            </form>
            <a class="header-action" href="{{ route('wishlist.index') }}" aria-label="علاقه‌مندی‌ها"><span class="action-icon-wrap"><x-icon name="heart" /><b class="tiny-count">{{ $wishlistCount ?? 0 }}</b></span><span>علاقه‌مندی‌ها</span></a>
            <a class="header-action" href="{{ route('account.index') }}" aria-label="حساب کاربری"><x-icon name="user" /><span>حساب کاربری</span></a>
            <a class="header-action" href="{{ route('cart.index') }}" aria-label="سبد خرید"><span class="action-icon-wrap"><x-icon name="bag" /><b class="cart-count">{{ $cartCount ?? 0 }}</b></span><span>سبد خرید</span></a>
        </div>
        <a class="icon-button mobile-cart-trigger" href="{{ route('cart.index') }}" aria-label="سبد خرید"><x-icon name="bag" /><b class="cart-count">{{ $cartCount ?? 0 }}</b></a>
    </div>
</header>
<div class="mobile-menu-overlay" data-mobile-menu-close hidden></div>
<aside class="mobile-menu" data-mobile-menu aria-hidden="true" aria-label="منوی موبایل">
    <div class="mobile-menu-head"><a class="brand" href="{{ route('storefront.home') }}"><span class="brand-copy"><strong>شهباز</strong><small>انتخابی برای سبک تو</small></span></a><button class="icon-button" data-mobile-menu-close type="button" aria-label="بستن منو"><x-icon name="close" /></button></div>
    <nav class="mobile-nav-links">
        <a href="{{ route('storefront.home') }}">خانه <x-icon name="arrow" /></a>
        <a href="{{ route('storefront.categories.men') }}">مردانه <x-icon name="arrow" /></a>
        <a href="{{ route('storefront.categories.women') }}">زنانه <x-icon name="arrow" /></a>
        <a href="{{ route('storefront.categories.kids') }}">بچگانه <x-icon name="arrow" /></a>
        <a href="{{ route('storefront.categories.bags-shoes') }}">کیف و کفش <x-icon name="arrow" /></a>
        <a href="{{ route('account.index') }}">حساب کاربری <x-icon name="user" /></a>
        <a href="{{ route('wishlist.index') }}">علاقه‌مندی‌ها <x-icon name="heart" /></a>
    </nav>
    <p class="mobile-menu-note">سادگی، کیفیت و انتخاب آگاهانه</p>
</aside>


@once
    @push('scripts')
        <script>
/* Accessible mobile navigation with inert state, focus return and keyboard trapping. */
(() => {
  'use strict';

  const menu = document.querySelector('[data-mobile-menu]');
  const overlay = document.querySelector('.mobile-menu-overlay');
  const openButton = document.querySelector('[data-mobile-menu-open]');
  const closeButtons = document.querySelectorAll('[data-mobile-menu-close]');
  if (!menu || !overlay || !openButton) return;

  let isOpen = false;

  const getFocusable = () => [...menu.querySelectorAll(
    'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
  )].filter((element) => !element.hidden && element.getAttribute('aria-hidden') !== 'true');

  const setMenu = (active) => {
    isOpen = Boolean(active);
    menu.classList.toggle('is-open', isOpen);
    overlay.classList.toggle('is-visible', isOpen);
    overlay.hidden = !isOpen;
    overlay.setAttribute('aria-hidden', String(!isOpen));
    menu.setAttribute('aria-hidden', String(!isOpen));
    menu.inert = !isOpen;
    openButton.setAttribute('aria-expanded', String(isOpen));
    document.body.classList.toggle('mobile-menu-open', isOpen);

    if (isOpen) {
      window.requestAnimationFrame(() => getFocusable()[0]?.focus({ preventScroll: true }));
    } else {
      openButton.focus({ preventScroll: true });
    }
  };

  openButton.addEventListener('click', () => setMenu(true));
  closeButtons.forEach((button) => button.addEventListener('click', () => setMenu(false)));
  menu.querySelectorAll('a[href]').forEach((link) => link.addEventListener('click', () => setMenu(false)));

  document.addEventListener('keydown', (event) => {
    if (!isOpen) return;
    if (event.key === 'Escape') {
      event.preventDefault();
      setMenu(false);
      return;
    }
    if (event.key !== 'Tab') return;

    const focusable = getFocusable();
    if (!focusable.length) {
      event.preventDefault();
      menu.focus();
      return;
    }

    const first = focusable[0];
    const last = focusable[focusable.length - 1];
    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  });
})();
        </script>
        <script>
/* Live product discovery backed by the Laravel catalog endpoint. */
(() => {
  'use strict';
  const headerForm = document.querySelector('#search-form');
  const headerInput = document.querySelector('#site-search');
  const mount = document.querySelector('#site-overlays');
  const endpoint = document.body.dataset.searchSuggestUrl;
  if (!headerForm || !headerInput || !mount || !endpoint) return;

  const escapeHtml = (value = '') => String(value).replace(/[&<>"']/g, (char) => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' })[char]);
  const money = new Intl.NumberFormat('fa-IR');
  const overlay = document.createElement('div');
  overlay.className = 'search-glass';
  overlay.hidden = true;
  overlay.innerHTML = `
    <section class="search-glass-panel" role="dialog" aria-modal="true" aria-labelledby="live-search-title">
      <div class="search-glass-head"><div><span class="eyebrow">جست‌وجوی هوشمند شهباز</span><h2 id="live-search-title">چی توی ذهنته؟</h2></div><button class="icon-button" type="button" data-search-close aria-label="بستن جست‌وجو">×</button></div>
      <form class="search-glass-form" method="GET" action="${escapeHtml(headerForm.action)}" role="search"><span class="search-glass-icon" aria-hidden="true">⌕</span><input name="q" type="search" autocomplete="off" placeholder="نام محصول، رنگ یا دسته‌بندی را بنویس..." aria-label="جست‌وجو در تمام محصولات"><button type="submit">مشاهده همه نتایج</button></form>
      <div class="search-live-meta"><span data-search-caption>محصولات پیشنهادی</span><span>جست‌وجو در تمام محصولات شهباز</span></div>
      <div class="search-live-results" data-search-results aria-live="polite"></div>
      <div class="search-glass-foot"><span>برای جست‌وجوی سریع، نام محصول یا بخشی از آن را وارد کن.</span><kbd>ESC</kbd></div>
    </section>`;
  mount.append(overlay);

  const overlayInput = overlay.querySelector('input[name="q"]');
  const results = overlay.querySelector('[data-search-results]');
  const caption = overlay.querySelector('[data-search-caption]');
  let active = false;
  let debounceTimer = null;
  let controller = null;
  let requestSequence = 0;
  let preventReopen = false;

  const renderResults = (items) => {
    if (!items.length) {
      results.innerHTML = '<div class="search-live-empty"><span>⌕</span><strong>چیزی با این عبارت پیدا نکردیم.</strong><p>املای کلمه را بررسی کن یا عبارت ساده‌تری بنویس.</p></div>';
      return;
    }
    results.innerHTML = items.map((item) => `
      <a class="search-live-item" href="${escapeHtml(item.url)}">
        <span class="search-live-thumb"><img src="${escapeHtml(item.image)}" alt="" loading="lazy"></span>
        <span class="search-live-info"><small>${escapeHtml(item.category)}</small><strong>${escapeHtml(item.name)}</strong><span>${money.format(Number(item.price) || 0)} تومان</span></span>
        <span class="search-live-arrow" aria-hidden="true">←</span>
      </a>`).join('');
  };

  const fetchResults = async (raw) => {
    const query = raw.trim();
    const sequence = ++requestSequence;
    controller?.abort();
    controller = new AbortController();
    const url = new URL(endpoint, window.location.origin);
    if (query) url.searchParams.set('q', query);
    try {
      const response = await fetch(url, { headers: { Accept: 'application/json' }, credentials: 'same-origin', signal: controller.signal });
      if (!response.ok) throw new Error(`Search request failed (${response.status})`);
      const payload = await response.json();
      if (sequence !== requestSequence) return;
      const items = Array.isArray(payload.items) ? payload.items : [];
      caption.textContent = query ? `${money.format(payload.total || items.length)} نتیجه برای «${query}»` : 'محصولات پیشنهادی';
      renderResults(items);
    } catch (error) {
      if (sequence !== requestSequence || error?.name === 'AbortError') return;
      caption.textContent = 'جست‌وجو موقتاً در دسترس نیست';
      results.textContent = 'برای دیدن نتایج، جست‌وجو را در صفحه نتایج ادامه بده.';
    }
  };

  const scheduleSearch = (value) => {
    window.clearTimeout(debounceTimer);
    debounceTimer = window.setTimeout(() => fetchResults(value), 220);
  };
  const open = (value = '') => {
    if (active) return;
    active = true;
    overlay.hidden = false;
    overlay.classList.remove('is-closing');
    document.body.classList.add('search-open', 'lock-scroll');
    overlayInput.value = value || headerInput.value || '';
    fetchResults(overlayInput.value);
    window.requestAnimationFrame(() => overlayInput.focus({ preventScroll: true }));
  };
  const close = (restoreFocus = false) => {
    if (!active) return;
    active = false;
    controller?.abort();
    overlay.classList.add('is-closing');
    document.body.classList.remove('search-open', 'lock-scroll');
    window.setTimeout(() => { if (!active) { overlay.hidden = true; overlay.classList.remove('is-closing'); } }, 180);
    if (restoreFocus) {
      preventReopen = true;
      headerInput.focus({ preventScroll: true });
      window.requestAnimationFrame(() => { preventReopen = false; });
    }
  };

  headerInput.addEventListener('focus', () => { if (!preventReopen) open(headerInput.value); });
  headerInput.addEventListener('click', () => open(headerInput.value));
  overlayInput.addEventListener('input', () => { headerInput.value = overlayInput.value; scheduleSearch(overlayInput.value); });
  overlay.addEventListener('click', (event) => {
    if (event.target === overlay || event.target.closest('[data-search-close]')) close(true);
  });
  overlay.querySelector('form').addEventListener('submit', (event) => {
    event.preventDefault();
    const query = overlayInput.value.trim();
    window.location.assign(`${headerForm.action}?q=${encodeURIComponent(query)}`);
  });
  headerForm.addEventListener('submit', (event) => {
    event.preventDefault();
    const query = headerInput.value.trim();
    window.location.assign(`${headerForm.action}?q=${encodeURIComponent(query)}`);
  });
  document.addEventListener('keydown', (event) => {
    if (!active) return;
    if (event.key === 'Escape') {
      event.stopPropagation();
      close(true);
      return;
    }
    if (event.key !== 'Tab') return;

    const focusable = [...overlay.querySelectorAll('button:not([disabled]), input:not([disabled]), a[href], [tabindex]:not([tabindex="-1"])')]
      .filter((element) => !element.hidden);
    if (!focusable.length) return;
    const first = focusable[0];
    const last = focusable[focusable.length - 1];
    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  }, true);
})();
        </script>
    @endpush
@endonce
