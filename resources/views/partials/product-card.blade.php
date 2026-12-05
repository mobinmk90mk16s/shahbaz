@once
<style>
@layer components {

    .product-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 24px 18px;
    }

    .product-card {
        display: flex;
        min-width: 0;
        flex-direction: column;
        overflow: hidden;
        border: 1px solid var(--line, #E4E7DC);
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 2px 8px rgb(38 51 41 / 3%);
        transition:
            transform .28s cubic-bezier(.22,.68,0,1),
            border-color .28s ease,
            box-shadow .28s ease;
    }

    .product-card:hover {
        transform: translateY(-4px);
        border-color: #C7D0BE;
        box-shadow: 0 16px 34px -20px rgb(38 51 41 / 25%);
    }

    /* Product image */

    .product-image-wrap {
        position: relative;
        overflow: hidden;
        aspect-ratio: 4 / 5;
        background: #F0F1E9;
        isolation: isolate;
    }

    .product-image-link {
        display: block;
        width: 100%;
        height: 100%;
    }

    .product-image-wrap > .product-image-link img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .7s cubic-bezier(.2,.7,.2,1);
    }

    .product-card:hover .product-image-wrap > .product-image-link img {
        transform: scale(1.045);
    }

    /* Discount badge */

    .discount-badge {
        position: absolute;
        top: 11px;
        right: 11px;
        z-index: 2;
        padding: 5px 8px;
        border: 1px solid rgb(255 255 255 / 28%);
        border-radius: 999px;
        background: #354936;
        color: #fff;
        font-size: 9px;
        font-weight: 700;
        line-height: 1.4;
    }

    .product-tag {
        position: absolute;
        right: 11px;
        bottom: 11px;
        z-index: 2;
        max-width: calc(100% - 22px);
        overflow: hidden;
        padding: 5px 9px;
        border: 1px solid rgb(255 255 255 / 64%);
        border-radius: 999px;
        background: rgb(251 250 246 / 92%);
        color: #44543D;
        font-size: 8px;
        font-weight: 700;
        text-overflow: ellipsis;
        white-space: nowrap;
        backdrop-filter: blur(8px);
    }

    /* Wishlist button */

    .product-wishlist {
        position: absolute;
        top: 10px;
        left: 10px;
        z-index: 3;
        display: grid;
        width: 36px;
        height: 36px;
        place-items: center;
        border: 1px solid rgb(228 231 220 / 90%);
        border-radius: 50%;
        background: rgb(255 255 255 / 94%);
        color: #4A5942;
        cursor: pointer;
        box-shadow: 0 4px 12px rgb(30 45 34 / 8%);
        transition:
            background .2s ease,
            color .2s ease,
            transform .2s ease,
            border-color .2s ease;
    }

    .product-wishlist:hover {
        transform: scale(1.07);
        border-color: #879777;
    }

    .product-wishlist .icon {
        width: 17px;
        height: 17px;
    }

    .product-wishlist.is-saved {
        border-color: #526341;
        background: #526341;
        color: #fff;
    }

    .product-wishlist.is-saved .icon {
        fill: currentColor;
    }

    /* Product information */

    .product-info {
        display: flex;
        flex: 1 1 auto;
        flex-direction: column;
        align-items: stretch;
        padding: 13px 13px 11px;
    }

    .product-category {
        overflow: hidden;
        color: #899083;
        font-size: 9px;
        font-weight: 500;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .product-info h3 {
        min-height: 44px;
        margin: 4px 0 8px;
        color: #29372D;
        font-size: 12px;
        font-weight: 750;
        line-height: 1.85;
    }

    .product-info h3 a {
        color: inherit;
        text-decoration: none;
        transition: color .2s ease;
    }

    .product-info h3 a:hover {
        color: #65764C;
    }

    /* Prices */

    .product-price-row {
        display: flex;
        min-height: 25px;
        flex-wrap: wrap;
        align-items: baseline;
        gap: 6px 9px;
    }

    .product-price-row strong {
        color: #344A37;
        font-size: 12px;
        font-weight: 850;
    }

    .product-price-row del {
        color: #9A9F93;
        font-size: 9px;
    }

    /* Product action */

    .add-to-cart-button {
        display: flex;
        min-height: 40px;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        width: 100%;
        margin-top: auto;
        padding: 9px 2px 2px;
        border: 0;
        border-top: 1px solid #ECEFE7;
        background: transparent;
        color: #526341;
        font-size: 10px;
        font-weight: 800;
        text-align: right;
        text-decoration: none;
        cursor: pointer;
        transition: color .2s ease, padding .2s ease;
    }

    .add-to-cart-button:hover {
        padding-inline: 5px;
        color: #293D30;
    }

    .add-to-cart-button .icon {
        width: 16px;
        height: 16px;
        flex: 0 0 auto;
    }

    /* Tablet */

    @media (max-width: 1000px) {
        .product-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px 14px;
        }
    }

    /* Mobile */

    @media (max-width: 680px) {
        .product-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px 10px;
        }

        .product-card {
            border-radius: 14px;
        }

        .product-image-wrap {
            aspect-ratio: 4 / 5.2;
        }

        .discount-badge {
            top: 7px;
            right: 7px;
            padding: 4px 6px;
            font-size: 7px;
        }

        .product-tag {
            right: 7px;
            bottom: 7px;
            max-width: calc(100% - 14px);
            padding: 4px 6px;
            font-size: 7px;
        }

        .product-wishlist {
            top: 7px;
            left: 7px;
            width: 30px;
            height: 30px;
        }

        .product-wishlist .icon {
            width: 15px;
            height: 15px;
        }

        .product-info {
            padding: 9px 9px 8px;
        }

        .product-category {
            font-size: 8px;
        }

        .product-info h3 {
            min-height: 40px;
            margin: 3px 0 5px;
            font-size: 10px;
            line-height: 1.8;
        }

        .product-price-row {
            gap: 4px;
        }

        .product-price-row strong {
            font-size: 10px;
        }

        .product-price-row del {
            font-size: 8px;
        }

        .add-to-cart-button {
            min-height: 35px;
            margin-top: 6px;
            padding-top: 7px;
            font-size: 9px;
        }

        .add-to-cart-button .icon {
            width: 14px;
            height: 14px;
        }
    }

    @media (max-width: 360px) {
        .product-grid {
            gap: 18px 8px;
        }

        .product-info {
            padding-inline: 7px;
        }

        .product-info h3 {
            font-size: 9px;
        }

        .product-price-row strong {
            font-size: 9px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .product-card,
        .product-image-wrap img,
        .product-wishlist,
        .add-to-cart-button {
            transition: none !important;
        }
    }
}
</style>
@endonce

@php($isSaved = in_array((int) $product->id, $savedProductIds ?? [], true))

<article class="product-card {{ $modifier ?? '' }}" data-product-card>

    <div class="product-image-wrap">

        <a class="product-image-link"
           href="{{ route('storefront.products.show', $product->slug) }}"
           aria-label="مشاهده {{ $product->name }}">

            <img src="{{ asset($product->image_path) }}"
                 alt="{{ $product->image_alt ?: $product->name }}"
                 width="800"
                 height="1000"
                 loading="lazy"
                 decoding="async">
        </a>

        @if ($product->discount_percent > 0)
            <span class="discount-badge">
                {{ number_format($product->discount_percent) }}٪ تخفیف
            </span>
        @endif

        @if ($tagOverride ?? $product->badge)
            <span class="product-tag">
                {{ $tagOverride ?? $product->badge }}
            </span>
        @endif

        <form action="{{ route('wishlist.store', $product->slug) }}"
              method="POST">

            @csrf

            <button class="product-wishlist {{ $isSaved ? 'is-saved' : '' }}"
                    type="submit"
                    aria-label="{{ $isSaved ? 'حذف از علاقه‌مندی‌ها' : 'افزودن به علاقه‌مندی‌ها' }}"
                    aria-pressed="{{ $isSaved ? 'true' : 'false' }}">

                <x-icon name="heart" />
            </button>
        </form>
    </div>

    <div class="product-info">

        <span class="product-category">
            {{ $product->category->name }}
        </span>

        <h3>
            <a href="{{ route('storefront.products.show', $product->slug) }}">
                {{ $product->name }}
            </a>
        </h3>

        <div class="product-price-row">

            <strong>
                {{ number_format($product->price) }} تومان
            </strong>

            @if($product->compare_at_price)
                <del>
                    {{ number_format($product->compare_at_price) }} تومان
                </del>
            @endif

        </div>

        <a class="add-to-cart-button"
           href="{{ route('storefront.products.show', $product->slug) }}">

            مشاهده و انتخاب
            <x-icon name="arrow" />
        </a>

    </div>
</article>
