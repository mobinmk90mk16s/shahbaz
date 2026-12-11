
@once
<style>
.mobile-bottom-nav {
    display: none;
}

@media (max-width: 760px) {

    body {
        padding-bottom: calc(78px + env(safe-area-inset-bottom));
    }

    /* Main Navigation */
    .mobile-bottom-nav {
        position: fixed;
        z-index: 110;
        right: 12px;
        left: 12px;
        bottom: calc(8px + env(safe-area-inset-bottom));

        display: grid;
        direction: rtl;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        align-items: center;

        min-height: 62px;
        padding: 3px 5px;

        background: #FBFAF6;
        border: 1px solid #E5E2D9;
        border-radius: 20px;

        box-shadow:
            0 6px 22px rgb(41 45 37 / 10%),
            0 1px 3px rgb(41 45 37 / 4%);
    }

    /* Navigation Items */
    .mobile-bottom-nav a,
    .mobile-bottom-nav button {
        position: relative;

        display: flex;
        min-width: 0;
        height: 54px;

        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;

        padding: 2px;
        border: 0;
        border-radius: 12px;

        background: transparent;
        color: #62685D;

        font-family: inherit;
        font-size: 9px;
        font-weight: 700;
        line-height: 1.4;

        text-decoration: none;
        cursor: pointer;

        -webkit-tap-highlight-color: transparent;

        transition:
            color .18s ease,
            background .18s ease,
            transform .18s ease;
    }

    .mobile-bottom-nav a:active,
    .mobile-bottom-nav button:active {
        transform: scale(.94);
    }

    /* Regular Icons */
    .mobile-bottom-nav > a:not(.home-item) .icon,
    .mobile-bottom-nav > button .icon {
        width: 21px;
        height: 21px;
        stroke-width: 1.9;
    }

    /* Active Items */
    .mobile-bottom-nav a[aria-current="page"]:not(.home-item) {
        color: #354638;
    }

    /* Center Home */
    .mobile-bottom-nav .home-item {
        position: relative;

        height: 54px;
        justify-content: flex-end;
        padding-bottom: 1px;

        overflow: visible;
    }

    /* Home Circle */
    .mobile-bottom-nav .home-circle {
        position: absolute;
        z-index: 2;
        top: -25px;

        display: flex;
        align-items: center;
        justify-content: center;

        width: 56px;
        height: 56px;

        border: 4px solid #FBFAF6;
        border-radius: 50%;

        background: #354638;
        color: #FFFFFF;

        box-shadow:
            0 5px 13px rgb(41 54 39 / 20%),
            0 0 0 1px rgb(53 70 56 / 8%);

        transition: transform .18s ease;
    }

    /* Real Home SVG */
    .mobile-bottom-nav .home-circle svg {
        display: block;
        width: 25px;
        height: 25px;

        fill: none;
        stroke: currentColor;
        stroke-width: 1.9;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .mobile-bottom-nav .home-item:active .home-circle {
        transform: scale(.93);
    }

    /* Home Label */
    .mobile-bottom-nav .home-label {
        display: block;
        position: relative;
        z-index: 3;

        margin-top: 1px;

        color: #354638;
        font-size: 10px;
        font-weight: 850;
        line-height: 1.5;

        white-space: nowrap;
    }

    /* Cart Badge */
    .mobile-bottom-nav .cart-count {
        position: absolute;
        z-index: 4;
        top: 0;
        left: calc(50% - 19px);

        display: grid;
        min-width: 17px;
        height: 17px;

        padding: 0 3px;
        place-items: center;

        border: 2px solid #FBFAF6;
        border-radius: 50%;

        background: #526341;
        color: #FFFFFF;

        font-size: 8px;
        font-weight: 800;
        line-height: 1;
    }

    .mobile-bottom-nav .cart-count[hidden] {
        display: none;
    }
}

/* Accessibility */
@media (prefers-reduced-motion: reduce) {
    .mobile-bottom-nav *,
    .mobile-bottom-nav *::before {
        transition: none !important;
    }
}
</style>
@endonce


<nav class="mobile-bottom-nav" aria-label="دسترسی سریع موبایل">

    {{-- Account --}}
    <a href="{{ route('account.index') }}"
       data-nav="account"
       @if(request()->routeIs('account.*')) aria-current="page" @endif>

        <x-icon name="user" />
        <span>حساب کاربری</span>
    </a>


    {{-- Search --}}
    <button type="button"
            data-nav="search"
            data-mobile-search-open
            aria-haspopup="dialog"
            aria-label="جست‌وجوی محصولات">

        <x-icon name="search" />
        <span>جست‌وجو</span>
    </button>


    {{-- Home --}}
    <a href="{{ route('storefront.home') }}"
       class="home-item"
       data-nav="home"
       @if(request()->routeIs('storefront.home')) aria-current="page" @endif>

        <span class="home-circle">

            <svg viewBox="0 0 24 24"
                 aria-hidden="true">

                <path d="M3 10.5L12 3L21 10.5" />

                <path d="M5.5 9.5V20H18.5V9.5" />

                <path d="M9.5 20V14H14.5V20" />

            </svg>

        </span>

        <span class="home-label">خانه</span>

    </a>


    {{-- Wishlist --}}
    <a href="{{ route('wishlist.index') }}"
       data-nav="wishlist"
       @if(request()->routeIs('wishlist.*')) aria-current="page" @endif>

        <x-icon name="heart" />
        <span>علاقه‌مندی</span>
    </a>


    {{-- Cart --}}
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
