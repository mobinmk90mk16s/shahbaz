<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#FAFAF7">
    <meta name="description" content="@yield('description', 'دنیای پوشاک شهباز؛ انتخابی برای هر سلیقه و هر سبک زندگی.')">
    <meta name="robots" content="@yield('robots', 'index,follow')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="fa_IR">
    <meta property="og:site_name" content="شهباز">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'شهباز | فروشگاه اینترنتی پوشاک')">
    <meta property="og:description" content="@yield('description', 'دنیای پوشاک شهباز؛ انتخابی برای هر سلیقه و هر سبک زندگی.')">
    <meta property="og:image" content="{{ asset('assets/images/shahbaz-hero-banner.png') }}">
    <meta name="twitter:card" content="summary_large_image">
    <title>@yield('title', 'شهباز | فروشگاه اینترنتی پوشاک')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;800&display=swap">
    @stack('head')
    <style>
        @layer base, components, pages;
        @layer base {
:root {
color-scheme: light;
  --ivory: #FAFAF7;
  --warm-beige: #B7A58A;
  --espresso: #242424;
  --white: #FFFFFF;
  --terracotta: #354638;
  
  --muted-gold: #B7A58A;
  --olive: #354638;
  --khaki: #B7A58A;
  --text: #242424;
  --muted: #858585;
  --line: #E8E8E1;
  --surface: #F2F2ED;
  --surface-strong: #EDEDE6;
  --font: "Vazirmatn", Tahoma, Arial, sans-serif;
  --container: 1280px;
  --radius-sm: 9px;
  --radius-md: 18px;
  --radius-lg: 30px;
  --shadow: 0 18px 52px rgb(36 36 36 / 8%);
  --ease: 240ms cubic-bezier(.2, .7, .2, 1);
}
*,
*::before,
*::after {
box-sizing: border-box;
}


html {
min-width: 320px;
  scroll-behavior: smooth;
  scroll-padding-top: 110px;
}
body {
min-width: 320px;
  margin: 0;
  background: var(--ivory);
  color: var(--text);
  font-family: var(--font);
  font-size: 14px;
  line-height: 1.9;
  -webkit-font-smoothing: antialiased;
  text-rendering: optimizeLegibility;
}
body.lock-scroll {
overflow: hidden;
}
button,
input,
select,
textarea {
font: inherit;
}
button,
a {
-webkit-tap-highlight-color: transparent;
}
button {
color: inherit;
}
a {
color: inherit;
  text-decoration: none;
}
img {
display: block;
  max-width: 100%;
}
svg.icon {
display: block;
  flex: 0 0 auto;
  width: 21px;
  height: 21px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.65;
  stroke-linecap: round;
  stroke-linejoin: round;
}
::selection {
background: rgb(183 165 138 / 24%);
  color: var(--espresso);
}
:focus-visible {
outline: 3px solid rgb(183 165 138 / 70%);
  outline-offset: 3px;
}
[hidden] {
display: none !important;
}
.container {
width: min(calc(100% - 64px), var(--container));
  margin-inline: auto;
}
.section-space {
padding-block: 112px;
}
.visually-hidden {
position: absolute;
  width: 1px;
  height: 1px;
  padding: 0;
  margin: -1px;
  overflow: hidden;
  clip: rect(0, 0, 0, 0);
  white-space: nowrap;
  border: 0;
}
.skip-link {
position: fixed;
  z-index: 10000;
  top: 12px;
  right: 12px;
  padding: 9px 16px;
  border-radius: 8px;
  background: var(--espresso);
  color: var(--white);
  transform: translateY(-160%);
  transition: transform var(--ease);
}
.skip-link:focus {
transform: translateY(0);
}
.page-loading {
padding: 100px 20px;
  color: var(--muted);
  text-align: center;
}
.noscript-note {
margin: 0;
  padding: 15px;
  background: var(--warm-beige);
  text-align: center;
}


.brand {
display: inline-flex;
  flex: 0 0 auto;
  align-items: center;
  gap: 9px;
  color: var(--espresso);
}
.action-icon-wrap>.icon {
width: 20px;
  height: 20px;
}
.action-icon-wrap {
position: relative;
  display: inline-grid;
  place-items: center;
}
.tiny-count,
.cart-count {
position: absolute;
  top: -6px;
  left: -8px;
  display: grid;
  min-width: 16px;
  height: 16px;
  padding-inline: 3px;
  place-items: center;
  border: 1.5px solid var(--ivory);
  border-radius: 50px;
  background: var(--terracotta);
  color: white;
  font-size: 8px;
  line-height: 1;
  font-weight: 600;
}
.icon-button {
display: grid;
  width: 39px;
  height: 39px;
  padding: 8px;
  place-items: center;
  border: 0;
  border-radius: 50%;
  background: transparent;
  color: var(--espresso);
  cursor: pointer;
  transition: background var(--ease), color var(--ease);
}
.icon-button:hover {
background: var(--warm-beige);
}


.button {
display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
  min-height: 49px;
  padding: 0 23px;
  border: 1px solid transparent;
  border-radius: 3px;
  font-size: 11px;
  font-weight: 600;
  cursor: pointer;
  transition: color var(--ease), background var(--ease), border-color var(--ease), transform var(--ease);
}
.button:hover {
transform: translateY(-2px);
}
.button .icon {
width: 17px;
  height: 17px;
}
.button-dark {
background: var(--espresso);
  color: var(--white);
}
.button-dark:hover {
background: var(--terracotta);
}
.button-light {
background: var(--ivory);
  color: var(--espresso);
}
.button-light:hover {
background: var(--warm-beige);
}
.button-full {
width: 100%;
}
.eyebrow {
display: inline-flex;
  align-items: center;
  gap: 9px;
  color: var(--terracotta);
  font-size: 10px;
  font-weight: 700;
  letter-spacing: .025em;
}
.eyebrow::before {
display: inline-block;
  width: 22px;
  height: 1px;
  background: currentColor;
  content: "";
}
.eyebrow-light {
color: #B7A58A;
}
.section-heading {
margin-bottom: 42px;
}
.section-heading.centered {
text-align: center;
}
.section-heading.centered .eyebrow {
justify-content: center;
}
.section-heading h2 {
margin: 10px 0 6px;
  color: var(--espresso);
  font-size: clamp(27px, 3.3vw, 40px);
  font-weight: 600;
  letter-spacing: -.045em;
}
.section-heading p {
margin: 0;
  color: var(--muted);
  font-size: 12px;
  font-weight: 300;
}
.section-heading-row {
display: flex;
  align-items: end;
  justify-content: space-between;
  gap: 20px;
}
.section-heading-row h2 {
margin: 10px 0 5px;
  color: var(--espresso);
  font-size: clamp(27px, 3vw, 37px);
  font-weight: 600;
}
.text-link {
display: inline-flex;
  align-items: center;
  gap: 9px;
  color: var(--terracotta);
  font-size: 11px;
  font-weight: 600;
  transition: gap var(--ease);
}
.text-link:hover {
gap: 15px;
}
.text-link .icon {
width: 17px;
  height: 17px;
}


.shop-image {
width: 100%;
    height: 100%;
    min-height: 235px;
    display: block;
    object-fit: cover;
    object-position: center;
    transition: transform .6s ease;
}
@media (max-width: 768px) {
.shop-image {
min-height: 220px;
}
}


:root {
--forest: #354638;
  --sand: #B7A58A;
  --paper: #FAFAF7;
  --charcoal: #242424;

  --footer-text: rgba(250, 250, 247, 0.92);
  --footer-muted: rgba(250, 250, 247, 0.76);
  --divider: rgba(183, 165, 138, 0.42);
  --slot-border: rgba(183, 165, 138, 0.5);
  --footer-height: 231px;
}
.description-line {
margin: 0;
  color: var(--footer-text);
  font-size: 11px;
  line-height: 1.75;
  white-space: nowrap;
}
.description-second {
margin-top: 3px;
}
@media (min-width: 1500px) {
.description-line {
font-size: 12px;
}
}
@media (max-width: 560px) {
.description-line {
font-size: 10px;
    white-space: normal;
}
}
.breadcrumb {
display: flex;
  align-items: center;
  gap: 9px;
  padding-top: 24px;
  padding-bottom: 18px;
  color: #858585;
  font-size: 10px;
}


.breadcrumb a:hover {
color: var(--terracotta);
}
.breadcrumb .icon {
width: 13px;
  height: 13px;
  transform: rotate(180deg);
}
.listing-section {
padding-top: 72px;
  padding-bottom: 105px;
}
.listing-heading {
display: flex;
  align-items: end;
  justify-content: space-between;
  gap: 20px;
}
.listing-heading h2 {
margin: 8px 0 3px;
  color: var(--espresso);
  font-size: 30px;
  font-weight: 600;
}
.listing-heading p {
margin: 0;
  color: var(--muted);
  font-size: 11px;
}
#listing-count {
color: #858585;
  font-size: 9px;
  white-space: nowrap;
}
.utility-page {
padding-top: 15px;
  padding-bottom: 110px;
}


.large-empty-state {
display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-height: 330px;
  padding: 45px 20px;
  border: 1px dashed #D9DAD2;
  background: rgb(255 255 255 / 35%);
  text-align: center;
}
.large-empty-state>span {
display: grid;
  width: 65px;
  height: 65px;
  margin-bottom: 14px;
  place-items: center;
  border: 1px solid #C7C1B4;
  border-radius: 50%;
  color: var(--terracotta);
}
.large-empty-state>span .icon {
width: 29px;
  height: 29px;
}
.large-empty-state h1,
.large-empty-state h2 {
margin: 0 0 4px;
  color: var(--espresso);
  font-size: 22px;
  font-weight: 600;
}
.large-empty-state p {
max-width: 430px;
  margin: 0 0 18px;
  color: var(--muted);
  font-size: 11px;
}


.quantity-control {
display: inline-flex;
  align-items: center;
  gap: 9px;
  min-height: 29px;
  margin-top: 8px;
  padding: 2px 5px;
  border: 1px solid var(--line);
  background: var(--ivory);
}
.quantity-control button {
display: grid;
  width: 23px;
  height: 23px;
  padding: 5px;
  place-items: center;
  border: 0;
  border-radius: 50%;
  background: transparent;
  color: var(--terracotta);
  cursor: pointer;
}
.quantity-control button:hover {
background: var(--warm-beige);
}
.quantity-control button .icon {
width: 13px;
  height: 13px;
}
.quantity-control b {
min-width: 17px;
  color: var(--espresso);
  font-size: 10px;
  text-align: center;
}
.remove-item {
display: grid;
  width: 30px;
  height: 30px;
  padding: 6px;
  place-items: center;
  border: 0;
  background: transparent;
  color: #6F746D;
  cursor: pointer;
}
.remove-item:hover {
background: #EDEDE6;
}
.remove-item .icon {
width: 17px;
  height: 17px;
}
.order-summary {
position: sticky;
  top: 110px;
  padding: 22px;
  border: 1px solid var(--line);
  background: #F1F1EC;
}
.order-summary h2 {
margin: 0 0 17px;
  color: var(--espresso);
  font-size: 17px;
}
.order-summary>div {
display: flex;
  justify-content: space-between;
  gap: 10px;
  margin-bottom: 10px;
  color: #858585;
  font-size: 10px;
}
.order-summary>div strong {
color: var(--espresso);
}
.order-summary p {
margin: 15px 0;
  color: #858585;
  font-size: 9px;
  line-height: 2;
}
.order-summary small {
display: block;
  margin-top: 10px;
  color: #858585;
  font-size: 8px;
  text-align: center;
}


.empty-state {
display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-height: 350px;
  padding: 28px 15px;
  text-align: center;
}
.empty-state[hidden] {
display: none !important;
}
.empty-state-icon {
display: grid;
  width: 65px;
  height: 65px;
  margin-bottom: 13px;
  place-items: center;
  border: 1px solid #D9DAD2;
  border-radius: 50%;
  color: var(--terracotta);
}
.empty-state-icon .icon {
width: 28px;
  height: 28px;
}
.empty-state h3 {
margin: 0 0 5px;
  color: var(--espresso);
  font-size: 15px;
}
.empty-state p {
max-width: 260px;
  margin: 0 0 17px;
  color: var(--muted);
  font-size: 10px;
  line-height: 2;
}
.cart-items,
.wishlist-items {
display: flex;
  flex-direction: column;
  gap: 14px;
}
.variant-note {
display: block;
  margin-top: 3px;
  color: #858585;
  font-size: 8px;
}
.wishlist-add-cart {
display: inline-block;
  margin-top: 7px;
  padding: 4px 0;
  border: 0;
  border-bottom: 1px solid #B7A58A;
  background: transparent;
  color: var(--terracotta);
  font-size: 9px;
  cursor: pointer;
}


.settings-popover {
position: fixed;
  z-index: 160;
  right: 12px;
  bottom: calc(78px + env(safe-area-inset-bottom));
  display: flex;
  flex-direction: column;
  width: 220px;
  padding: 8px;
  border: 1px solid var(--line);
  background: var(--white);
  box-shadow: var(--shadow);
}
.settings-popover[hidden] {
display: none !important;
}
.settings-popover a {
display: flex;
  align-items: center;
  gap: 9px;
  min-height: 42px;
  padding: 0 10px;
  color: #5D655B;
  font-size: 10px;
}
.settings-popover a:hover {
background: var(--surface);
}
.settings-popover .icon {
width: 17px;
  height: 17px;
}
.toast-region {
position: fixed;
  z-index: 500;
  right: 50%;
  bottom: 24px;
  display: flex;
  flex-direction: column;
  gap: 8px;
  width: min(90vw, 360px);
  transform: translateX(50%);
  pointer-events: none;
}
.toast-message {
padding: 11px 16px;
  border: 1px solid rgb(255 255 255 / 15%);
  background: var(--espresso);
  color: white;
  box-shadow: var(--shadow);
  font-size: 10px;
  text-align: center;
  animation: toastIn 220ms ease both;
}
@keyframes toastIn {
  from {
    opacity: 0;
    transform: translateY(8px);
  }

  to {
    opacity: 1;
    transform: translateY(0);
  }
}


@media (max-width: 1120px) {
.container {
width: min(calc(100% - 48px), var(--container));
}
}
@media (max-width: 900px) {
.action-icon-wrap>.icon {
width: 18px;
    height: 18px;
}
}
@media (max-width: 680px) {
html {
scroll-padding-top: 80px;
}
body {
padding-bottom: calc(68px + env(safe-area-inset-bottom));
    font-size: 13px;
}
.container {
width: min(calc(100% - 32px), var(--container));
}
.section-space {
padding-block: 72px;
}
.brand {
gap: 5px;
}
.section-heading {
margin-bottom: 26px;
}
.section-heading h2 {
font-size: 27px;
}
.section-heading p {
font-size: 10px;
}
.section-heading-row {
align-items: start;
    flex-direction: column;
    gap: 9px;
}
.section-heading-row h2 {
font-size: 27px;
}
.empty-state {
min-height: 300px;
}
.settings-popover {
right: 9px;
    bottom: calc(72px + env(safe-area-inset-bottom));
}
.toast-region {
bottom: calc(75px + env(safe-area-inset-bottom));
}
.breadcrumb {
padding-top: 16px;
    padding-bottom: 11px;
    font-size: 8px;
}
.listing-section {
padding-top: 52px;
    padding-bottom: 75px;
}
.listing-heading {
align-items: start;
    flex-direction: column;
    gap: 13px;
}
.listing-heading h2 {
font-size: 25px;
}
.listing-heading p {
font-size: 9px;
}
.utility-page {
padding-bottom: 75px;
}
.large-empty-state {
min-height: 285px;
    padding: 28px 15px;
}
.large-empty-state h1,
.large-empty-state h2 {
font-size: 19px;
}
.large-empty-state p {
font-size: 9px;
}
.order-summary {
position: static;
    padding: 17px;
}
}
@media (max-width: 370px) {
.container {
width: calc(100% - 24px);
}
}
@media (prefers-reduced-motion: reduce) {
*,
*::before,
*::after {
scroll-behavior: auto !important;
    animation-duration: .01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: .01ms !important;
}
}


@keyframes shahbaz-utility-arrive {
  from {
    opacity: 0;
    transform: translateX(13px);
  }

  to {
    opacity: 1;
    transform: translateX(0);
  }
}
#page-main.page-motion-enter {
animation: shahbaz-home-arrive .62s cubic-bezier(.22, .68, 0, 1) both;
}
body[data-page="wishlist"] #page-main.page-motion-enter {
animation: shahbaz-wishlist-arrive .48s cubic-bezier(.22, .68, 0, 1) both;
}
.motion-ready .reveal-item {
opacity: 0;
  transform: translateY(19px);
  filter: blur(2px);
  transition:
    opacity .58s cubic-bezier(.22, .68, 0, 1) var(--reveal-delay, 0ms),
    transform .58s cubic-bezier(.22, .68, 0, 1) var(--reveal-delay, 0ms),
    filter .58s ease var(--reveal-delay, 0ms);
}
.motion-ready .reveal-item.is-revealed {
opacity: 1;
  transform: translateY(0);
  filter: blur(0);
}
@keyframes shahbaz-image-settle {
  from {
    opacity: .72;
    transform: scale(1.035);
  }

  to {
    opacity: 1;
    transform: scale(1);
  }
}
body.page-leaving #page-main {
opacity: 0;
  filter: blur(2px);
  transform: translateY(-7px) scale(.996);
  pointer-events: none;
  transition: opacity 150ms ease, filter 150ms ease, transform 150ms ease;
}
.benefits-grid article {
transition: box-shadow .28s ease, border-color .28s ease, background-color .28s ease;
}
.icon-button:active,
.button:active {
transform: scale(.97);
}
@media (prefers-reduced-motion: reduce) {
#page-main.page-motion-enter {
animation: none !important;
}
.motion-ready .reveal-item,
.motion-ready .reveal-item.is-revealed {
opacity: 1 !important;
    filter: none !important;
    transform: none !important;
    transition: none !important;
}
body.page-leaving #page-main {
opacity: 1;
    filter: none;
    transform: none;
    transition: none;
}
}


@keyframes accordion-content-in {
  from {
    opacity: 0;
    transform: translateY(-4px);
  }

  to {
    opacity: 1;
    transform: translateY(0);
  }
}


@media (max-width: 900px) {
[data-last-drops-prev],
[data-last-drops-next] {
display: none !important;
}
}


.text-link {
display:inline-flex; gap:8px; align-items:center; color:var(--espresso); font-size:11px; text-decoration:none;
}
.text-link .icon {
width:16px; height:16px;
}
.breadcrumb {
display:flex; flex-wrap:wrap; gap:9px; margin:0 0 22px; color:var(--muted); font-size:10px;
}
.breadcrumb a {
color:inherit; text-decoration:none;
}
.breadcrumb a:hover {
color:var(--espresso);
}
button:disabled,
.button:disabled {
cursor:not-allowed; opacity:.55;
}
@media (max-width:760px) {
body {
padding-bottom:calc(58px + env(safe-area-inset-bottom));
}
}
[hidden] {
display:none !important;
}
        }
    </style>
    @yield('page-styles')

    @php
        $websiteSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'شهباز',
            'alternateName' => 'SHAHBAZ',
            'url' => url('/'),
            'inLanguage' => 'fa-IR',
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => route('storefront.search').'?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($websiteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
</head>
<body data-page="@yield('page-type', 'home')" data-root="{{ rtrim(url('/'), '/') }}/" data-guest-migration-url="{{ route('guest.migrate') }}" data-search-suggest-url="{{ route('storefront.search.suggest') }}">
    <a class="skip-link" href="#page-main">رفتن به محتوای اصلی</a>
    @include('partials.header')

    @if (session('success'))
        <div class="container" role="status"><div class="account-notice"><span><x-icon name="check" /></span><div><strong>{{ session('success') }}</strong></div></div></div>
    @endif
    @if ($errors->any())
        <div class="container" role="alert"><div class="account-notice"><span><x-icon name="shield" /></span><div><strong>لطفاً موارد زیر را بررسی کن.</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div></div>
    @endif

    <main id="page-main" tabindex="-1">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.mobile-navigation')
    <div id="site-overlays"></div>
    <script>
/* One-time migration of legacy browser data. Old keys are removed only after the server confirms persistence. */
(() => {
  'use strict';
  const endpoint = document.body.dataset.guestMigrationUrl;
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
  if (!endpoint || !csrf) return;

  const parse = (key, fallback) => {
    try {
      const value = JSON.parse(localStorage.getItem(key) ?? 'null');
      return value === null ? fallback : value;
    } catch { return fallback; }
  };
  const keys = {
    cart: ['shahbaz.cart.v2', 'shahbaz-cart-v1'],
    wishlist: ['shahbaz.wishlist.v2', 'shahbaz-wishlist-v1'],
    profile: ['shahbaz.profile.v1']
  };
  const firstExisting = (names, fallback) => {
    for (const key of names) {
      const raw = localStorage.getItem(key);
      if (raw !== null) return parse(key, fallback);
    }
    return fallback;
  };
  const cart = firstExisting(keys.cart, []);
  const wishlist = firstExisting(keys.wishlist, []);
  const profile = firstExisting(keys.profile, null);
  const hasData = (Array.isArray(cart) && cart.length) || (Array.isArray(wishlist) && wishlist.length) || (profile && typeof profile === 'object');
  if (!hasData) return;

  fetch(endpoint, {
    method: 'POST',
    credentials: 'same-origin',
    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
    body: JSON.stringify({ cart: Array.isArray(cart) ? cart : [], wishlist: Array.isArray(wishlist) ? wishlist : [], profile: profile && typeof profile === 'object' ? profile : undefined })
  }).then((response) => {
    if (!response.ok) throw new Error(`Migration failed (${response.status})`);
    return response.json();
  }).then((result) => {
    if (result?.ok !== true) throw new Error('Migration was not confirmed by the server.');
    Object.values(keys).flat().forEach((key) => localStorage.removeItem(key));
    window.dispatchEvent(new CustomEvent('shahbaz:legacy-migrated'));
  }).catch((error) => {
    console.warn('Shahbaz legacy data migration was not completed. Existing browser data was kept.', error);
  });
})();
    </script>
    @stack('scripts')
</body>
</html>
