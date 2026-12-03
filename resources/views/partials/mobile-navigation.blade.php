@once

<style>
/* SHAHBAZ inline styles: mobile bottom navigation — rebuilt. */

/* Hidden by default (desktop) */
.mobile-bottom-nav {
  display: none;
}

@media (max-width: 760px) {
  .mobile-bottom-nav {
    position: fixed;
    z-index: 100;
    right: 0;
    bottom: 0;
    left: 0;
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    align-items: end;
    min-height: calc(64px + env(safe-area-inset-bottom));
    padding: 6px 6px calc(6px + env(safe-area-inset-bottom));
    border-top: 1px solid #D9DAD2;
    background: rgb(250 250 247 / 97%);
    -webkit-backdrop-filter: blur(16px);
    backdrop-filter: blur(16px);
    box-shadow: 0 -8px 24px -16px rgb(36 36 36 / 18%);
  }

  .mobile-bottom-nav a {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 3px;
    min-width: 0;
    min-height: 52px;
    padding: 4px 2px;
    color: #747A71;
    font-size: 9px;
    font-weight: 600;
    text-decoration: none;
    letter-spacing: -.01em;
    transition: color .2s ease;
  }

  .mobile-bottom-nav a:hover,
  .mobile-bottom-nav a:focus-visible {
    color: var(--olive, #354638);
    outline: none;
  }

  .mobile-bottom-nav a .icon {
    width: 20px;
    height: 20px;
    transition: transform .22s var(--ease, cubic-bezier(.22,.68,0,1));
  }

  /* Active link (based on data-page on <body>) */
  body[data-page="home"] .mobile-bottom-nav a[data-nav="home"],
  body[data-page="search"] .mobile-bottom-nav a[data-nav="search"],
  body[data-page="wishlist"] .mobile-bottom-nav a[data-nav="wishlist"],
  body[data-page="cart"] .mobile-bottom-nav a[data-nav="cart"],
  body[data-page="account"] .mobile-bottom-nav a[data-nav="account"] {
    color: var(--espresso, #242424);
  }
  body[data-page="home"] .mobile-bottom-nav a[data-nav="home"] .icon,
  body[data-page="search"] .mobile-bottom-nav a[data-nav="search"] .icon,
  body[data-page="wishlist"] .mobile-bottom-nav a[data-nav="wishlist"] .icon,
  body[data-page="cart"] .mobile-bottom-nav a[data-nav="cart"] .icon,
  body[data-page="account"] .mobile-bottom-nav a[data-nav="account"] .icon {
    transform: translateY(-1px) scale(1.08);
  }

  /* Home — elevated center button */
  .mobile-bottom-nav a[data-nav="home"] {
    transform: translateY(-10px);
    color: var(--espresso, #242424);
  }
  .mobile-bottom-nav a[data-nav="home"] .icon {
    display: grid;
    width: 46px;
    height: 46px;
    place-items: center;
    margin-bottom: -2px;
    border: 4px solid var(--ivory, #FAFAF7);
    border-radius: 50%;
    background: var(--espresso, #242424);
    color: var(--warm-beige, #D1C2A8);
    box-shadow: 0 4px 14px -4px rgb(36 36 36 / 30%);
    padding: 9px;
  }
  .mobile-bottom-nav a[data-nav="home"] span {
    font-size: 8px;
    font-weight: 700;
  }

  /* Badge for cart count */
  .mobile-bottom-nav .cart-count,
  .mobile-bottom-nav .nav-badge {
    position: absolute;
    top: 2px;
    left: calc(50% - 18px);
    display: grid;
    min-width: 16px;
    height: 16px;
    padding: 0 4px;
    place-items: center;
    border-radius: 8px;
    background: var(--terracotta, #B5443A);
    color: #fff;
    font-size: 9px;
    font-weight: 700;
    line-height: 1;
    box-shadow: 0 2px 6px -2px rgb(181 68 58 / 50%);
  }
  .mobile-bottom-nav .cart-count[hidden],
  .mobile-bottom-nav .nav-badge[hidden] {
    display: none;
  }
}

/* Reduced motion */
@media (prefers-reduced-motion: reduce) {
  .mobile-bottom-nav a,
  .mobile-bottom-nav a .icon {
    transition: none !important;
  }
}
</style>

@endonce

<nav class="mobile-bottom-nav" aria-label="دسترسی سریع موبایل">
  <a href="{{ route('storefront.home') }}" data-nav="home" @if(request()->routeIs('storefront.home')) aria-current="page" @endif>
    <x-icon name="home" />
    <span>خانه</span>
  </a>
  <a href="{{ route('storefront.search') }}" data-nav="search" @if(request()->routeIs('storefront.search')) aria-current="page" @endif>
    <x-icon name="search" />
    <span>جست‌وجو</span>
  </a>
  <a href="{{ route('wishlist.index') }}" data-nav="wishlist" @if(request()->routeIs('wishlist.*')) aria-current="page" @endif>
    <x-icon name="heart" />
    <span>علاقه‌مندی</span>
  </a>
  <a href="{{ route('cart.index') }}" data-nav="cart" @if(request()->routeIs('cart.*')) aria-current="page" @endif>
    <x-icon name="bag" />
    <span>سبد خرید</span>
    @if(isset($cartCount) && $cartCount > 0)
      <b class="cart-count">{{ $cartCount > 99 ? '99+' : $cartCount }}</b>
    @endif
  </a>
  <a href="{{ route('account.index') }}" data-nav="account" @if(request()->routeIs('account.*')) aria-current="page" @endif>
    <x-icon name="user" />
    <span>حساب</span>
  </a>
</nav>