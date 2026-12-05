@once
<style>
.mobile-bottom-nav {
    display: none;
}

@media (max-width: 760px) {

    body {
        padding-bottom: calc(78px + env(safe-area-inset-bottom));
    }

    .mobile-bottom-nav {
        position: fixed;
        z-index: 110;
        right: 12px;
        bottom: calc(8px + env(safe-area-inset-bottom));
        left: 12px;
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        align-items: center;
        min-height: 64px;
        padding: 6px;
        border: 1px solid rgb(224 228 218 / 92%);
        border-radius: 21px;
        background: rgb(251 250 246 / 96%);
        box-shadow: 0 12px 35px rgb(34 49 37 / 13%);
        -webkit-backdrop-filter: blur(18px);
        backdrop-filter: blur(18px);
    }

    .mobile-bottom-nav a,
    .mobile-bottom-nav button {
        position: relative;
        display: flex;
        min-width: 0;
        min-height: 50px;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        padding: 4px 2px;
        border: 0;
        border-radius: 14px;
        background: transparent;
        color: #788073;
        font: inherit;
        font-size: 9px;
        font-weight: 650;
        text-decoration: none;
        cursor: pointer;
        -webkit-tap-highlight-color: transparent;
        transition: color .2s ease, background .2s ease,
                    transform .2s ease;
    }

    .mobile-bottom-nav a:active,
    .mobile-bottom-nav button:active {
        transform: scale(.96);
    }

    .mobile-bottom-nav a .icon,
    .mobile-bottom-nav button .icon {
        width: 20px;
        height: 20px;
    }

    .mobile-bottom-nav a[aria-current="page"],
    body[data-page="category"] .mobile-bottom-nav [data-nav="categories"],
    body[data-page="search"] .mobile-bottom-nav [data-nav="search"] {
        background: #EDF1E8;
        color: #344A37;
    }

    .mobile-bottom-nav .nav-badge,
    .mobile-bottom-nav .cart-count {
        position: absolute;
        top: 1px;
        left: calc(50% - 19px);
        display: grid;
        min-width: 16px;
        height: 16px;
        padding: 0 4px;
        place-items: center;
        border: 2px solid #FBFAF6;
        border-radius: 99px;
        background: #526341;
        color: #fff;
        font-size: 8px;
        font-weight: 800;
        line-height: 1;
    }

    .mobile-bottom-nav .cart-count[hidden],
    .mobile-bottom-nav .nav-badge[hidden] {
        display: none;
    }
}

@media (prefers-reduced-motion: reduce) {
    .mobile-bottom-nav a,
    .mobile-bottom-nav button {
        transition: none !important;
    }
}
</style>
@endonce

<nav class="mobile-bottom-nav" aria-label="دسترسی سریع موبایل">

    <a href="{{ route('storefront.home') }}"
       data-nav="home"
       @if(request()->routeIs('storefront.home')) aria-current="page" @endif>
        <x-icon name="home" />
        <span>خانه</span>
    </a>

    <button type="button"
            data-nav="categories"
            data-mobile-menu-open
            aria-controls="mobile-menu"
            aria-expanded="false"
            aria-label="باز کردن دسته‌بندی‌ها">
        <x-icon name="grid-2x2" />
        <span>دسته‌ها</span>
    </button>

    <button type="button"
            data-nav="search"
            data-mobile-search-open
            aria-haspopup="dialog"
            aria-label="جست‌وجوی محصولات">
        <x-icon name="search" />
        <span>جست‌وجو</span>
    </button>

    <a href="{{ route('wishlist.index') }}"
       data-nav="wishlist"
       @if(request()->routeIs('wishlist.*')) aria-current="page" @endif>
        <x-icon name="heart" />
        <span>علاقه‌مندی</span>
    </a>

    <a href="{{ route('cart.index') }}"
       data-nav="cart"
       @if(request()->routeIs('cart.*')) aria-current="page" @endif>
        <x-icon name="shopping-bag" />
        <span>سبد خرید</span>

        @if(isset($cartCount) && $cartCount > 0)
            <b class="cart-count">
                {{ $cartCount > 99 ? '99+' : $cartCount }}
            </b>
        @endif
    </a>

</nav>
