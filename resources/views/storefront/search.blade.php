@extends('layouts.storefront')
@section('robots', 'noindex,follow')
@section('title', 'جست‌وجوی محصولات | شهباز')
@section('page-type', 'search')

@section('page-styles')
<style>
:root {
    --search-olive: #526341;
    --search-forest: #304535;
    --search-ink: #263329;
    --search-muted: #7A8175;
    --search-line: #E3E7DD;
    --search-paper: #FBFAF6;
}

.search-page {
    width: min(calc(100% - 40px), 1260px);
    min-height: 48vh;
    margin: 0 auto;
    padding: clamp(42px, 8vh, 86px) 0 90px;
}

.search-page-form {
    display: flex;
    align-items: center;
    gap: 12px;
    width: min(100%, 820px);
    min-height: 70px;
    margin: 0 auto;
    padding: 8px 10px 8px 20px;
    border: 1px solid #DDE3D7;
    border-radius: 20px;
    background: #fff;
    box-shadow:
        0 16px 48px -30px rgb(38 51 41 / 30%),
        0 3px 12px rgb(38 51 41 / 3%);
    transition: border-color .2s ease, box-shadow .2s ease;
}

.search-page-form:focus-within {
    border-color: #9BA98D;
    box-shadow:
        0 0 0 4px rgb(82 99 65 / 9%),
        0 18px 48px -30px rgb(38 51 41 / 35%);
}

.search-page-form .search-page-icon {
    display: grid;
    width: 42px;
    height: 42px;
    flex: 0 0 auto;
    place-items: center;
    border-radius: 13px;
    background: #EEF1E9;
    color: var(--search-olive);
}

.search-page-form .search-page-icon .icon {
    width: 20px;
    height: 20px;
}

.search-page-form input[type="search"] {
    flex: 1 1 auto;
    width: 0;
    min-width: 0;
    height: 52px;
    padding: 0 5px;
    border: 0;
    outline: 0;
    background: transparent;
    color: var(--search-ink);
    font: inherit;
    font-size: 14px;
}

.search-page-form input[type="search"]::placeholder {
    color: #A0A69B;
}

.search-page-form input[type="search"]::-webkit-search-cancel-button {
    cursor: pointer;
}

.search-page-form button {
    display: inline-flex;
    min-width: 126px;
    min-height: 48px;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 0 19px;
    border: 0;
    border-radius: 13px;
    background: var(--search-forest);
    color: #fff;
    font: inherit;
    font-size: 11px;
    font-weight: 800;
    cursor: pointer;
    transition: background .2s ease, transform .2s ease;
}

.search-page-form button:hover {
    transform: translateY(-1px);
    background: var(--search-olive);
}

.search-page-form button .icon {
    width: 15px;
    height: 15px;
}

/* Results */

.search-results {
    margin-top: 56px;
}

.search-results-head {
    display: flex;
    align-items: end;
    justify-content: space-between;
    gap: 18px;
    margin-bottom: 20px;
}

.search-results-head h1 {
    margin: 0;
    color: var(--search-ink);
    font-size: clamp(20px, 2.4vw, 29px);
    font-weight: 800;
    letter-spacing: -.025em;
}

.search-results-head p {
    margin: 5px 0 0;
    color: var(--search-muted);
    font-size: 11px;
}

.search-results-head strong {
    color: var(--search-olive);
}

.search-results .product-grid {
    grid-template-columns: repeat(4, minmax(0, 1fr));
}

/* Empty result */

.search-empty {
    width: min(100%, 650px);
    margin: 34px auto 0;
    padding: 46px 24px;
    border: 1px dashed #DCE2D6;
    border-radius: 22px;
    background: #fff;
    text-align: center;
}

.search-empty-icon {
    display: grid;
    width: 60px;
    height: 60px;
    margin: 0 auto 15px;
    place-items: center;
    border-radius: 18px;
    background: #EEF1E9;
    color: var(--search-olive);
}

.search-empty-icon .icon {
    width: 25px;
    height: 25px;
}

.search-empty h2 {
    margin: 0 0 7px;
    color: var(--search-ink);
    font-size: 17px;
    font-weight: 800;
}

.search-empty p {
    margin: 0;
    color: var(--search-muted);
    font-size: 11px;
    line-height: 2;
}

.search-empty a {
    display: inline-flex;
    min-height: 42px;
    align-items: center;
    justify-content: center;
    margin-top: 18px;
    padding: 0 20px;
    border-radius: 999px;
    background: var(--search-forest);
    color: #fff;
    font-size: 10px;
    font-weight: 800;
    text-decoration: none;
}

.pagination-wrap {
    margin-top: 34px;
}

@media (max-width: 1000px) {
    .search-results .product-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 680px) {
    .search-page {
        width: calc(100% - 26px);
        min-height: 43vh;
        padding: 32px 0 65px;
    }

    .search-page-form {
        min-height: 60px;
        gap: 8px;
        padding: 7px;
        border-radius: 16px;
    }

    .search-page-form .search-page-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
    }

    .search-page-form input[type="search"] {
        height: 44px;
        font-size: 11px;
    }

    .search-page-form button {
        min-width: 43px;
        width: 43px;
        min-height: 43px;
        padding: 0;
        border-radius: 11px;
        font-size: 0;
    }

    .search-page-form button .icon {
        width: 18px;
        height: 18px;
    }

    .search-results {
        margin-top: 37px;
    }

    .search-results-head {
        align-items: flex-start;
        margin-bottom: 15px;
    }

    .search-results-head h1 {
        font-size: 19px;
    }

    .search-results-head p {
        font-size: 9px;
    }

    .search-results .product-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px 9px;
    }

    .search-empty {
        padding: 35px 17px;
        border-radius: 17px;
    }

    .search-empty h2 {
        font-size: 15px;
    }

    .search-empty p {
        font-size: 10px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .search-page-form,
    .search-page-form button {
        transition: none !important;
    }
}
</style>
@endsection

@section('content')
<section class="search-page" aria-label="جست‌وجوی محصولات">

    <form class="search-page-form"
          method="GET"
          action="{{ route('storefront.search') }}"
          role="search">

        <span class="search-page-icon" aria-hidden="true">
            <x-icon name="search" />
        </span>

        <label class="visually-hidden" for="product-query">
            جست‌وجوی محصول
        </label>

        <input id="product-query"
               name="q"
               type="search"
               value="{{ $term }}"
               placeholder="نام محصول یا دسته‌بندی را بنویس..."
               autocomplete="off">

        <button type="submit" aria-label="جست‌وجو">
            جست‌وجو
            <x-icon name="arrow" />
        </button>
    </form>

    @if(filled($term))
        <div class="search-results">

            <div class="search-results-head">
                <div>
                    <h1>نتایج جست‌وجو</h1>

                    <p>
                        {{ $products->total() }} نتیجه برای
                        <strong>«{{ $term }}»</strong>
                    </p>
                </div>
            </div>

            @if($products->count())
                <div class="product-grid">
                    @foreach($products as $product)
                        @include('partials.product-card', [
                            'product' => $product,
                            'savedProductIds' => $savedProductIds ?? []
                        ])
                    @endforeach
                </div>

                <div class="pagination-wrap">
                    {{ $products->links('vendor.pagination.shahbaz') }}
                </div>
            @else
                <div class="search-empty">
                    <span class="search-empty-icon">
                        <x-icon name="search" />
                    </span>

                    <h2>محصولی با این عبارت پیدا نشد</h2>

                    <p>
                        املای عبارت را بررسی کن یا با واژه دیگری جست‌وجو کن.
                    </p>

                    <a href="{{ route('storefront.search') }}">
                        پاک کردن جست‌وجو
                    </a>
                </div>
            @endif

        </div>
    @endif

</section>
@endsection
