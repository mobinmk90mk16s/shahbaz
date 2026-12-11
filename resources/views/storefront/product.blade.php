
@extends('layouts.storefront')

@section('title', $product->name.' | شهباز')
@section('description', $product->description)
@section('page-type', 'product')

@section('page-styles')
<style>
/* =========================================================
   SHAHBAZ — PRODUCT DETAIL
   ========================================================= */

:root {
    --prod-radius-lg: 24px;
    --prod-radius-md: 16px;
    --prod-radius-sm: 10px;
    --prod-ease: cubic-bezier(.22, .68, 0, 1);
    --prod-shadow: 0 14px 40px -18px rgb(36 36 36 / 22%);
}

/* Breadcrumb */

.container > .breadcrumb {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    margin: 0 0 20px;
    color: var(--muted);
    font-size: 11px;
}

.container > .breadcrumb a {
    color: var(--olive);
    transition: color .2s ease;
}

.container > .breadcrumb a:hover {
    color: var(--espresso);
}

.container > .breadcrumb span:last-child {
    color: var(--espresso);
    font-weight: 600;
}

/* Main product layout */

.product-detail {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(320px, .92fr);
    gap: clamp(28px, 5vw, 76px);
    align-items: start;
    padding-top: 8px;
    padding-bottom: 70px;
    direction: ltr;
}

.product-detail-image,
.product-detail-copy {
    direction: rtl;
}

/* Product image */

.product-detail-image.product-image-editorial {
    position: relative;
    overflow: hidden;
    border-radius: var(--prod-radius-lg);
    background: #F0F0EA;
    box-shadow: var(--prod-shadow);
    isolation: isolate;
}

.product-detail-image.product-image-editorial::after {
    position: absolute;
    z-index: 1;
    inset: 14px;
    border: 1px solid rgb(255 255 255 / 42%);
    border-radius: calc(var(--prod-radius-lg) - 8px);
    pointer-events: none;
    content: "";
}

.product-detail-image.product-image-editorial img {
    display: block;
    width: 100%;
    height: auto;
    max-height: 760px;
    aspect-ratio: 4 / 5;
    object-fit: cover;
    object-position: center;
    transition: transform 1s var(--prod-ease);
}

.product-detail-image.product-image-editorial:hover img {
    transform: scale(1.025);
}

.product-image-index,
.product-image-caption {
    position: absolute;
    z-index: 2;
    color: #fff;
    text-shadow: 0 1px 14px rgb(0 0 0 / 35%);
}

.product-image-index {
    top: 26px;
    left: 30px;
    direction: ltr;
    font-family: Georgia, serif;
    font-size: 10px;
    letter-spacing: .18em;
}

.product-image-caption {
    right: 30px;
    bottom: 26px;
    font-size: 10px;
}

/* Product information */

.product-detail-copy {
    max-width: 580px;
    padding-top: 12px;
}

.product-detail-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 6px;
    color: #9A9B92;
    font-size: 9px;
}

.product-detail-meta .eyebrow {
    padding: 4px 10px;
    border: 1px solid rgb(53 70 56 / 20%);
    border-radius: 999px;
    background: #F5F6F2;
    color: var(--olive);
    font-size: 10px;
    font-weight: 700;
}

.product-detail-meta > span:last-child {
    direction: ltr;
    color: #A5A69D;
    letter-spacing: .1em;
}

.product-detail-copy h1 {
    margin: 12px 0 14px;
    color: var(--espresso);
    font-size: clamp(26px, 3vw, 40px);
    font-weight: 700;
    letter-spacing: -.04em;
    line-height: 1.45;
}

.product-detail-description {
    max-width: 520px;
    margin: 0;
    color: #74776E;
    font-size: 12px;
    line-height: 2.3;
}

/* Price */

.detail-price {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin: 22px 0;
    padding-block: 16px;
    border-block: 1px solid #E9E9E3;
}

.detail-price strong {
    color: var(--olive);
    font-size: 22px;
    font-weight: 800;
}

.detail-price del {
    color: #A5A69D;
    font-size: 12px;
}

.detail-price > span {
    padding: 4px 10px;
    border-radius: 6px;
    background: #F0F2ED;
    color: var(--olive);
    font-size: 10px;
    font-weight: 700;
}

/* Buy form */

.product-buy-form {
    display: grid;
    gap: 20px;
    margin-top: 24px;
}

.choice-field {
    min-width: 0;
    padding: 0;
    border: 0;
}

.choice-field legend,
.detail-option > span {
    display: block;
    margin-bottom: 12px;
    padding: 0;
    color: #55594F;
    font-size: 11px;
    font-weight: 700;
}

/* Size options */

.size-option-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 12px;
}

.size-option-head > span {
    color: #65685F;
    font-size: 10px;
}

.size-guide-trigger {
    padding: 4px 0;
    border: 0;
    border-bottom: 1px solid #B8BBAF;
    background: transparent;
    color: var(--olive);
    font-size: 10px;
    cursor: pointer;
}

.size-guide-trigger:hover {
    border-color: var(--olive);
}

.size-guide-trigger span {
    margin-right: 4px;
    font-size: 13px;
}

.detail-size-options,
.color-options {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
}

.detail-size-choice {
    position: relative;
    display: inline-flex;
    min-width: 50px;
    min-height: 46px;
    align-items: center;
    justify-content: center;
    padding: 6px 14px;
    border: 1px solid #E4E5DE;
    border-radius: 9px;
    background: #fff;
    color: #5E6259;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all .18s ease;
}

.detail-size-choice:hover {
    border-color: #A7AD9F;
    transform: translateY(-1px);
}

.detail-size-choice input,
.color-chip input {
    position: absolute;
    width: 1px;
    height: 1px;
    opacity: 0;
    pointer-events: none;
}

.detail-size-choice:has(input:checked) {
    border-color: var(--olive);
    background: var(--olive);
    color: #fff;
}

.detail-size-choice input:focus-visible + span {
    outline: 2px solid var(--muted-gold);
    outline-offset: 3px;
}

/* Color options */

.color-chip {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-height: 42px;
    padding: 6px 14px 6px 10px;
    border: 1px solid #E6E6DF;
    border-radius: 9px;
    background: #fff;
    color: #66695F;
    font-size: 11px;
    cursor: pointer;
    transition: all .18s ease;
}

.color-chip::before {
    width: 20px;
    height: 20px;
    flex-shrink: 0;
    border: 1px solid rgb(36 36 36 / 12%);
    border-radius: 50%;
    background: var(--product-swatch, #B7A58A);
    content: "";
}

.color-chip:hover {
    transform: translateY(-1px);
    border-color: #B7B9AE;
}

.color-chip:has(input:checked) {
    border-color: var(--olive);
    background: #F5F6F2;
    color: var(--olive);
}

/* Quantity */

.quantity-field {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    color: var(--muted);
    font-size: 11px;
    font-weight: 500;
}

.quantity-field input {
    width: 82px;
    height: 44px;
    padding: 0 10px;
    border: 1px solid var(--line);
    border-radius: 10px;
    background: #fff;
    color: var(--espresso);
    font: inherit;
    font-size: 13px;
    text-align: center;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.quantity-field input:hover {
    border-color: rgb(183 165 138 / 55%);
}

.quantity-field input:focus {
    outline: none;
    border-color: var(--olive);
    box-shadow: 0 0 0 3px rgb(53 70 56 / 8%);
}

/* Add to cart */

.product-buy-form > .add-to-cart-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    min-height: 54px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 700;
    box-shadow: 0 14px 30px -16px rgb(53 70 56 / 60%);
    transition: transform .22s ease, box-shadow .22s ease;
}

.product-buy-form > .add-to-cart-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 20px 36px -16px rgb(53 70 56 / 70%);
}

.product-buy-form > .add-to-cart-button .icon {
    width: 18px;
    height: 18px;
}

/* Wishlist */

.detail-wishlist {
    display: block;
    margin-top: 12px;
}

.detail-wishlist .button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    min-height: 52px;
    border: 1px solid #E2E3DC;
    border-radius: 12px;
    background: #fff;
    color: #74776E;
    font-size: 11px;
    font-weight: 600;
    transition: all .2s ease;
}

.detail-wishlist .button:hover {
    border-color: #B57D73;
    background: #FBF5F3;
    color: #A85D53;
    transform: translateY(-1px);
}

.detail-wishlist .button .icon {
    width: 18px;
    height: 18px;
}

/* Trust information */

.detail-trust {
    display: flex;
    flex-wrap: wrap;
    gap: 18px;
    margin-top: 22px;
    padding-top: 16px;
    border-top: 1px solid #ECECE6;
    color: #85877F;
    font-size: 10px;
}

.detail-trust span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.detail-trust .icon {
    width: 17px;
    height: 17px;
    color: var(--olive);
}

/* Product information accordions */

.product-info-accordion {
    margin-top: 22px;
    border-top: 1px solid #ECECE6;
}

.product-info-accordion:last-of-type {
    border-bottom: 1px solid #ECECE6;
}

.product-info-accordion summary {
    position: relative;
    padding: 16px 0 16px 24px;
    color: #474A43;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    list-style: none;
}

.product-info-accordion summary:hover {
    color: var(--olive);
}

.product-info-accordion summary::-webkit-details-marker {
    display: none;
}

.product-info-accordion summary::after {
    position: absolute;
    top: 50%;
    left: 2px;
    transform: translateY(-50%);
    color: var(--olive);
    font-size: 20px;
    font-weight: 300;
    content: "+";
    transition: transform .22s ease;
}

.product-info-accordion[open] summary::after {
    transform: translateY(-50%) rotate(45deg);
}

.product-info-accordion > div {
    padding: 0 0 16px;
    animation: accordion-content-in .22s ease both;
}

.product-info-accordion p {
    margin: 6px 0;
    color: #85877F;
    font-size: 11px;
    line-height: 2.1;
}

/* Notice */

.product-detail-copy > .product-detail-description:last-of-type {
    margin-top: 24px;
    padding: 16px 18px;
    border: 1px solid #E9E9E3;
    border-radius: 12px;
    background: #FAFAF7;
    font-size: 11px;
    line-height: 2;
}

.product-detail-copy > .product-detail-description:last-of-type strong {
    display: block;
    margin-bottom: 6px;
    color: var(--espresso);
    font-size: 11px;
}

.product-detail-copy > .product-detail-description:last-of-type p {
    margin: 4px 0 0;
}

/* Related products */

.related-section {
    padding-bottom: 100px;
}

.related-section .section-heading {
    margin-bottom: 28px;
}

/* Mobile buy bar is hidden on desktop */

.product-mobile-buybar {
    display: none;
}

/* =========================================================
   SIZE GUIDE MODAL
   ========================================================= */

.size-guide-modal {
    position: fixed;
    z-index: 920;
    inset: 0;
    display: grid;
    place-items: center;
    overflow-y: auto;
    padding: 24px;
    background: rgb(25 29 25 / 52%);
    opacity: 0;
    backdrop-filter: blur(3px);
    transition: opacity .22s ease;
}

.size-guide-modal[hidden] {
    display: none;
}

.size-guide-modal.is-open {
    opacity: 1;
}

.size-guide-panel {
    width: min(640px, 100%);
    overflow: hidden;
    border: 1px solid rgb(255 255 255 / 70%);
    border-radius: var(--prod-radius-lg);
    background: var(--ivory, #FAFAF7);
    box-shadow: 0 30px 90px rgb(0 0 0 / 22%);
    transform: translateY(16px) scale(.985);
    transition: transform .28s var(--prod-ease);
}

.size-guide-modal.is-open .size-guide-panel {
    transform: translateY(0) scale(1);
}

.size-guide-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 15px;
    padding: 26px 28px 20px;
    border-bottom: 1px solid var(--line);
    background: #fff;
}

.size-guide-head .eyebrow {
    display: inline-block;
    color: var(--olive);
    font-size: 9px;
    font-weight: 700;
    letter-spacing: .16em;
}

.size-guide-head h2 {
    margin: 5px 0 4px;
    color: var(--espresso);
    font-size: 22px;
    font-weight: 700;
}

.size-guide-head p {
    margin: 0;
    color: #96988F;
    font-size: 10px;
}

.size-guide-head .icon-button {
    display: grid;
    width: 38px;
    height: 38px;
    place-items: center;
    border: 1px solid var(--line);
    border-radius: 50%;
    background: #fff;
    font-size: 22px;
    cursor: pointer;
}

.size-guide-content {
    padding: 22px 28px 18px;
}

.size-guide-steps {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
}

.size-guide-steps article {
    min-height: 160px;
    padding: 16px 14px;
    border: 1px solid #E6E7DF;
    border-radius: var(--prod-radius-sm);
    background: #fff;
}

.size-guide-steps article b {
    color: #B7A58A;
    direction: ltr;
    font-family: Georgia, serif;
    font-size: 12px;
}

.size-guide-steps article strong {
    display: block;
    margin: 10px 0 6px;
    color: var(--espresso);
    font-size: 11px;
}

.size-guide-steps article p {
    margin: 0;
    color: #85877F;
    font-size: 10px;
    line-height: 2;
}

.size-guide-note {
    margin: 16px 0 0;
    padding: 12px 14px;
    border-right: 3px solid var(--warm-beige, #B7A58A);
    border-radius: 6px;
    background: #F2F2ED;
    color: #74776E;
    font-size: 10px;
    line-height: 2;
}

.size-guide-panel footer {
    display: flex;
    justify-content: flex-end;
    padding: 0 28px 24px;
}

.size-guide-panel footer .button {
    min-width: 150px;
    min-height: 46px;
    justify-content: center;
    border-radius: 10px;
    font-size: 11px;
}

/* Entrance animation */

@keyframes shahbaz-product-arrive {
    from {
        opacity: 0;
        transform: translateY(11px) scale(.99);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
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

body[data-page="product"] #page-main.page-motion-enter {
    animation: shahbaz-product-arrive .58s var(--prod-ease) both;
}

/* =========================================================
   TABLET
   ========================================================= */

@media (max-width: 1024px) {
    .product-detail {
        grid-template-columns: minmax(0, 1fr) minmax(280px, .9fr);
        gap: 32px;
    }
}

@media (max-width: 760px) {
    .product-detail {
        grid-template-columns: 1fr;
        gap: 26px;
        padding-bottom: 90px;
    }

    .product-detail-image.product-image-editorial img {
        max-height: none;
        aspect-ratio: 1 / 1.15;
    }

    .product-detail-copy {
        max-width: none;
        padding-top: 0;
    }

    .product-detail-copy h1 {
        font-size: 26px;
    }
}

/* =========================================================
   MOBILE PRODUCT EXPERIENCE
   ========================================================= */

@media (max-width: 760px) {

    /* Remove the bottom navigation spacing on product pages */
    body[data-page="product"] {
        padding-bottom: 0 !important;
    }

    /* Important: transformed ancestors break viewport-fixed positioning.
       Disable the main page entrance transform on mobile product pages. */
    body[data-page="product"] #page-main,
    body[data-page="product"] #page-main.page-motion-enter {
        animation: none !important;
        transform: none !important;
        filter: none !important;
        transition: none !important;
        perspective: none !important;
    }

    /* Hide the regular mobile navigation only on product pages */
    body[data-page="product"] .mobile-bottom-nav {
        display: none !important;
    }

    /* Keep enough room after the content so the fixed bar does not cover it */
    body[data-page="product"] #page-main {
        padding-bottom: calc(76px + env(safe-area-inset-bottom));
    }

    .container > .breadcrumb {
        margin-bottom: 14px;
        font-size: 10px;
    }

    .product-detail {
        gap: 22px;
        padding-bottom: 65px;
    }

    .product-detail-image.product-image-editorial {
        border-radius: 18px;
    }

    .product-detail-image.product-image-editorial::after {
        inset: 10px;
        border-radius: 12px;
    }

    .product-image-index {
        top: 18px;
        left: 20px;
        font-size: 9px;
    }

    .product-image-caption {
        right: 20px;
        bottom: 18px;
        font-size: 9px;
    }

    .product-detail-copy h1 {
        margin: 8px 0 10px;
        font-size: 24px;
    }

    .product-detail-description {
        font-size: 11px;
        line-height: 2.2;
    }

    .detail-price {
        margin: 16px 0;
        padding-block: 12px;
    }

    .detail-price strong {
        font-size: 19px;
    }

    .detail-price del {
        font-size: 10px;
    }

    .detail-size-choice {
        min-width: 46px;
        min-height: 42px;
        font-size: 11px;
    }

    .color-chip {
        min-height: 38px;
        font-size: 10px;
    }

    .quantity-field input {
        width: 74px;
        height: 40px;
    }

    .product-buy-form > .add-to-cart-button {
        min-height: 50px;
        font-size: 11px;
    }

    .detail-trust {
        gap: 12px;
        font-size: 9px;
    }

    .product-info-accordion summary {
        padding: 14px 0 14px 22px;
        font-size: 10px;
    }

    .product-info-accordion p {
        font-size: 10px;
    }

    .related-section {
        padding-bottom: 55px;
    }

    /* Fixed purchase bar: attached directly to the bottom of the screen */
    body[data-page="product"] .product-mobile-buybar {
        position: fixed !important;
        z-index: 120;
        right: 0;
        bottom: 0 !important;
        left: 0;

        display: flex;
        width: 100%;
        align-items: center;
        justify-content: space-between;
        gap: 12px;

        margin: 0;
        padding: 11px 16px calc(11px + env(safe-area-inset-bottom));

        border: 0;
        border-top: 1px solid #E4E9E0;
        border-radius: 0;

        background: rgb(247 248 243 / 98%);
        box-shadow: 0 -7px 28px rgb(32 43 34 / 9%);

        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
    }

    body[data-page="product"] .product-mobile-buybar > div {
        display: flex;
        min-width: 0;
        flex-direction: column;
        gap: 2px;
        color: #858C81;
        font-size: 10px;
        line-height: 1.7;
    }

    body[data-page="product"] .product-mobile-buybar strong {
        color: #354638;
        font-size: 13px;
        font-weight: 800;
        white-space: nowrap;
    }

    body[data-page="product"] .product-mobile-buybar .button {
        min-width: 155px;
        min-height: 46px;
        justify-content: center;
        gap: 8px;
        padding-inline: 16px;
        border: 0;
        border-radius: 11px;
        background: #354638;
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        box-shadow: 0 5px 14px rgb(53 70 56 / 18%);
    }

    body[data-page="product"] .product-mobile-buybar .button:hover {
        background: #29372B;
    }

    body[data-page="product"] .product-mobile-buybar .button .icon {
        width: 18px;
        height: 18px;
    }

    /* Size guide as a mobile bottom sheet */
    .size-guide-modal {
        align-items: end;
        padding: 0;
    }

    .size-guide-panel {
        width: 100%;
        border-radius: var(--prod-radius-lg) var(--prod-radius-lg) 0 0;
    }

    .size-guide-head {
        padding: 18px 18px 14px;
    }

    .size-guide-head h2 {
        font-size: 18px;
    }

    .size-guide-content {
        padding: 16px 16px 14px;
    }

    .size-guide-steps {
        grid-template-columns: 1fr;
        gap: 8px;
    }

    .size-guide-steps article {
        min-height: 0;
        padding: 12px 14px;
    }

    .size-guide-steps article strong {
        margin: 4px 0;
        font-size: 10px;
    }

    .size-guide-steps article p {
        font-size: 9px;
    }

    .size-guide-note {
        font-size: 9px;
    }

    .size-guide-panel footer {
        padding: 0 16px calc(16px + env(safe-area-inset-bottom));
    }

    .size-guide-panel footer .button {
        width: 100%;
    }
}

/* Small mobile devices */

@media (max-width: 380px) {
    body[data-page="product"] .product-mobile-buybar {
        gap: 8px;
        padding-right: 11px;
        padding-left: 11px;
    }

    body[data-page="product"] .product-mobile-buybar .button {
        min-width: 135px;
        padding-inline: 10px;
        font-size: 10px;
    }

    body[data-page="product"] .product-mobile-buybar strong {
        font-size: 12px;
    }
}

/* Reduced motion */

@media (prefers-reduced-motion: reduce) {
    body[data-page="product"] #page-main.page-motion-enter,
    .size-guide-modal,
    .size-guide-panel,
    .product-info-accordion > div,
    .product-detail-image.product-image-editorial img,
    .product-buy-form > .add-to-cart-button,
    .detail-wishlist .button {
        animation: none !important;
        transition: none !important;
    }
}
</style>
@endsection

@section('content')

<section class="container section-space">

    <nav class="breadcrumb">
        <a href="{{ route('storefront.home') }}">خانه</a>
        <span>/</span>
        <a href="{{ route('storefront.categories.'.$product->category->slug) }}">
            {{ $product->category->name }}
        </a>
        <span>/</span>
        <span>{{ $product->name }}</span>
    </nav>

    <div class="product-detail" data-product-detail>

        <div class="product-detail-image product-image-editorial">

            <img
                src="{{ asset($product->image_path) }}"
                alt="{{ $product->image_alt ?: $product->name }}"
                width="800"
                height="1000"
                fetchpriority="high"
                decoding="async"
            >

            <span class="product-image-index">
                SHAHBAZ / {{ str_pad((string) $product->id, 2, '0', STR_PAD_LEFT) }}
            </span>

            <span class="product-image-caption">
                جزئیات یک انتخاب خوب
            </span>

        </div>

        <div class="product-detail-copy">

            <div class="product-detail-meta">
                <span class="eyebrow">{{ $product->category->name }}</span>
                <span>کد محصول: {{ strtoupper($product->slug) }}</span>
            </div>

            <h1>{{ $product->name }}</h1>

            <div class="detail-price">

                <strong>{{ number_format($product->price) }} تومان</strong>

                @if($product->compare_at_price)
                    <del>{{ number_format($product->compare_at_price) }} تومان</del>
                    <span>{{ $product->discount_percent }}٪ تخفیف</span>
                @endif

            </div>

            <p class="product-detail-description">
                {{ $product->description }}
            </p>

            <form
                action="{{ route('cart.items.store') }}"
                method="POST"
                class="product-buy-form"
                data-product-buy-form
            >
                @csrf

                <input type="hidden" name="product_id" value="{{ $product->id }}">

                @if(!empty($product->sizes))
                    <fieldset class="detail-option choice-field">

                        <legend>انتخاب سایز</legend>

                        <div class="size-option-head">
                            <span>سایز مناسب خودت را انتخاب کن</span>

                            <button
                                class="size-guide-trigger"
                                type="button"
                                data-size-guide-open
                            >
                                راهنمای انتخاب سایز <span>↗</span>
                            </button>
                        </div>

                        <div class="detail-size-options">
                            @foreach($product->sizes as $index => $size)
                                <label class="detail-size-choice">

                                    <input
                                        type="radio"
                                        name="size"
                                        value="{{ $size }}"
                                        @checked($index === 0)
                                        @if($index === 0) required @endif
                                    >

                                    <span>{{ $size }}</span>

                                </label>
                            @endforeach
                        </div>

                    </fieldset>
                @endif

                @if(!empty($product->colors))
                    <fieldset class="detail-option choice-field">

                        <legend>انتخاب رنگ</legend>

                        <div class="color-options">
                            @foreach($product->colors as $index => $color)
                                <label class="color-chip">

                                    <input
                                        type="radio"
                                        name="color"
                                        value="{{ $color }}"
                                        @checked($index === 0)
                                    >

                                    <span>{{ $color }}</span>

                                </label>
                            @endforeach
                        </div>

                    </fieldset>
                @endif

                <label class="quantity-field">
                    تعداد

                    <input
                        type="number"
                        name="quantity"
                        value="1"
                        min="1"
                        max="99"
                    >
                </label>

                <button
                    class="button button-dark button-full add-to-cart-button"
                    type="submit"
                >
                    افزودن به سبد خرید
                    <x-icon name="bag" />
                </button>

            </form>

            <form
                action="{{ route('wishlist.store', $product->slug) }}"
                method="POST"
                class="detail-wishlist"
            >
                @csrf

                <button class="button button-light button-full" type="submit">
                    <x-icon name="heart" />
                    افزودن / حذف از علاقه‌مندی‌ها
                </button>

            </form>

            <details class="product-info-accordion">

                <summary>مشخصات انتخاب</summary>

                <div>
                    <p>
                        رنگ‌های موجود:
                        {{ implode('، ', $product->colors ?? []) ?: 'ثبت نشده' }}
                    </p>

                    <p>
                        سایزبندی:
                        {{ implode('، ', $product->sizes ?? []) ?: 'ثبت نشده' }}
                    </p>
                </div>

            </details>

            <details class="product-info-accordion">

                <summary>درباره این محصول</summary>

                <div>
                    <p>{{ $product->description }}</p>
                    <p>مشخصات این نسخه از کاتالوگ نمونه فعلی شهباز نمایش داده می‌شود.</p>
                </div>

            </details>

            <div class="product-detail-description">
                <strong>توجه</strong>

                <p>
                    قیمت‌ها و مشخصات این نسخه از کاتالوگ نمونه می‌آیند.
                    موجودی انبار و فرایند سفارش/پرداخت هنوز به سامانه متصل نشده‌اند.
                </p>
            </div>

        </div>

    </div>

</section>

{{-- Mobile fixed purchase bar --}}
<div class="product-mobile-buybar">

    <div>
        <span>قیمت محصول</span>
        <strong>{{ number_format($product->price) }} تومان</strong>
    </div>

    <button
        class="button button-dark"
        type="button"
        data-mobile-add
    >
        افزودن به سبد
        <x-icon name="bag" />
    </button>

</div>

{{-- Size guide modal --}}
<div class="size-guide-modal" data-size-guide hidden>

    <section
        class="size-guide-panel"
        role="dialog"
        aria-modal="true"
        aria-labelledby="size-guide-title"
    >

        <header class="size-guide-head">

            <div>
                <span class="eyebrow">راهنمای همراه انتخاب</span>

                <h2 id="size-guide-title">
                    سایز مناسب خودت را پیدا کن
                </h2>

                <p>چند نکته ساده برای انتخاب مطمئن‌تر</p>
            </div>

            <button
                type="button"
                class="icon-button"
                data-size-guide-close
                aria-label="بستن راهنمای سایز"
            >
                ×
            </button>

        </header>

        <div class="size-guide-content">

            @if($product->category->slug === 'bags-shoes')

                <div class="size-guide-steps">

                    <article>
                        <b>۰۱</b>
                        <strong>طول پا را اندازه بگیر</strong>
                        <p>
                            پاشنه را به دیوار بچسبان و فاصله تا نوک بلندترین
                            انگشت را اندازه بگیر.
                        </p>
                    </article>

                    <article>
                        <b>۰۲</b>
                        <strong>هر دو پا را بررسی کن</strong>
                        <p>
                            اندازه هر دو پا را بگیر و برای انتخاب،
                            اندازه پای بزرگ‌تر را در نظر بگیر.
                        </p>
                    </article>

                    <article>
                        <b>۰۳</b>
                        <strong>فضای راحتی را در نظر بگیر</strong>
                        <p>
                            فرم کفش و نوع جورابی که می‌پوشی روی حس نهایی
                            سایز اثر می‌گذارد.
                        </p>
                    </article>

                </div>

            @elseif($product->category->slug === 'kids')

                <div class="size-guide-steps">

                    <article>
                        <b>۰۱</b>
                        <strong>سن و قد کودک</strong>
                        <p>
                            بازه درج‌شده کنار سایز را با سن و قد فعلی کودک
                            مقایسه کن.
                        </p>
                    </article>

                    <article>
                        <b>۰۲</b>
                        <strong>فضای حرکت</strong>
                        <p>
                            برای لباس روزمره، آزادی حرکت را در نظر بگیر
                            و از انتخاب بیش از حد جذب پرهیز کن.
                        </p>
                    </article>

                    <article>
                        <b>۰۳</b>
                        <strong>بین دو سایز</strong>
                        <p>
                            اگر بین دو بازه قرار دارد، ابعاد رسمی محصول
                            را بررسی کن.
                        </p>
                    </article>

                </div>

            @else

                <div class="size-guide-steps">

                    <article>
                        <b>۰۱</b>
                        <strong>دور سینه</strong>
                        <p>
                            متر را از برجسته‌ترین قسمت سینه عبور بده
                            و موازی سطح زمین نگه دار.
                        </p>
                    </article>

                    <article>
                        <b>۰۲</b>
                        <strong>دور کمر</strong>
                        <p>
                            باریک‌ترین قسمت کمر را بدون سفت‌کردن متر
                            اندازه بگیر.
                        </p>
                    </article>

                    <article>
                        <b>۰۳</b>
                        <strong>دور باسن</strong>
                        <p>
                            متر را از برجسته‌ترین قسمت باسن عبور بده
                            تا اندازه دقیق‌تری داشته باشی.
                        </p>
                    </article>

                </div>

            @endif

            <p class="size-guide-note">
                جدول اندازه‌های عددی این محصول در کاتالوگ نمونه ثبت نشده است؛
                برای انتشار نهایی، اندازه‌های تأییدشده تولیدکننده باید
                به این بخش اضافه شوند.
            </p>

        </div>

        <footer>
            <button
                type="button"
                class="button button-dark"
                data-size-guide-close
            >
                متوجه شدم
            </button>
        </footer>

    </section>

</div>

{{-- Related products --}}
@if($relatedProducts->isNotEmpty())

    <section class="related-section container section-space">

        <div class="section-heading">
            <h2>محصولات مشابه</h2>
        </div>

        <div class="product-grid">
            @foreach($relatedProducts as $related)
                @include('partials.product-card', [
                    'product' => $related,
                    'savedProductIds' => $savedProductIds ?? []
                ])
            @endforeach
        </div>

    </section>

@endif

@endsection


@push('scripts')

<script>
/* SHAHBAZ — Product interactions */

(() => {
    'use strict';

    const detail = document.querySelector('[data-product-detail]');

    if (!detail) {
        return;
    }

    const sizeGuide = document.querySelector('[data-size-guide]');
    const openGuide = document.querySelector('[data-size-guide-open]');

    const closeGuideButtons =
        sizeGuide?.querySelectorAll('[data-size-guide-close]') || [];

    const buyForm =
        detail.querySelector('form[data-product-buy-form]');

    const mobileAdd =
        document.querySelector('[data-mobile-add]');

    const swatches = {
        'عاجی': '#F0EBDD',
        'سفید': '#FFFFFF',
        'خاکی': '#B7A58A',
        'اسپرسو': '#44362F',
        'سبز زیتونی': '#66735A',
        'سبز': '#82916F',
        'مشکی': '#242424',
        'بژ گرم': '#D4C0A5',
        'قهوه‌ای': '#806247',
        'قهوه ای': '#806247'
    };

    /* Color swatches */

    detail.querySelectorAll('.color-chip').forEach((chip) => {
        const input = chip.querySelector('input[type="radio"]');
        const color = input?.value;

        if (color) {
            chip.style.setProperty(
                '--product-swatch',
                swatches[color] || '#B7A58A'
            );
        }
    });

    /* Close size guide */

    const close = () => {
        if (!sizeGuide) {
            return;
        }

        sizeGuide.classList.remove('is-open');

        document.body.classList.remove(
            'size-guide-open',
            'lock-scroll'
        );

        window.setTimeout(() => {
            if (!sizeGuide.classList.contains('is-open')) {
                sizeGuide.hidden = true;
            }
        }, 240);

        openGuide?.focus({ preventScroll: true });
    };

    /* Open size guide */

    openGuide?.addEventListener('click', () => {
        if (!sizeGuide) {
            return;
        }

        sizeGuide.hidden = false;

        document.body.classList.add(
            'size-guide-open',
            'lock-scroll'
        );

        window.requestAnimationFrame(() => {
            sizeGuide.classList.add('is-open');
        });

        sizeGuide
            .querySelector('[data-size-guide-close]')
            ?.focus();
    });

    closeGuideButtons.forEach((button) => {
        button.addEventListener('click', close);
    });

    sizeGuide?.addEventListener('click', (event) => {
        if (event.target === sizeGuide) {
            close();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (
            event.key === 'Escape' &&
            sizeGuide &&
            !sizeGuide.hidden
        ) {
            close();
        }
    });

    /* Mobile purchase button submits the original form.
       This preserves size, color, quantity and validation. */

    mobileAdd?.addEventListener('click', () => {
        buyForm?.requestSubmit();
    });

})();
</script>

@endpush
