@once
<style>
@layer components {

/* =========================================
   SHAHBAZ PREMIUM PRODUCT GRID
========================================= */

.product-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    align-items: stretch;
    gap: 25px 19px;
}


/* =========================================
   PRODUCT CARD
========================================= */

.product-card {
    --product-olive: #354638;
    --product-olive-dark: #29392D;
    --product-olive-soft: #EDF1E9;
    --product-cream: #F5F2E9;
    --product-text: #292D25;
    --product-muted: #858B7E;
    --product-line: #E8E8DF;

    position: relative;

    display: flex;
    min-width: 0;

    flex-direction: column;
    overflow: hidden;

    border: 1px solid var(--product-line);
    border-radius: 20px;

    background: #FFFEFA;

    box-shadow:
        0 2px 7px rgb(41 45 37 / 3%),
        0 8px 22px rgb(41 45 37 / 2%);

    isolation: isolate;

    animation: shahbaz-product-enter .48s
        cubic-bezier(.22, .68, 0, 1) both;

    transition:
        transform .32s cubic-bezier(.22, .68, 0, 1),
        border-color .32s ease,
        box-shadow .32s ease;
}

/* Subtle entrance stagger */

.product-card:nth-child(2) {
    animation-delay: .04s;
}

.product-card:nth-child(3) {
    animation-delay: .08s;
}

.product-card:nth-child(4) {
    animation-delay: .12s;
}

.product-card:nth-child(n + 5) {
    animation-delay: 0s;
}

@keyframes shahbaz-product-enter {
    from {
        opacity: 0;
        transform: translateY(9px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}


/* Desktop hover */

@media (hover: hover) and (pointer: fine) {

    .product-card:hover {
        transform: translateY(-5px);

        border-color: #CBD5C4;

        box-shadow:
            0 5px 13px rgb(41 45 37 / 4%),
            0 18px 35px rgb(41 45 37 / 8%);
    }

}


/* =========================================
   PRODUCT IMAGE
========================================= */

.product-image-wrap {
    position: relative;

    overflow: hidden;
    isolation: isolate;

    aspect-ratio: 4 / 4.9;

    background: #F0F1E9;
}

.product-image-link {
    position: absolute;
    inset: 0;

    display: block;

    width: 100%;
    height: 100%;

    overflow: hidden;
}

.product-image-wrap > .product-image-link img {
    display: block;

    width: 100%;
    height: 100%;

    object-fit: cover;
    object-position: center;

    transform: translateZ(0);

    transition:
        transform .65s cubic-bezier(.2, .7, .2, 1),
        filter .35s ease;
}

@media (hover: hover) and (pointer: fine) {

    .product-card:hover .product-image-wrap > .product-image-link img {
        transform: scale(1.055);
    }

}


/* Image bottom gradient */

.product-image-wrap::after {
    position: absolute;
    z-index: 1;

    right: 0;
    bottom: 0;
    left: 0;

    height: 25%;

    background: linear-gradient(
        to top,
        rgb(25 34 27 / 9%),
        transparent
    );

    content: "";
    pointer-events: none;
}


/* =========================================
   DISCOUNT BADGE
========================================= */

.discount-badge {
    position: absolute;
    z-index: 3;

    top: 12px;
    right: 12px;

    display: inline-flex;
    align-items: center;
    justify-content: center;

    min-height: 27px;

    padding: 5px 10px;

    border: 1px solid rgb(255 255 255 / 28%);
    border-radius: 8px;

    background: #354638;
    color: #FFFFFF;

    font-size: 9px;
    font-weight: 800;
    line-height: 1.4;

    box-shadow: 0 3px 9px rgb(35 54 38 / 15%);
}


/* =========================================
   PRODUCT TAG
========================================= */

.product-tag {
    position: absolute;
    z-index: 3;

    right: 12px;
    bottom: 12px;

    display: inline-flex;
    align-items: center;

    max-width: calc(100% - 24px);

    overflow: hidden;

    padding: 6px 10px;

    border: 1px solid rgb(255 255 255 / 70%);
    border-radius: 8px;

    background: #F8F7F1;
    color: #354638;

    font-size: 9px;
    font-weight: 750;

    text-overflow: ellipsis;
    white-space: nowrap;
}


/* =========================================
   WISHLIST
========================================= */

.product-wishlist-form {
    position: absolute;
    z-index: 4;

    top: 11px;
    left: 11px;

    margin: 0;
}

.product-wishlist {
    position: relative;

    display: grid;

    width: 39px;
    height: 39px;

    place-items: center;

    border: 1px solid rgb(229 231 222 / 95%);
    border-radius: 13px;

    background: #FFFEFA;
    color: #596653;

    cursor: pointer;

    box-shadow:
        0 3px 10px rgb(30 45 34 / 8%);

    transition:
        background .22s ease,
        color .22s ease,
        transform .22s cubic-bezier(.22, .68, 0, 1),
        border-color .22s ease,
        box-shadow .22s ease;

    -webkit-tap-highlight-color: transparent;
}

.product-wishlist .icon {
    width: 18px;
    height: 18px;

    stroke-width: 1.9;

    transition:
        transform .22s ease,
        fill .22s ease;
}

.product-wishlist:hover {
    transform: scale(1.06);

    border-color: #A5B199;

    box-shadow: 0 5px 13px rgb(30 45 34 / 12%);
}

.product-wishlist:active {
    transform: scale(.90);
}

.product-wishlist.is-saved {
    border-color: #526341;

    background: #526341;
    color: #FFFFFF;

    box-shadow: 0 4px 12px rgb(53 70 56 / 18%);
}

.product-wishlist.is-saved .icon {
    fill: currentColor;
    transform: scale(1.06);
}

.product-wishlist:focus-visible {
    outline: 2px solid #354638;
    outline-offset: 3px;
}


/* =========================================
   PRODUCT INFORMATION
========================================= */

.product-info {
    display: flex;

    min-width: 0;
    flex: 1 1 auto;

    flex-direction: column;
    align-items: stretch;

    padding: 15px 14px 13px;
}


/* Category */

.product-category {
    display: flex;
    align-items: center;
    gap: 6px;

    min-height: 17px;

    overflow: hidden;

    color: #838B7C;

    font-size: 9px;
    font-weight: 650;

    text-overflow: ellipsis;
    white-space: nowrap;
}

.product-category::before {
    display: block;

    width: 6px;
    height: 6px;

    flex: 0 0 auto;

    border-radius: 50%;

    background: #91A083;

    content: "";
}


/* Product title */

.product-info h3 {
    display: -webkit-box;

    min-height: 48px;
    max-height: 48px;

    margin: 5px 0 11px;

    overflow: hidden;

    color: #29372D;

    font-size: 12px;
    font-weight: 800;
    line-height: 1.9;

    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
}

.product-info h3 a {
    color: inherit;

    text-decoration: none;

    transition: color .2s ease;
}

.product-info h3 a:hover {
    color: #65764C;
}


/* =========================================
   PRICING
========================================= */

.product-price-row {
    display: flex;

    min-height: 34px;

    flex-wrap: wrap;
    align-items: center;

    gap: 5px 9px;

    direction: rtl;
}

.product-price-row strong {
    display: inline-flex;
    align-items: baseline;
    gap: 4px;

    color: #354638;

    font-size: 13px;
    font-weight: 900;

    white-space: nowrap;
}

.product-price-row strong span {
    color: #737B6B;

    font-size: 9px;
    font-weight: 650;
}

.product-price-row del {
    color: #A0A397;

    font-size: 9px;
    font-weight: 550;

    white-space: nowrap;
}


/* =========================================
   PRODUCT ACTION
========================================= */

.add-to-cart-button {
    display: flex;

    width: 100%;
    min-height: 43px;

    align-items: center;
    justify-content: space-between;
    gap: 8px;

    margin-top: auto;
    padding: 7px 10px;

    border: 1px solid #E5EADF;
    border-radius: 12px;

    background: #F0F3ED;
    color: #354638;

    font-size: 10px;
    font-weight: 800;

    text-align: right;
    text-decoration: none;

    cursor: pointer;

    transition:
        background .23s ease,
        color .23s ease,
        border-color .23s ease,
        transform .23s ease,
        box-shadow .23s ease;
}

.add-to-cart-button > span {
    display: flex;
    align-items: center;
    gap: 7px;
}

.add-to-cart-button .action-icon {
    display: grid;

    width: 27px;
    height: 27px;

    flex: 0 0 auto;

    place-items: center;

    border-radius: 9px;

    background: #FFFFFF;
    color: #354638;

    transition:
        background .23s ease,
        color .23s ease,
        transform .23s ease;
}

.add-to-cart-button .icon {
    width: 15px;
    height: 15px;
}

.add-to-cart-button:hover {
    border-color: #354638;

    background: #354638;
    color: #FFFFFF;

    box-shadow: 0 5px 13px rgb(53 70 56 / 13%);
}

.add-to-cart-button:hover .action-icon {
    background: rgb(255 255 255 / 17%);
    color: #FFFFFF;

    transform: translateX(-2px);
}

.add-to-cart-button:active {
    transform: scale(.98);
}

.add-to-cart-button:focus-visible {
    outline: 2px solid #354638;
    outline-offset: 3px;
}


/* =========================================
   PRODUCT LINKS
========================================= */

.product-image-link:focus-visible {
    outline: 3px solid #354638;
    outline-offset: -4px;
}


/* =========================================
   TABLET
========================================= */

@media (max-width: 1000px) {

    .product-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 21px 14px;
    }

}


/* =========================================
   MOBILE
========================================= */

@media (max-width: 680px) {

    .product-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 21px 11px;
    }

    .product-card {
        border-radius: 15px;

        box-shadow:
            0 2px 7px rgb(41 45 37 / 3%),
            0 5px 15px rgb(41 45 37 / 2%);
    }

    .product-image-wrap {
        aspect-ratio: 4 / 5.1;
    }


    /* Mobile Discount */

    .discount-badge {
        top: 8px;
        right: 8px;

        min-height: 23px;

        padding: 4px 7px;

        border-radius: 7px;

        font-size: 7px;
    }


    /* Mobile Tag */

    .product-tag {
        right: 8px;
        bottom: 8px;

        max-width: calc(100% - 16px);

        padding: 4px 7px;

        border-radius: 7px;

        font-size: 7px;
    }


    /* Mobile Wishlist */

    .product-wishlist-form {
        top: 8px;
        left: 8px;
    }

    .product-wishlist {
        width: 33px;
        height: 33px;

        border-radius: 11px;
    }

    .product-wishlist .icon {
        width: 16px;
        height: 16px;
    }


    /* Mobile Information */

    .product-info {
        padding: 10px 9px 9px;
    }

    .product-category {
        min-height: 15px;
        gap: 5px;

        font-size: 8px;
    }

    .product-category::before {
        width: 5px;
        height: 5px;
    }

    .product-info h3 {
        min-height: 43px;
        max-height: 43px;

        margin: 4px 0 7px;

        font-size: 10px;
        line-height: 1.9;
    }


    /* Mobile Prices */

    .product-price-row {
        min-height: 29px;
        gap: 4px 6px;
    }

    .product-price-row strong {
        gap: 3px;
        font-size: 10.5px;
    }

    .product-price-row strong span {
        font-size: 8px;
    }

    .product-price-row del {
        font-size: 8px;
    }


    /* Mobile Action */

    .add-to-cart-button {
        min-height: 38px;

        margin-top: 7px;
        padding: 5px 7px;

        border-radius: 10px;

        font-size: 9px;
    }

    .add-to-cart-button .action-icon {
        width: 24px;
        height: 24px;

        border-radius: 8px;
    }

    .add-to-cart-button .icon {
        width: 13px;
        height: 13px;
    }

}


/* =========================================
   SMALL MOBILE
========================================= */

@media (max-width: 360px) {

    .product-grid {
        gap: 17px 8px;
    }

    .product-card {
        border-radius: 13px;
    }

    .product-info {
        padding: 9px 7px 8px;
    }

    .product-info h3 {
        font-size: 9px;
    }

    .product-price-row strong {
        font-size: 9.5px;
    }

    .add-to-cart-button {
        font-size: 8px;
    }

}


/* =========================================
   ACCESSIBILITY
========================================= */

@media (prefers-reduced-motion: reduce) {

    .product-card,
    .product-image-wrap img,
    .product-wishlist,
    .product-wishlist .icon,
    .add-to-cart-button,
    .add-to-cart-button .action-icon {
        animation: none !important;
        transition: none !important;
    }

    .product-card {
        opacity: 1;
    }

}

}
</style>
@endonce


{{-- =========================================
     PRODUCT DATA
========================================= --}}

@php
    $isSaved = in_array(
        (int) $product->id,
        $savedProductIds ?? [],
        true
    );

    $productTag = $tagOverride ?? $product->badge;
@endphp


{{-- =========================================
     PRODUCT CARD
========================================= --}}

<article
    class="product-card {{ $modifier ?? '' }}"
    data-product-card
>

    {{-- Product Image --}}
    <div class="product-image-wrap">

        <a
            class="product-image-link"
            href="{{ route('storefront.products.show', $product->slug) }}"
            aria-label="مشاهده {{ $product->name }}"
        >

            <img
                src="{{ asset($product->image_path) }}"
                alt="{{ $product->image_alt ?: $product->name }}"
                width="800"
                height="1000"
                loading="lazy"
                decoding="async"
            >

        </a>


        {{-- Discount --}}
        @if($product->discount_percent > 0)

            <span class="discount-badge">
                {{ number_format($product->discount_percent) }}٪ تخفیف
            </span>

        @endif


        {{-- Product Tag --}}
        @if($productTag)

            <span class="product-tag">
                {{ $productTag }}
            </span>

        @endif


        {{-- Wishlist --}}
        <form
            class="product-wishlist-form"
            action="{{ route('wishlist.store', $product->slug) }}"
            method="POST"
        >

            @csrf

            <button
                class="product-wishlist {{ $isSaved ? 'is-saved' : '' }}"
                type="submit"
                aria-label="{{ $isSaved ? 'حذف از علاقه‌مندی‌ها' : 'افزودن به علاقه‌مندی‌ها' }}"
                aria-pressed="{{ $isSaved ? 'true' : 'false' }}"
                title="{{ $isSaved ? 'علاقه‌مندی‌ها' : 'افزودن به علاقه‌مندی‌ها' }}"
            >

                <x-icon name="heart" />

            </button>

        </form>

    </div>


    {{-- Product Information --}}
    <div class="product-info">


        {{-- Category --}}
        @if($product->category)

            <span class="product-category">
                {{ $product->category->name }}
            </span>

        @endif


        {{-- Product Name --}}
        <h3>

            <a href="{{ route('storefront.products.show', $product->slug) }}">
                {{ $product->name }}
            </a>

        </h3>


        {{-- Pricing --}}
        <div class="product-price-row">

            <strong>
                {{ number_format($product->price) }}
                <span>تومان</span>
            </strong>


            @if($product->compare_at_price)

                <del>
                    {{ number_format($product->compare_at_price) }} تومان
                </del>

            @endif

        </div>


        {{-- Product Action --}}
        <a
            class="add-to-cart-button"
            href="{{ route('storefront.products.show', $product->slug) }}"
            aria-label="مشاهده و انتخاب {{ $product->name }}"
        >

            <span>
                مشاهده و انتخاب
            </span>

            <span class="action-icon">
                <x-icon name="arrow" />
            </span>

        </a>


    </div>

</article>
