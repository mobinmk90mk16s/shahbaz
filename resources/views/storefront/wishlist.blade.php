@extends('layouts.storefront')
@section('robots', 'noindex,follow')
@section('title', 'علاقه‌مندی‌های من | شهباز')
@section('page-type', 'wishlist')

@section('page-styles')
<style>
/* SHAHBAZ inline styles: wishlist page — rebuilt & refined. */

/* ============================================================
   0) LOCAL TOKENS
   ============================================================ */
:root {
  --wish-radius-lg: 20px;
  --wish-shadow-soft: 0 14px 40px -18px rgb(36 36 36 / 22%);
  --wish-ease: cubic-bezier(.22, .68, 0, 1);
}

/* ============================================================
   1) SECTION
   ============================================================ */
.listing-section.container { padding-top: 40px; }
.listing-section .section-heading { margin-bottom: 28px; }

/* ============================================================
   2) GRID — slightly larger gap for saved items feel
   ============================================================ */
.listing-section .product-grid {
  gap: 32px 22px;
}

/* ============================================================
   3) EMPTY STATE
   ============================================================ */
.large-empty-state {
  padding: 52px 24px;
  border: 1px dashed var(--line);
  border-radius: var(--wish-radius-lg);
  background: rgb(255 255 255 / 55%);
  text-align: center;
}
.large-empty-state .empty-state-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 76px;
  height: 76px;
  margin-bottom: 18px;
  border-radius: 50%;
  background: #FBF3F1;
  color: #A85D53;
}
.large-empty-state h2 {
  margin: 0 0 8px;
  color: var(--espresso);
  font-size: 19px;
  font-weight: 700;
  letter-spacing: -.02em;
}
.large-empty-state p {
  margin: 0 auto 22px;
  max-width: 340px;
  color: var(--muted);
  font-size: 12px;
  line-height: 1.95;
}
.large-empty-state .button {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 50px;
  padding: 0 28px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 600;
}

/* ============================================================
   4) ENTRY ANIMATION (used here, finally)
   ============================================================ */
@keyframes shahbaz-wishlist-arrive {
  from { opacity: 0; transform: translateX(14px); }
  to   { opacity: 1; transform: translateX(0); }
}
body[data-page="wishlist"] #page-main.page-motion-enter {
  animation: shahbaz-wishlist-arrive .55s var(--wish-ease) both;
}

/* ============================================================
   5) RESPONSIVE
   ============================================================ */
@media (max-width: 680px) {
  .listing-section.container { padding-top: 28px; }
  .listing-section .section-heading { margin-bottom: 20px; }
  .listing-section .product-grid { gap: 24px 12px; }
  .large-empty-state { padding: 38px 18px; }
  .large-empty-state .empty-state-icon { width: 64px; height: 64px; }
  .large-empty-state h2 { font-size: 17px; }
  .large-empty-state p { font-size: 11px; }
  .large-empty-state .button { min-height: 46px; padding: 0 22px; }
}

/* ============================================================
   6) MOTION PREFERENCES
   ============================================================ */
@media (prefers-reduced-motion: reduce) {
  body[data-page="wishlist"] #page-main.page-motion-enter {
    animation: none !important;
  }
}
</style>
@endsection

@section('content')
<section class="listing-section container section-space"><div class="section-heading"><span class="section-kicker">انتخاب‌های ذخیره‌شده</span><h1>علاقه‌مندی‌های من</h1><p>محصولاتی که برای بعد نگه داشته‌ای.</p></div>
@if($products->isNotEmpty())<div class="product-grid">@foreach($products as $product)@include('partials.product-card', ['product'=>$product,'savedProductIds'=>$savedProductIds ?? []])@endforeach</div>@else<div class="empty-state large-empty-state"><div class="empty-state-icon"><x-icon name="heart" /></div><h2>هنوز محصولی ذخیره نکرده‌ای</h2><p>روی قلب هر محصول بزن تا اینجا نگه داشته شود.</p><a class="button button-dark" href="{{ route('storefront.home') }}">دیدن محصولات</a></div>@endif
</section>
@endsection