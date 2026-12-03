
@once

<style>
/* SHAHBAZ inline styles: reusable product card. */
@layer components {
.product-grid {
display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 22px;
}
.product-card {
min-width: 0;
  background: transparent;
}
.product-image-wrap {
position: relative;
  overflow: hidden;
  aspect-ratio: 4 / 5;
  background: var(--surface-strong);
}
.product-image-link {
display: block;
  width: 100%;
  height: 100%;
}
.product-image-wrap>.product-image-link img {
width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 700ms cubic-bezier(.2, .7, .2, 1);
}
.product-card:hover .product-image-wrap>.product-image-link img {
transform: scale(1.045);
}
.discount-badge {
position: absolute;
  top: 12px;
  right: 12px;
  padding: 4px 8px;
  background: var(--espresso);
  color: white;
  font-size: 9px;
  font-weight: 500;
}
.product-tag {
position: absolute;
  right: 12px;
  bottom: 12px;
  padding: 4px 8px;
  background: rgb(250 250 247 / 90%);
  color: var(--espresso);
  font-size: 8px;
}
.product-wishlist {
position: absolute;
  top: 10px;
  left: 10px;
  display: grid;
  width: 36px;
  height: 36px;
  place-items: center;
  border: 0;
  border-radius: 50%;
  background: rgb(255 255 255 / 94%);
  color: var(--espresso);
  cursor: pointer;
  transition: background var(--ease), color var(--ease), transform var(--ease);
}
.product-wishlist:hover {
transform: scale(1.06);
}
.product-wishlist .icon {
width: 18px;
  height: 18px;
}
.product-wishlist.is-saved {
background: var(--terracotta);
  color: white;
}
.product-wishlist.is-saved .icon {
fill: currentColor;
}
.product-info {
padding: 13px 1px 0;
}
.product-category {
color: #858585;
  font-size: 9px;
}
.product-info h3 {
margin: 2px 0 8px;
  color: var(--espresso);
  font-size: 13px;
  font-weight: 600;
}
.product-info h3 a:hover {
color: var(--terracotta);
}
.product-price-row {
display: flex;
  flex-wrap: wrap;
  align-items: baseline;
  gap: 8px;
  min-height: 26px;
}
.product-price-row strong {
color: var(--espresso);
  font-size: 12px;
  font-weight: 700;
}
.product-price-row del {
color: #858585;
  font-size: 9px;
}
.add-to-cart-button {
display: flex;
  align-items: center;
  justify-content: space-between;
  width: 100%;
  margin-top: 10px;
  padding: 9px 1px;
  border: 0;
  border-top: 1px solid var(--line);
  background: transparent;
  color: var(--terracotta);
  font-size: 10px;
  font-weight: 600;
  text-align: right;
  cursor: pointer;
  transition: padding var(--ease), color var(--ease);
}
.add-to-cart-button:hover {
padding-inline: 6px;
  color: var(--espresso);
}
.add-to-cart-button .icon {
width: 16px;
  height: 16px;
}


@media (max-width: 900px) {
.product-grid {
grid-template-columns: repeat(3, minmax(0, 1fr));
}
}
@media (max-width: 680px) {
.product-image-wrap {
aspect-ratio: 4 / 5.2;
}
.discount-badge {
top: 8px;
    right: 8px;
    padding: 3px 6px;
    font-size: 7px;
}
.product-tag {
right: 7px;
    bottom: 7px;
    font-size: 7px;
}
.product-wishlist {
top: 7px;
    left: 7px;
    width: 31px;
    height: 31px;
}
.product-wishlist .icon {
width: 16px;
    height: 16px;
}
.product-info {
padding-top: 9px;
}
.product-category {
font-size: 8px;
}
.product-info h3 {
margin: 2px 0 5px;
    font-size: 11px;
    line-height: 1.7;
}
.product-price-row {
gap: 5px;
}
.product-price-row strong {
font-size: 10px;
}
.product-price-row del {
font-size: 8px;
}
.add-to-cart-button {
margin-top: 8px;
    padding: 8px 0;
    font-size: 9px;
}
}
@media (max-width: 370px) {
.product-grid {
gap: 18px 9px;
}
.product-info h3 {
font-size: 10px;
}
.product-price-row strong {
font-size: 9px;
}
}


.product-card {
transition: box-shadow .28s ease, border-color .28s ease, background-color .28s ease;
}
.product-card:hover {
box-shadow: 0 15px 38px rgb(36 36 36 / 9%);
}
}
</style>
@endonce
@php($isSaved = in_array((int) $product->id, $savedProductIds ?? [], true))
<article class="product-card {{ $modifier ?? '' }}" data-product-card>
    <div class="product-image-wrap">
        <a class="product-image-link" href="{{ route('storefront.products.show', $product->slug) }}" aria-label="مشاهده {{ $product->name }}"><img src="{{ asset($product->image_path) }}" alt="{{ $product->image_alt ?: $product->name }}" width="800" height="1000" loading="lazy" decoding="async"></a>
        @if ($product->discount_percent > 0)<span class="discount-badge">{{ number_format($product->discount_percent) }}٪ تخفیف</span>@endif
        @if ($tagOverride ?? $product->badge)<span class="product-tag">{{ $tagOverride ?? $product->badge }}</span>@endif
        <form action="{{ route('wishlist.store', $product->slug) }}" method="POST">@csrf<button class="product-wishlist {{ $isSaved ? 'is-saved' : '' }}" type="submit" aria-label="{{ $isSaved ? 'حذف از علاقه‌مندی‌ها' : 'افزودن به علاقه‌مندی‌ها' }}" aria-pressed="{{ $isSaved ? 'true' : 'false' }}"><x-icon name="heart" /></button></form>
    </div>
    <div class="product-info"><span class="product-category">{{ $product->category->name }}</span><h3><a href="{{ route('storefront.products.show', $product->slug) }}">{{ $product->name }}</a></h3><div class="product-price-row"><strong>{{ number_format($product->price) }} تومان</strong>@if($product->compare_at_price)<del>{{ number_format($product->compare_at_price) }} تومان</del>@endif</div><a class="add-to-cart-button" href="{{ route('storefront.products.show', $product->slug) }}">مشاهده و انتخاب <x-icon name="arrow" /></a></div>
</article>
