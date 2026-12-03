@extends('layouts.storefront')
@section('robots', 'noindex,follow')
@section('title', 'جست‌وجوی محصولات | شهباز')
@section('page-type', 'search')

@section('page-styles')
<style>
/* SHAHBAZ inline styles: search results page — rebuilt & refined. */

/* ============================================================
   0) LOCAL TOKENS
   ============================================================ */
:root {
  --search-radius-lg: 20px;
  --search-radius-md: 14px;
  --search-radius-sm: 10px;
  --search-shadow-soft: 0 14px 40px -18px rgb(36 36 36 / 22%);
  --search-ease: cubic-bezier(.22, .68, 0, 1);
}

/* ============================================================
   1) SECTION HEADING
   ============================================================ */
.listing-section.container { padding-top: 40px; }
.listing-section .section-heading { margin-bottom: 26px; }

.utility-heading { margin: 10px 0 32px; }
.utility-heading h1 {
  margin: 6px 0 6px;
  color: var(--espresso);
  font-size: clamp(30px, 3.5vw, 44px);
  font-weight: 700;
  letter-spacing: -.045em;
  line-height: 1.35;
}
.utility-heading p {
  margin: 0;
  color: var(--muted);
  font-size: 12px;
  line-height: 1.9;
}

/* ============================================================
   2) SEARCH FORM (single source of truth)
   ============================================================ */
.search-page-form {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 14px;
  margin: 0 0 34px;
  padding: 20px;
  border: 1px solid var(--line);
  border-radius: var(--search-radius-lg);
  background: rgb(255 255 255 / 78%);
  box-shadow: 0 8px 26px -18px rgb(36 36 36 / 16%);
}

.search-page-form label {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  color: var(--muted);
  font-size: 11px;
  font-weight: 500;
  cursor: pointer;
}

.search-page-form input[type="search"],
.search-page-form input[type="text"],
.search-page-form input:not([type="checkbox"]):not([type]),
.search-page-form select {
  min-height: 46px;
  padding: 0 14px;
  border: 1px solid var(--line);
  border-radius: var(--search-radius-sm);
  background: #fff;
  color: var(--espresso);
  font: inherit;
  font-size: 12px;
  transition: border-color .2s ease, box-shadow .2s ease;
}

.search-page-form input[type="search"] {
  flex: 1 1 280px;
  min-width: 0;
}

.search-page-form select {
  min-width: 160px;
  cursor: pointer;
}

.search-page-form input:hover,
.search-page-form select:hover {
  border-color: rgb(183 165 138 / 55%);
}

.search-page-form input:focus,
.search-page-form select:focus {
  outline: none;
  border-color: var(--olive);
  box-shadow: 0 0 0 3px rgb(53 70 56 / 8%);
}

.search-page-form input[type="checkbox"] {
  width: 18px;
  height: 18px;
  accent-color: var(--olive);
  cursor: pointer;
}

.search-page-form .button {
  min-height: 46px;
  padding: 0 26px;
  border-radius: var(--search-radius-sm);
  font-size: 12px;
  font-weight: 700;
  box-shadow: 0 12px 26px -14px rgb(53 70 56 / 60%);
  transition: transform .22s var(--search-ease), box-shadow .22s ease;
}
.search-page-form .button:hover {
  transform: translateY(-2px);
  box-shadow: 0 16px 32px -14px rgb(53 70 56 / 72%);
}

/* ============================================================
   3) RESULTS HEADING
   ============================================================ */
.section-heading-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  margin-bottom: 22px;
}
.section-heading-row h2 {
  margin: 0 0 4px;
  color: var(--espresso);
  font-size: clamp(20px, 2.2vw, 26px);
  font-weight: 700;
  letter-spacing: -.02em;
}
.section-heading-row p {
  margin: 0;
  color: var(--muted);
  font-size: 11px;
}

/* ============================================================
   4) EMPTY / NOT-FOUND
   ============================================================ */
.not-found {
  width: min(calc(100% - 64px), 760px);
  margin-top: 55px;
  margin-bottom: 100px;
}
.large-empty-state {
  padding: 48px 24px;
  border: 1px dashed var(--line);
  border-radius: var(--search-radius-lg);
  background: rgb(255 255 255 / 55%);
  text-align: center;
}
.large-empty-state .empty-state-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 72px;
  height: 72px;
  margin-bottom: 16px;
  border-radius: 50%;
  background: #F0F2ED;
  color: var(--olive);
}
.large-empty-state h2 {
  margin: 0 0 8px;
  color: var(--espresso);
  font-size: 18px;
  font-weight: 700;
}
.large-empty-state p {
  margin: 0 auto 20px;
  max-width: 340px;
  color: var(--muted);
  font-size: 12px;
  line-height: 1.9;
}

/* ============================================================
   5) ANIMATIONS
   ============================================================ */
@keyframes shahbaz-search-arrive {
  from { opacity: 0; transform: translateY(12px); filter: blur(3px); }
  to   { opacity: 1; transform: translateY(0); filter: blur(0); }
}
@keyframes search-glass-in {
  from { opacity: 0; }
  to   { opacity: 1; }
}
@keyframes search-panel-in {
  from { opacity: 0; transform: translateY(13px) scale(.99); }
  to   { opacity: 1; transform: translateY(0) scale(1); }
}
body[data-page="search"] #page-main.page-motion-enter {
  animation: shahbaz-search-arrive .55s var(--search-ease) both;
}

/* ============================================================
   6) RESPONSIVE
   ============================================================ */
@media (max-width: 760px) {
  .search-page-form {
    align-items: stretch;
    padding: 16px;
    gap: 12px;
  }
  .search-page-form input[type="search"] { flex-basis: 100%; }
  .search-page-form select { width: 100%; }
  .search-page-form .button { width: 100%; }
}

@media (max-width: 680px) {
  .utility-heading { margin-bottom: 22px; }
  .utility-heading h1 { font-size: 28px; }
  .utility-heading p { font-size: 11px; line-height: 1.9; }
  .search-page-form { padding: 14px; border-radius: var(--search-radius-md); }
  .search-page-form label { font-size: 10px; }
  .section-heading-row { flex-direction: column; align-items: flex-start; }
  .large-empty-state { padding: 36px 18px; }
  .large-empty-state h2 { font-size: 16px; }
  .large-empty-state p { font-size: 11px; }
}

/* ============================================================
   7) MOTION PREFERENCES
   ============================================================ */
@media (prefers-reduced-motion: reduce) {
  body[data-page="search"] #page-main.page-motion-enter,
  .search-page-form .button {
    animation: none !important;
    transition: none !important;
  }
}
</style>
@endsection

@section('content')
<section class="listing-section container section-space">
    <div class="section-heading"><span class="section-kicker">جست‌وجوی شهباز</span><h1>محصول موردنظرت را پیدا کن</h1><p>در نام، توضیحات و دسته‌بندی محصولات جست‌وجو کن.</p></div>
    <form class="search-page-form" method="GET" action="{{ route('storefront.search') }}">
        <label class="visually-hidden" for="product-query">جست‌وجوی محصول</label><input id="product-query" name="q" type="search" value="{{ $term }}" placeholder="مثلاً پیراهن، کیف یا کفش...">
        <label><input type="checkbox" name="sale" value="1" @checked($saleOnly)> فقط تخفیف‌دارها</label><label><input type="checkbox" name="remaining" value="1" @checked($remainingOnly)> کالکشن محدود</label>
        <label for="search-sort">مرتب‌سازی</label><select name="sort" id="search-sort"><option value="featured" @selected($sort === 'featured')>پیشنهادی</option><option value="price-asc" @selected($sort === 'price-asc')>ارزان‌ترین</option><option value="price-desc" @selected($sort === 'price-desc')>گران‌ترین</option><option value="discount" @selected($sort === 'discount')>بیشترین تخفیف</option></select><button class="button button-dark" type="submit">جست‌وجو</button>
    </form>
    <div class="section-heading section-heading-row"><div><h2>نتایج جست‌وجو</h2><p>{{ $products->total() }} نتیجه</p></div></div>
    @if($products->count())<div class="product-grid">@foreach($products as $product)@include('partials.product-card', ['product' => $product, 'savedProductIds' => $savedProductIds ?? []])@endforeach</div>@else<div class="empty-state large-empty-state"><div class="empty-state-icon"><x-icon name="search" /></div><h2>نتیجه‌ای پیدا نشد</h2><p>عبارت دیگری را امتحان کن یا فیلترها را پاک کن.</p><a class="button button-light" href="{{ route('storefront.search') }}">پاک کردن فیلترها</a></div>@endif
    <div class="pagination-wrap">{{ $products->links('vendor.pagination.shahbaz') }}</div>
</section>
@endsection