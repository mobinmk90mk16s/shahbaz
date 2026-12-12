@extends('layouts.storefront')
@section('robots', 'noindex,follow')
@section('title', 'سبد خرید | شهباز')
@section('page-type', 'cart')

@section('page-styles')
<style>
/* SHAHBAZ inline styles: shopping cart page — premium refinement. */

/* ============================================================
   0) TOKENS
   ============================================================ */
:root {
  --cart-radius-lg: 22px;
  --cart-radius-md: 16px;
  --cart-radius-sm: 10px;
  --cart-shadow-soft: 0 14px 40px -18px rgb(36 36 36 / 20%);
  --cart-shadow-hover: 0 22px 54px -22px rgb(36 36 36 / 28%);
  --cart-ease: cubic-bezier(.22, .68, 0, 1);
}

/* ============================================================
   1) LAYOUT
   ============================================================ */
.cart-page-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 360px;
  align-items: start;
  gap: 32px;
}
.cart-page-items {
  display: flex;
  flex-direction: column;
  gap: 14px;
}

/* ============================================================
   2) CART ROW — redesigned card
   ============================================================ */
.cart-page-row {
  position: relative;
  display: grid;
  grid-template-columns: 140px minmax(0, 1fr);
  align-items: stretch;
  gap: 22px;
  padding: 18px;
  border: 1px solid #ECECE5;
  border-radius: var(--cart-radius-lg);
  background: #fff;
  box-shadow: 0 1px 2px rgb(0 0 0 / 3%);
  transition: box-shadow .3s ease, border-color .3s ease,
              transform .3s var(--cart-ease);
}
.cart-page-row:hover {
  border-color: rgb(183 165 138 / 55%);
  box-shadow: var(--cart-shadow-hover);
  transform: translateY(-2px);
}

/* ============================================================
   3) IMAGE — full-height framed block
   ============================================================ */
.cart-page-image {
  position: relative;
  display: block;
  width: 140px;
  height: 100%;
  min-height: 168px;
  overflow: hidden;
  border-radius: var(--cart-radius-md);
  background: linear-gradient(135deg, #F7F3EC 0%, #EFE7D9 100%);
  box-shadow: inset 0 0 0 1px rgb(0 0 0 / 4%);
}
.cart-page-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform .6s var(--cart-ease);
}
.cart-page-row:hover .cart-page-image img {
  transform: scale(1.06);
}

/* ============================================================
   4) INFO — vertical stack, breathing room
   ============================================================ */
.cart-page-info {
  display: flex;
  flex-direction: column;
  justify-content: center;
  min-width: 0;
  padding-left: 44px; /* space for delete button */
  padding-block: 4px;
}
.cart-page-info h3 {
  margin: 0 0 8px;
  color: var(--espresso);
  font-size: 15px;
  font-weight: 700;
  line-height: 1.55;
  letter-spacing: -.01em;
}
.cart-page-info h3 a {
  color: inherit;
  text-decoration: none;
  transition: color .2s ease;
}
.cart-page-info h3 a:hover { color: var(--terracotta); }

.cart-page-info > span {
  display: inline-flex;
  align-items: center;
  align-self: flex-start;
  gap: 6px;
  margin-bottom: 14px;
  padding: 5px 11px;
  border-radius: 999px;
  background: #F5F6F2;
  color: #74776E;
  font-size: 10px;
  font-weight: 500;
}
.cart-page-info > span:empty { display: none; }

.cart-page-info > strong {
  display: inline-flex;
  align-items: baseline;
  gap: 5px;
  align-self: flex-start;
  color: var(--terracotta);
  font-size: 16px;
  font-weight: 800;
  letter-spacing: -.01em;
}
.cart-page-info > strong::after {
  content: "تومان";
  font-size: 11px;
  font-weight: 500;
  opacity: .75;
}

/* ============================================================
   5) QUANTITY FORM — refined stepper
   ============================================================ */
.cart-quantity-form {
  display: inline-flex;
  align-items: center;
  align-self: flex-start;
  gap: 4px;
  margin-top: 14px;
  padding: 4px;
  border: 1px solid #E6E6DF;
  border-radius: 12px;
  background: #FAFAF7;
  width: fit-content;
}
.cart-quantity-form input {
  width: 54px;
  height: 34px;
  padding: 0 6px;
  border: 1px solid transparent;
  border-radius: 8px;
  background: #fff;
  color: var(--espresso);
  font: inherit;
  font-size: 13px;
  font-weight: 700;
  text-align: center;
  transition: border-color .2s ease, box-shadow .2s ease;
}
.cart-quantity-form input:hover { border-color: rgb(183 165 138 / 55%); }
.cart-quantity-form input:focus {
  outline: none;
  border-color: var(--olive);
  box-shadow: 0 0 0 3px rgb(53 70 56 / 8%);
}
.cart-quantity-form .button {
  min-height: 34px;
  padding: 0 14px;
  border-radius: 8px;
  font-size: 11px;
  font-weight: 600;
  background: var(--olive, #354638);
  color: #fff;
  border: 0;
  transition: background .2s ease, transform .2s var(--cart-ease);
}
.cart-quantity-form .button:hover {
  background: #29372C;
  transform: translateY(-1px);
}

/* ============================================================
   6) DELETE BUTTON — absolute top-left corner
   ============================================================ */
.cart-page-row > form:last-child {
  position: absolute;
  top: 12px;
  left: 12px;
  z-index: 2;
}
.cart-page-row .icon-button {
  display: grid;
  width: 36px;
  height: 36px;
  place-items: center;
  color: #A5A69D;
  border-radius: 50%;
  background: #F7F7F2;
  border: 1px solid transparent;
  cursor: pointer;
  transition: color .2s ease, background-color .2s ease,
              border-color .2s ease, transform .2s var(--cart-ease);
}
.cart-page-row .icon-button .icon { width: 16px; height: 16px; }
.cart-page-row .icon-button:hover {
  color: #B5443A;
  background: #FBF3F1;
  border-color: #F1DAD6;
  transform: scale(1.06);
}

/* ============================================================
   7) UNAVAILABLE ROW
   ============================================================ */
.cart-unavailable-row {
  grid-template-columns: minmax(0, 1fr);
  background: repeating-linear-gradient(
    45deg,
    #FAF6F0,
    #FAF6F0 10px,
    #F5F0E8 10px,
    #F5F0E8 20px
  );
  border-style: dashed;
  padding-left: 64px;
}
.cart-unavailable-row .cart-page-info strong {
  display: block;
  margin-bottom: 6px;
  color: #B5443A;
  font-size: 13px;
  font-weight: 700;
}
.cart-unavailable-row .cart-page-info > span {
  background: transparent;
  padding: 0;
  color: #A5A69D;
  font-size: 11px;
}

/* ============================================================
   8) SUMMARY PANEL
   ============================================================ */
.cart-subtotal {
  position: sticky;
  top: 20px;
  padding: 26px 24px;
  border: 1px solid var(--line);
  border-radius: var(--cart-radius-lg);
  background: linear-gradient(180deg, #fff 0%, #FCFBF8 100%);
  box-shadow: var(--cart-shadow-soft);
}
.cart-subtotal h2 {
  margin: 0 0 20px;
  padding-bottom: 16px;
  border-bottom: 1px solid var(--line);
  font-size: 17px;
  font-weight: 800;
  color: var(--espresso);
  letter-spacing: -.02em;
}
.cart-subtotal > div {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  margin: 12px 0;
  color: var(--muted);
  font-size: 12px;
}
.cart-subtotal > div strong {
  color: var(--espresso);
  font-size: 14px;
  font-weight: 700;
}
.cart-subtotal > div:last-of-type {
  margin-top: 16px;
  padding-top: 16px;
  border-top: 1px dashed var(--line);
}
.cart-subtotal > div:last-of-type strong {
  color: var(--terracotta);
  font-size: 18px;
  font-weight: 800;
  letter-spacing: -.01em;
}
.cart-subtotal p {
  margin: 18px 0;
  padding: 12px 14px;
  border-radius: 10px;
  background: #FBF7F0;
  border: 1px solid #F1E8D8;
  color: #8A7E6D;
  font-size: 11px;
  line-height: 1.95;
}
.cart-subtotal .button {
  margin-top: 10px;
  border-radius: 12px;
}
.cart-subtotal .button-dark {
  min-height: 52px;
  font-size: 12px;
  font-weight: 700;
  box-shadow: 0 14px 30px -16px rgb(53 70 56 / 60%);
}
.cart-subtotal .button-light {
  min-height: 48px;
  font-size: 12px;
  font-weight: 600;
  border: 1px solid var(--line);
  background: #fff;
  color: var(--espresso);
}
.cart-subtotal .button-light:hover {
  border-color: var(--olive);
  background: #F5F6F2;
}
.cart-subtotal .button:disabled {
  opacity: .5;
  cursor: not-allowed;
  filter: grayscale(.4);
  box-shadow: none;
}

/* ============================================================
   9) EMPTY STATE
   ============================================================ */
.large-empty-state {
  padding: 56px 24px;
  border: 1px dashed var(--line);
  border-radius: var(--cart-radius-lg);
  background: rgb(255 255 255 / 55%);
  text-align: center;
}
.large-empty-state .empty-state-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 84px;
  height: 84px;
  margin-bottom: 20px;
  border-radius: 50%;
  background: linear-gradient(135deg, #F5EFE3, #EDE2CE);
  color: var(--terracotta);
  box-shadow: 0 12px 30px -18px rgb(183 165 138 / 60%);
}
.large-empty-state .empty-state-icon .icon { width: 36px; height: 36px; }
.large-empty-state h2 {
  margin: 0 0 8px;
  color: var(--espresso);
  font-size: 20px;
  font-weight: 800;
  letter-spacing: -.02em;
}
.large-empty-state p {
  margin: 0 auto 24px;
  max-width: 340px;
  color: var(--muted);
  font-size: 12px;
  line-height: 1.95;
}
.large-empty-state .button {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 52px;
  padding: 0 32px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 700;
  box-shadow: 0 14px 30px -16px rgb(53 70 56 / 55%);
}

/* ============================================================
   10) ENTRY ANIMATION
   ============================================================ */
@keyframes shahbaz-cart-arrive {
  from { opacity: 0; transform: translateX(-14px); }
  to   { opacity: 1; transform: translateX(0); }
}
body[data-page="cart"] #page-main.page-motion-enter {
  animation: shahbaz-cart-arrive .48s var(--cart-ease) both;
}

/* ============================================================
   11) RESPONSIVE
   ============================================================ */
@media (max-width: 1024px) {
  .cart-page-layout {
    grid-template-columns: minmax(0, 1fr) 320px;
    gap: 24px;
  }
}

@media (max-width: 760px) {
  .cart-page-layout {
    grid-template-columns: 1fr;
    gap: 20px;
  }
  .cart-subtotal {
    position: static;
    padding: 22px 20px;
  }
  .cart-page-row {
    grid-template-columns: 108px minmax(0, 1fr);
    gap: 14px;
    padding: 14px;
    border-radius: var(--cart-radius-md);
  }
  .cart-page-image {
    width: 108px;
    min-height: 132px;
    border-radius: var(--cart-radius-sm);
  }
  .cart-page-info { padding-left: 36px; }
  .cart-page-info h3 { font-size: 13px; }
  .cart-page-info > span { font-size: 9px; padding: 4px 9px; }
  .cart-page-info > strong { font-size: 14px; }
  .cart-page-row > form:last-child { top: 10px; left: 10px; }
  .cart-page-row .icon-button { width: 32px; height: 32px; }
}

@media (max-width: 480px) {
  .cart-page-row {
    grid-template-columns: 92px minmax(0, 1fr);
    gap: 12px;
    padding: 12px;
  }
  .cart-page-image {
    width: 92px;
    min-height: 116px;
  }
  .cart-page-info { padding-left: 32px; }
  .cart-page-info h3 { font-size: 12px; }
  .cart-page-info > span { font-size: 8px; padding: 3px 8px; }
  .cart-page-info > strong { font-size: 13px; }
  .cart-quantity-form { padding: 3px; gap: 3px; }
  .cart-quantity-form input { width: 44px; height: 32px; font-size: 12px; }
  .cart-quantity-form .button { min-height: 32px; padding: 0 10px; font-size: 10px; }
  .cart-page-row .icon-button { width: 30px; height: 30px; }
  .cart-page-row .icon-button .icon { width: 14px; height: 14px; }
  .cart-subtotal h2 { font-size: 16px; }
  .cart-subtotal > div:last-of-type strong { font-size: 17px; }
  .large-empty-state { padding: 40px 18px; }
  .large-empty-state .empty-state-icon { width: 72px; height: 72px; }
}

/* ============================================================
   12) MOTION PREFERENCES
   ============================================================ */
@media (prefers-reduced-motion: reduce) {
  body[data-page="cart"] #page-main.page-motion-enter,
  .cart-page-row,
  .cart-page-image img,
  .cart-page-row .icon-button,
  .cart-quantity-form .button {
    animation: none !important;
    transition: none !important;
  }
}
</style>
@endsection

@section('content')
<section class="container section-space cart-page-items">
    <div class="section-heading"><span class="section-kicker">انتخاب‌های تو</span><h1>سبد خرید</h1><p>محصولات انتخاب‌شده در این بخش نگهداری می‌شوند.</p></div>
    @if($cart && $cart->items->isNotEmpty())
        <div class="cart-page-layout"><div class="cart-items">
            @foreach($cart->items as $item)
                @if($item->product && $item->product->is_active && $item->product->category?->is_active)
                <article class="cart-page-row"><a class="cart-page-image" href="{{ route('storefront.products.show', $item->product->slug) }}"><img src="{{ asset($item->product->image_path) }}" alt="{{ $item->product->name }}" loading="lazy"></a><div class="cart-page-info"><h3><a href="{{ route('storefront.products.show', $item->product->slug) }}">{{ $item->product->name }}</a></h3><span>{{ $item->selected_size ? 'سایز '.$item->selected_size : '' }} {{ $item->selected_color ? ' · '.$item->selected_color : '' }}</span><strong>{{ number_format($item->product->price) }}</strong><form action="{{ route('cart.items.update',$item) }}" method="POST" class="cart-quantity-form">@csrf @method('PATCH')<label class="visually-hidden" for="qty-{{ $item->id }}">تعداد {{ $item->product->name }}</label><input id="qty-{{ $item->id }}" type="number" name="quantity" min="1" max="99" value="{{ $item->quantity }}"><button type="submit" class="button button-light">به‌روزرسانی</button></form></div><form action="{{ route('cart.items.destroy',$item) }}" method="POST">@csrf @method('DELETE')<button class="icon-button" type="submit" aria-label="حذف {{ $item->product->name }}"><x-icon name="trash" /></button></form></article>
                @else
                    <article class="cart-page-row cart-unavailable-row"><div class="cart-page-info"><strong>این محصول دیگر در دسترس نیست</strong><span>برای اصلاح سبد، این ردیف را حذف کن.</span></div><form action="{{ route('cart.items.destroy',$item) }}" method="POST">@csrf @method('DELETE')<button class="icon-button" type="submit" aria-label="حذف محصول ناموجود"><x-icon name="trash" /></button></form></article>
                @endif
            @endforeach
        </div><aside class="cart-subtotal"><h2>خلاصه سبد</h2><div><span>تعداد اقلام</span><strong>{{ $cart->quantity }}</strong></div><div><span>جمع کالاها</span><strong>{{ number_format($cart->subtotal) }} تومان</strong></div>

        <p>
    برای تکمیل اطلاعات ارسال، فرایند خرید را ادامه دهید.
</p>
        
        <a href="{{ route('checkout.index') }}"
   class="button button-dark button-full">
    ادامه فرایند خرید
</a>
        <a class="button button-light button-full" href="{{ route('storefront.home') }}">ادامه خرید</a></aside></div>
    @else
        <div class="empty-state large-empty-state"><div class="empty-state-icon"><x-icon name="bag" /></div><h2>سبد خریدت خالی است</h2><p>با دیدن محصولات شهباز، اولین انتخابته به سبد اضافه کن.</p><a class="button button-dark" href="{{ route('storefront.home') }}">مشاهده محصولات</a></div>
    @endif
</section>
@endsection