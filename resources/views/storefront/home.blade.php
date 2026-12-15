@extends('layouts.storefront')
@section('title', 'شهباز | فروشگاه اینترنتی پوشاک')
@section('description', 'دنیای پوشاک شهباز؛ انتخابی برای هر سلیقه و هر سبک زندگی.')
@section('page-type', 'home')

@section('page-styles')
<style>
:root {
    --home-olive: #526341;
    --home-forest: #2F4434;
    --home-ink: #263329;
    --home-paper: #FBFAF6;
    --home-cream: #F1F1E9;
    --home-line: #E5E8DE;
    --home-muted: #777F72;
    --home-sand: #C9C5AA;
    --home-radius-xl: 30px;
    --home-radius-lg: 22px;
    --home-ease: cubic-bezier(.22,.68,0,1);
    --home-shadow: 0 18px 52px -28px rgb(34 49 37 / 24%);
}

.home-page {
    overflow: clip;
}

.home-container {
    width: min(100% - 48px, 1440px);
    margin-inline: auto;
}

/* Hero */

.home-hero {
    position: relative;
    width: min(100% - 48px, 1600px);
    margin: 22px auto 0;
    overflow: hidden;
    border-radius: var(--home-radius-xl);
    background: #E8E9DF;
    box-shadow: var(--home-shadow);
    isolation: isolate;
}

.home-hero-stage {
    position: relative;
    min-height: 470px;
    aspect-ratio: 2.15 / 1;
    max-height: 690px;
}

.home-hero-slide {
    position: absolute;
    inset: 0;
    overflow: hidden;
    visibility: hidden;
    opacity: 0;
    transform: scale(1.025);
    pointer-events: none;
    transition: opacity .65s ease,
                transform 1.1s var(--home-ease),
                visibility .65s;
}

.home-hero-slide.is-active {
    z-index: 1;
    visibility: visible;
    opacity: 1;
    transform: scale(1);
    pointer-events: auto;
}

.home-hero-slide > img {
    position: absolute;
    inset: 0;
    z-index: -2;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 45%;
}

.home-hero-slide > picture {
    position: absolute;
    inset: 0;
    z-index: -2;
    display: block;
    width: 100%;
    height: 100%;
}

.home-hero-slide > picture > img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 45%;
}

.home-hero-shade {
    position: absolute;
    inset: 0;
    z-index: -1;
    background:
        linear-gradient(
            270deg,
            rgb(29 44 33 / 83%) 0%,
            rgb(29 44 33 / 54%) 36%,
            rgb(29 44 33 / 8%) 76%
        ),
        linear-gradient(
            0deg,
            rgb(21 31 24 / 22%),
            transparent 48%
        );
}

.home-hero-copy {
    position: relative;
    display: flex;
    width: min(54%, 650px);
    min-height: 470px;
    flex-direction: column;
    align-items: flex-start;
    justify-content: center;
    padding: clamp(32px, 6vw, 88px);
    color: #fff;
    text-align: right;
}

.home-hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 18px;
    color: #E3E4D2;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .12em;
}

.home-hero-eyebrow::before {
    width: 24px;
    height: 1px;
    background: var(--home-sand);
    content: "";
}

.home-hero-copy h2 {
    max-width: 580px;
    margin: 0 0 14px;
    color: #fff;
    font-size: clamp(34px, 4.7vw, 66px);
    font-weight: 800;
    letter-spacing: -.045em;
    line-height: 1.35;
}

.home-hero-copy p {
    max-width: 450px;
    margin: 0;
    color: rgb(255 255 255 / 84%);
    font-size: 13px;
    line-height: 2.15;
}

.home-hero-cta {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    min-height: 49px;
    margin-top: 28px;
    padding: 0 25px;
    border: 1px solid #E5E7D7;
    border-radius: 999px;
    background: #F7F7F0;
    color: var(--home-forest);
    font-size: 11px;
    font-weight: 800;
    text-decoration: none;
    transition: transform .22s var(--home-ease),
                background .22s ease,
                box-shadow .22s ease;
}

.home-hero-cta:hover {
    transform: translateY(-2px);
    background: #fff;
    box-shadow: 0 12px 30px rgb(0 0 0 / 16%);
}

.home-hero-cta .icon {
    width: 16px;
    height: 16px;
}

.home-hero-controls {
    position: absolute;
    z-index: 3;
    right: 36px;
    bottom: 30px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.home-hero-arrow {
    display: grid;
    width: 38px;
    height: 38px;
    place-items: center;
    border: 1px solid rgb(255 255 255 / 44%);
    border-radius: 50%;
    background: rgb(255 255 255 / 12%);
    color: #fff;
    cursor: pointer;
    backdrop-filter: blur(8px);
    transition: background .2s ease, color .2s ease;
}

.home-hero-arrow:hover {
    background: #fff;
    color: var(--home-forest);
}

.home-hero-arrow .icon {
    width: 17px;
    height: 17px;
}

.home-hero-prev .icon {
    transform: rotate(180deg);
}

.home-hero-dots {
    display: flex;
    align-items: center;
    gap: 6px;
}

.home-hero-dots button {
    width: 7px;
    height: 7px;
    padding: 0;
    border: 0;
    border-radius: 99px;
    background: rgb(255 255 255 / 55%);
    cursor: pointer;
    transition: width .2s ease, background .2s ease;
}

.home-hero-dots button.is-active {
    width: 22px;
    background: #fff;
}

.home-hero-note {
    position: absolute;
    z-index: 2;
    bottom: 38px;
    left: 38px;
    display: flex;
    align-items: center;
    gap: 10px;
    color: rgb(255 255 255 / 78%);
    font-size: 9px;
    letter-spacing: .08em;
}

.home-hero-note i {
    width: 24px;
    height: 1px;
    background: var(--home-sand);
}

/* Shared section headings */

.home-section {
    padding-top: 82px;
}

.home-section-heading {
    display: flex;
    align-items: end;
    justify-content: space-between;
    gap: 24px;
    margin-bottom: 26px;
}

.home-section-heading-copy {
    min-width: 0;
}

.home-kicker {
    display: block;
    margin-bottom: 8px;
    color: var(--home-olive);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .06em;
}

.home-section-heading h2 {
    margin: 0;
    color: var(--home-ink);
    font-size: clamp(23px, 2.5vw, 34px);
    font-weight: 800;
    letter-spacing: -.035em;
    line-height: 1.5;
}

.home-section-heading p {
    margin: 5px 0 0;
    color: var(--home-muted);
    font-size: 12px;
    line-height: 1.9;
}

.home-text-link {
    display: inline-flex;
    flex: 0 0 auto;
    align-items: center;
    gap: 9px;
    padding-bottom: 5px;
    border-bottom: 1px solid #BBC3B1;
    color: var(--home-olive);
    font-size: 11px;
    font-weight: 800;
    text-decoration: none;
    transition: color .2s ease, border-color .2s ease;
}

.home-text-link:hover {
    border-color: var(--home-forest);
    color: var(--home-forest);
}

.home-text-link .icon {
    width: 15px;
    height: 15px;
}

/* Categories */

.home-category-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
}

.home-category-card {
    position: relative;
    display: block;
    min-width: 0;
    overflow: hidden;
    aspect-ratio: 4 / 4.8;
    border-radius: var(--home-radius-lg);
    background: #E6E8DE;
    isolation: isolate;
    text-decoration: none;
}

.home-category-card::after {
    position: absolute;
    inset: 0;
    z-index: 0;
    background: linear-gradient(
        0deg,
        rgb(25 39 29 / 78%),
        rgb(25 39 29 / 4%) 68%
    );
    content: "";
    transition: opacity .3s ease;
}

.home-category-card img {
    position: absolute;
    inset: 0;
    z-index: -1;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .75s var(--home-ease);
}

.home-category-card:hover img {
    transform: scale(1.055);
}

.home-category-card:hover::after {
    opacity: .88;
}

.home-category-content {
    position: absolute;
    z-index: 1;
    right: 20px;
    bottom: 20px;
    left: 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    color: #fff;
}

.home-category-content strong {
    font-size: clamp(15px, 1.5vw, 20px);
    font-weight: 800;
}

.home-category-content b {
    display: grid;
    width: 34px;
    height: 34px;
    flex: 0 0 auto;
    place-items: center;
    border: 1px solid rgb(255 255 255 / 54%);
    border-radius: 50%;
    background: rgb(255 255 255 / 12%);
    color: #fff;
    backdrop-filter: blur(8px);
}

.home-category-content .icon {
    width: 16px;
    height: 16px;
}

/* Featured products */

.home-featured {
    padding-bottom: 12px;
}

.home-featured .product-grid {
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 20px;
}

.home-featured-empty {
    grid-column: 1 / -1;
    padding: 30px;
    border: 1px dashed var(--home-line);
    border-radius: 18px;
    color: var(--home-muted);
    font-size: 12px;
    text-align: center;
}

/* Brand story */

.home-story {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    align-items: stretch;
    gap: 0;
    margin-top: 84px;
    overflow: hidden;
    border: 1px solid var(--home-line);
    border-radius: var(--home-radius-xl);
    background: #F1F2EA;
}

.home-story-image {
    position: relative;
    min-height: 390px;
    overflow: hidden;
    background: #DDE1D5;
}

.home-story-image img {
    display: block;
    width: 100%;
    height: 100%;
    min-height: 390px;
    object-fit: cover;
    transition: transform .8s var(--home-ease);
}

.home-story:hover .home-story-image img {
    transform: scale(1.035);
}

.home-story-copy {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    justify-content: center;
    padding: clamp(30px, 5vw, 72px);
}

.home-story-copy h2 {
    max-width: 520px;
    margin: 0 0 14px;
    color: var(--home-ink);
    font-size: clamp(26px, 3vw, 40px);
    font-weight: 800;
    letter-spacing: -.04em;
    line-height: 1.55;
}

.home-story-copy p {
    max-width: 540px;
    margin: 0;
    color: #687166;
    font-size: 13px;
    line-height: 2.25;
}

.home-story-cta {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    min-height: 47px;
    margin-top: 24px;
    padding: 0 22px;
    border-radius: 999px;
    background: var(--home-forest);
    color: #fff;
    font-size: 11px;
    font-weight: 800;
    text-decoration: none;
    transition: background .2s ease, transform .2s ease;
}

.home-story-cta:hover {
    transform: translateY(-2px);
    background: var(--home-olive);
}

.home-story-cta .icon {
    width: 16px;
    height: 16px;
}

/* Trust */

.home-trust {
    padding-bottom: 86px;
}

.home-trust-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
}

.home-trust-item {
    display: flex;
    align-items: center;
    gap: 15px;
    min-width: 0;
    padding: 22px;
    border: 1px solid var(--home-line);
    border-radius: 18px;
    background: #fff;
}

.home-trust-icon {
    display: grid;
    width: 44px;
    height: 44px;
    flex: 0 0 auto;
    place-items: center;
    border-radius: 14px;
    background: #EDF0E8;
    color: var(--home-olive);
}

.home-trust-icon .icon {
    width: 21px;
    height: 21px;
}

.home-trust-item h3 {
    margin: 0 0 4px;
    color: var(--home-ink);
    font-size: 12px;
    font-weight: 800;
}

.home-trust-item p {
    margin: 0;
    color: var(--home-muted);
    font-size: 10px;
    line-height: 1.9;
}

/* Tablet */

@media (max-width: 1000px) {
    .home-hero-stage,
    .home-hero-copy {
        min-height: 420px;
    }

    .home-featured .product-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .home-story {
        margin-top: 68px;
    }
}

/* Mobile */

@media (max-width: 680px) {
    .home-container {
        width: calc(100% - 28px);
    }

    .home-hero {
        width: calc(100% - 20px);
        margin-top: 10px;
        border-radius: 21px;
    }

    .home-hero-stage {
        min-height: 500px;
        aspect-ratio: auto;
    }

    .home-hero-slide > img {
        object-position: center;
    }

    .home-hero-slide > picture > img {
        object-position: center;
    }

    .home-hero-shade {
        background: linear-gradient(
            0deg,
            rgb(26 41 30 / 88%) 0%,
            rgb(26 41 30 / 48%) 48%,
            rgb(26 41 30 / 8%) 100%
        );
    }

    .home-hero-copy {
        width: 100%;
        min-height: 500px;
        justify-content: flex-end;
        padding: 30px 24px 96px;
    }

    .home-hero-eyebrow {
        margin-bottom: 11px;
        font-size: 8px;
    }

    .home-hero-copy h2 {
        max-width: 100%;
        margin-bottom: 9px;
        font-size: clamp(29px, 8vw, 39px);
        line-height: 1.4;
    }

    .home-hero-copy p {
        max-width: 100%;
        font-size: 11px;
        line-height: 2;
    }

    .home-hero-cta {
        min-height: 43px;
        margin-top: 18px;
        padding-inline: 19px;
        font-size: 10px;
    }

    .home-hero-controls {
        right: 20px;
        bottom: 22px;
        gap: 7px;
    }

    .home-hero-arrow {
        width: 33px;
        height: 33px;
    }

    .home-hero-note {
        bottom: 32px;
        left: 18px;
        gap: 7px;
        font-size: 7px;
    }

    .home-hero-note i {
        width: 14px;
    }

    .home-section {
        padding-top: 55px;
    }

    .home-section-heading {
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 18px;
    }

    .home-section-heading h2 {
        font-size: 22px;
    }

    .home-section-heading p {
        max-width: 240px;
        font-size: 10px;
    }

    .home-kicker {
        margin-bottom: 5px;
        font-size: 9px;
    }

    .home-text-link {
        align-self: flex-end;
        gap: 5px;
        padding-bottom: 3px;
        font-size: 9px;
        white-space: nowrap;
    }

    .home-text-link .icon {
        width: 13px;
        height: 13px;
    }

    .home-category-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .home-category-card {
        aspect-ratio: 4 / 4.6;
        border-radius: 16px;
    }

    .home-category-content {
        right: 12px;
        bottom: 12px;
        left: 12px;
        gap: 6px;
    }

    .home-category-content strong {
        font-size: 12px;
    }

    .home-category-content b {
        width: 28px;
        height: 28px;
    }

    .home-category-content .icon {
        width: 14px;
        height: 14px;
    }

    .home-featured .product-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px 10px;
    }

    .home-story {
        grid-template-columns: 1fr;
        margin-top: 55px;
        border-radius: 20px;
    }

    .home-story-image,
    .home-story-image img {
        min-height: 235px;
        max-height: 280px;
    }

    .home-story-copy {
        padding: 25px 22px 27px;
    }

    .home-story-copy h2 {
        margin-bottom: 8px;
        font-size: 24px;
    }

    .home-story-copy p {
        font-size: 11px;
        line-height: 2.1;
    }

    .home-story-cta {
        min-height: 43px;
        margin-top: 17px;
        font-size: 10px;
    }

    .home-trust {
        padding-top: 55px;
        padding-bottom: 38px;
    }

    .home-trust-grid {
        grid-template-columns: 1fr;
        gap: 9px;
    }

    .home-trust-item {
        gap: 12px;
        padding: 14px;
        border-radius: 14px;
    }

    .home-trust-icon {
        width: 39px;
        height: 39px;
        border-radius: 12px;
    }

    .home-trust-item h3 {
        font-size: 11px;
    }

    .home-trust-item p {
        font-size: 9px;
    }
}

@media (max-width: 360px) {
    .home-hero-stage,
    .home-hero-copy {
        min-height: 460px;
    }

    .home-hero-copy {
        padding-inline: 19px;
    }

    .home-section-heading h2 {
        font-size: 20px;
    }

    .home-text-link {
        font-size: 8px;
    }

    .home-category-content strong {
        font-size: 11px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .home-hero-slide,
    .home-hero-cta,
    .home-category-card img,
    .home-story-image img {
        transition: none !important;
    }
}
</style>
@endsection

@section('content')
@push('head')
    @if ($heroSlides->isNotEmpty())
        <link rel="preload"
              as="image"
              href="{{ $heroSlides->first()['image'] }}"
              fetchpriority="high">
    @endif
@endpush

<div class="home-page">
    <h1 class="visually-hidden">فروشگاه اینترنتی پوشاک شهباز</h1>

    <section class="home-hero"
             data-hero-slider
             role="region"
             aria-roledescription="اسلایدر"
             aria-label="معرفی کالکشن‌ها و پیشنهادهای شهباز">

        <div class="home-hero-stage">
            @foreach ($heroSlides as $index => $slide)
                <article class="home-hero-slide {{ $index === 0 ? 'is-active' : '' }}"
                         data-hero-slide
                         aria-hidden="{{ $index === 0 ? 'false' : 'true' }}">

                    <picture>
                        @if (! empty($slide['mobile_image']))
                            <source
                                media="(max-width: 680px)"
                                srcset="{{ $slide['mobile_image'] }}"
                            >
                        @endif

                        <img src="{{ $slide['image'] }}"
                             alt="{{ $slide['image_alt'] }}"
                             width="1672"
                             height="941"
                             decoding="async"
                             @if ($index === 0) fetchpriority="high" @else loading="lazy" @endif>
                    </picture>

                    <div class="home-hero-shade" aria-hidden="true"></div>

                    <div class="home-hero-copy">
                        <span class="home-hero-eyebrow">
                            {{ $slide['eyebrow'] ?: 'SHAHBAZ · '.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                        </span>

                        <h2>{{ $slide['title'] }}</h2>

                        @if (! empty($slide['description']))
                            <p>{{ $slide['description'] }}</p>
                        @endif

                        @if (! empty($slide['button_text']) && ! empty($slide['button_url']))
                            <a class="home-hero-cta" href="{{ $slide['button_url'] }}">
                                {{ $slide['button_text'] }}
                                <x-icon name="arrow" />
                            </a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        @if ($heroSlides->count() > 1)
            <div class="home-hero-controls">

                <button class="home-hero-arrow home-hero-prev"
                        type="button"
                        data-hero-prev
                        aria-label="اسلاید قبلی">
                    <x-icon name="arrow" />
                </button>

                <div class="home-hero-dots">
                    @foreach ($heroSlides as $index => $slide)
                        <button type="button"
                                data-hero-dot="{{ $index }}"
                                class="{{ $index === 0 ? 'is-active' : '' }}"
                                aria-label="نمایش اسلاید {{ $index + 1 }}"
                                aria-pressed="{{ $index === 0 ? 'true' : 'false' }}">
                        </button>
                    @endforeach
                </div>

                <button class="home-hero-arrow"
                        type="button"
                        data-hero-next
                        aria-label="اسلاید بعدی">
                    <x-icon name="arrow" />
                </button>
            </div>
        @endif

        <div class="home-hero-note">
            <span>انتخابی برای سبک تو</span>
            <i></i>
            <span>SHAHBAZ</span>
        </div>
    </section>

    {{-- Categories --}}

    <section class="home-section home-container"
             aria-labelledby="home-categories-title">

        <div class="home-section-heading">
            <div class="home-section-heading-copy">
                <span class="home-kicker">دسته‌بندی‌های شهباز</span>
                <h2 id="home-categories-title">از کجا شروع کنیم؟</h2>
                <p>دسته موردنظرت را انتخاب کن و مجموعه را ببین.</p>
            </div>
        </div>

        <div class="home-category-grid">
            @foreach ($categories as $category)
                <a class="home-category-card"
                   href="{{ route('storefront.categories.'.$category->slug) }}">

                    <img src="{{ asset($category->tile_image_path ?: $category->image_path) }}"
                         alt="{{ $category->name }}"
                         width="800"
                         height="1000"
                         loading="lazy"
                         decoding="async">

                    <span class="home-category-content">
                        <strong>{{ $category->name }}</strong>
                        <b><x-icon name="arrow" /></b>
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Featured products --}}

    <section class="home-section home-container home-featured"
             aria-labelledby="home-featured-title">

        <div class="home-section-heading">
            <div class="home-section-heading-copy">
                <span class="home-kicker">پیشنهاد شهباز</span>
                <h2 id="home-featured-title">انتخاب‌های محبوب</h2>
                <p>چند پیشنهاد برای شروع یک استایل تازه</p>
            </div>

            <a class="home-text-link"
               href="{{ route('storefront.search') }}">
                مشاهده همه محصولات
                <x-icon name="arrow" />
            </a>
        </div>

        <div class="product-grid">
            @forelse ($featuredProducts as $product)
                @include('partials.product-card', [
                    'product' => $product,
                    'savedProductIds' => $savedProductIds ?? []
                ])
            @empty
                <p class="home-featured-empty">
                    هنوز محصولی برای نمایش ثبت نشده است.
                </p>
            @endforelse
        </div>
    </section>

    {{-- Brand story --}}

    <section class="home-story home-container" id="about">

        <div class="home-story-image">
            <img src="{{ asset('assets/images/editorial/collection-editorial.webp') }}"
                 alt="مجموعه پوشاک شهباز"
                 loading="lazy"
                 decoding="async">
        </div>

        <div class="home-story-copy">
            <span class="home-kicker">داستان شهباز</span>

            <h2>سادگی، کیفیت و انتخاب آگاهانه</h2>

            <p>
                در شهباز تلاش می‌کنیم انتخاب پوشاک را ساده‌تر کنیم؛
                محصولاتی با فرم کاربردی و طراحی متعادل برای روزهای واقعی زندگی.
            </p>

            <a class="home-story-cta"
               href="{{ route('storefront.search') }}">
                شروع گشت‌وگذار
                <x-icon name="arrow" />
            </a>
        </div>
    </section>

    {{-- Trust --}}

    <section class="home-section home-container home-trust"
             aria-labelledby="home-trust-title">

        <div class="home-section-heading">
            <div class="home-section-heading-copy">
                <span class="home-kicker">تجربه خرید</span>
                <h2 id="home-trust-title">انتخابی ساده و روشن</h2>
            </div>
        </div>

        <div class="home-trust-grid">

            <article class="home-trust-item">
                <span class="home-trust-icon">
                    <x-icon name="circle-check" />
                </span>
                <div>
                    <h3>اطلاعات شفاف</h3>
                    <p>جزئیات هر محصول پیش از انتخاب در دسترس است.</p>
                </div>
            </article>

            <article class="home-trust-item">
                <span class="home-trust-icon">
                    <x-icon name="user" />
                </span>
                <div>
                    <h3>حساب کاربری</h3>
                    <p>اطلاعات حساب و فهرست انتخاب‌هایت را مدیریت کن.</p>
                </div>
            </article>

            <article class="home-trust-item">
                <span class="home-trust-icon">
                    <x-icon name="message-circle" />
                </span>
                <div>
                    <h3>همراهی شهباز</h3>
                    <p>برای راهنمایی درباره محصولات با ما در تماس باش.</p>
                </div>
            </article>

        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
(() => {
    'use strict';

    const root = document.querySelector('[data-hero-slider]');

    if (!root) return;

    const slides = [...root.querySelectorAll('[data-hero-slide]')];
    const dots = [...root.querySelectorAll('[data-hero-dot]')];

    const previous = root.querySelector('[data-hero-prev]');
    const next = root.querySelector('[data-hero-next]');

    if (slides.length < 2 || dots.length !== slides.length) return;

    const reduceMotion = window.matchMedia?.(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    let current = 0;
    let timer = null;
    let pointerInside = false;
    let focusInside = false;
    let touchStartX = null;

    const show = (index) => {
        current = (index + slides.length) % slides.length;

        slides.forEach((slide, i) => {
            const active = i === current;

            slide.classList.toggle('is-active', active);
            slide.setAttribute('aria-hidden', String(!active));
            slide.inert = !active;
        });

        dots.forEach((dot, i) => {
            const active = i === current;

            dot.classList.toggle('is-active', active);
            dot.setAttribute('aria-pressed', String(active));
        });
    };

    const stop = () => {
        if (timer) {
            window.clearInterval(timer);
        }

        timer = null;
    };

    const start = () => {
        stop();

        if (
            reduceMotion ||
            document.hidden ||
            pointerInside ||
            focusInside
        ) {
            return;
        }

        timer = window.setInterval(() => {
            show(current + 1);
        }, 6200);
    };

    previous?.addEventListener('click', () => {
        show(current - 1);
        start();
    });

    next?.addEventListener('click', () => {
        show(current + 1);
        start();
    });

    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            show(Number(dot.dataset.heroDot));
            start();
        });
    });

    root.addEventListener('mouseenter', () => {
        pointerInside = true;
        stop();
    });

    root.addEventListener('mouseleave', () => {
        pointerInside = false;
        start();
    });

    root.addEventListener('focusin', () => {
        focusInside = true;
        stop();
    });

    root.addEventListener('focusout', (event) => {
        if (!root.contains(event.relatedTarget)) {
            focusInside = false;
            start();
        }
    });

    root.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') {
            show(current + 1);
            start();
        }

        if (event.key === 'ArrowRight') {
            show(current - 1);
            start();
        }
    });

    root.addEventListener('touchstart', (event) => {
        touchStartX = event.changedTouches[0]?.clientX ?? null;
        stop();
    }, { passive: true });

    root.addEventListener('touchend', (event) => {
        const endX = event.changedTouches[0]?.clientX;

        if (touchStartX !== null && endX !== undefined) {
            const delta = endX - touchStartX;

            if (Math.abs(delta) > 42) {
                show(delta < 0 ? current + 1 : current - 1);
            }
        }

        touchStartX = null;
        start();
    }, { passive: true });

    document.addEventListener('visibilitychange', () => {
        document.hidden ? stop() : start();
    });

    show(0);
    start();
})();
</script>
@endpush