@php
    $gallery = collect();

    if (filled($product->image_path)) {
        $gallery->push([
            'src' => $product->image_url,
            'alt' => $product->image_alt ?: $product->name,
        ]);
    }

    foreach ($product->images as $image) {
        if (filled($image->path)) {
            $gallery->push([
                'src' => asset($image->path),
                'alt' => $image->alt ?: $product->name,
            ]);
        }
    }

    if ($gallery->isEmpty()) {
        $gallery->push([
            'src' => $product->image_url,
            'alt' => $product->name,
        ]);
    }

    $gallery = $gallery
        ->unique('src')
        ->values();

    $mainImage = $gallery->first();
@endphp

<div class="shahbaz-gallery" data-shahbaz-gallery>

    {{-- تصویر بزرگ محصول --}}

    <div class="product-detail-image product-image-editorial">

        <button
            class="shahbaz-gallery-main"
            type="button"
            data-gallery-open
            aria-label="بزرگ‌نمایی تصویر محصول"
            aria-haspopup="dialog"
        >

            <img
                src="{{ $mainImage['src'] }}"
                alt="{{ $mainImage['alt'] }}"
                width="800"
                height="1000"
                fetchpriority="high"
                decoding="async"
                data-gallery-main
            >

            <span class="shahbaz-gallery-zoom-icon" aria-hidden="true">
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="21"
                    height="21"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.6"
                    stroke-linecap="round"
                >
                    <circle cx="10.5" cy="10.5" r="6.5"/>
                    <path d="m16 16 5 5M10.5 7.5v6M7.5 10.5h6"/>
                </svg>
            </span>

        </button>

    </div>

    {{-- تصاویر کوچک --}}

    @if($gallery->count() > 1)

        <div class="shahbaz-gallery-thumbnails">

            @foreach($gallery as $index => $image)

                <button
                    class="shahbaz-gallery-thumb {{ $index === 0 ? 'is-selected' : '' }}"
                    type="button"
                    data-gallery-thumb
                    data-src="{{ $image['src'] }}"
                    data-alt="{{ $image['alt'] }}"
                    aria-pressed="{{ $index === 0 ? 'true' : 'false' }}"
                    aria-label="نمایش تصویر {{ $index + 1 }}"
                >

                    <img
                        src="{{ $image['src'] }}"
                        alt=""
                        width="100"
                        height="120"
                        loading="lazy"
                        decoding="async"
                    >

                </button>

            @endforeach

        </div>

        <div
            class="shahbaz-gallery-counter"
            data-gallery-counter
            aria-live="polite"
        >
            ۱ از {{ $gallery->count() }}
        </div>

    @endif


    {{-- حالت بزرگ‌نمایی --}}

    <dialog
        class="shahbaz-gallery-dialog"
        data-gallery-dialog
        aria-label="گالری تصاویر محصول"
    >

        <button
            class="shahbaz-gallery-close"
            type="button"
            data-gallery-close
            aria-label="بستن گالری"
        >
            ×
        </button>

        <img
            class="shahbaz-gallery-full-image"
            alt=""
            data-gallery-full
        >

        @if($gallery->count() > 1)

            <div class="shahbaz-gallery-controls">

                <button
                    type="button"
                    data-gallery-prev
                >
                    → تصویر قبلی
                </button>

                <button
                    type="button"
                    data-gallery-next
                >
                    تصویر بعدی ←
                </button>

            </div>

        @endif

    </dialog>

</div>


@push('scripts')

<script>
(() => {

    const gallery = document.querySelector(
        '[data-shahbaz-gallery]'
    );

    if (!gallery) return;

    const mainImage = gallery.querySelector(
        '[data-gallery-main]'
    );

    const thumbs = Array.from(
        gallery.querySelectorAll('[data-gallery-thumb]')
    );

    const counter = gallery.querySelector(
        '[data-gallery-counter]'
    );

    const dialog = gallery.querySelector(
        '[data-gallery-dialog]'
    );

    const fullImage = gallery.querySelector(
        '[data-gallery-full]'
    );

    const openButton = gallery.querySelector(
        '[data-gallery-open]'
    );

    const closeButton = gallery.querySelector(
        '[data-gallery-close]'
    );

    let currentIndex = 0;


    /*
    |--------------------------------------------------------------------------
    | انتخاب تصویر
    |--------------------------------------------------------------------------
    */

    function selectImage(index) {

        if (!thumbs.length) return;

        currentIndex =
            (index + thumbs.length) % thumbs.length;

        const selected = thumbs[currentIndex];

        mainImage.src = selected.dataset.src;

        mainImage.alt = selected.dataset.alt || '';

        if (dialog.open) {
            fullImage.src = mainImage.src;
            fullImage.alt = mainImage.alt;
        }

        thumbs.forEach((thumb, thumbIndex) => {

            const active = thumbIndex === currentIndex;

            thumb.classList.toggle(
                'is-selected',
                active
            );

            thumb.setAttribute(
                'aria-pressed',
                active ? 'true' : 'false'
            );

        });

        if (counter) {

            counter.textContent =
                (currentIndex + 1).toLocaleString('fa-IR')
                + ' از '
                + thumbs.length.toLocaleString('fa-IR');

        }
    }


    /*
    |--------------------------------------------------------------------------
    | کلیک روی تصاویر کوچک
    |--------------------------------------------------------------------------
    */

    thumbs.forEach((thumb, index) => {

        thumb.addEventListener('click', () => {

            selectImage(index);

        });

    });


    /*
    |--------------------------------------------------------------------------
    | بزرگ‌نمایی تصویر
    |--------------------------------------------------------------------------
    */

    openButton?.addEventListener('click', () => {

        fullImage.src = mainImage.src;

        fullImage.alt = mainImage.alt;

        if (!dialog.open) {
            dialog.showModal();
        }

        closeButton?.focus();

    });


    /*
    |--------------------------------------------------------------------------
    | بستن گالری
    |--------------------------------------------------------------------------
    */

    closeButton?.addEventListener('click', () => {

        dialog.close();

    });

    dialog.addEventListener('click', (event) => {

        if (event.target === dialog) {
            dialog.close();
        }

    });

    dialog.addEventListener('close', () => {

        openButton?.focus({
            preventScroll: true
        });

    });


    /*
    |--------------------------------------------------------------------------
    | تصویر قبلی و بعدی
    |--------------------------------------------------------------------------
    */

    gallery.querySelector(
        '[data-gallery-prev]'
    )?.addEventListener('click', () => {

        selectImage(currentIndex - 1);

    });

    gallery.querySelector(
        '[data-gallery-next]'
    )?.addEventListener('click', () => {

        selectImage(currentIndex + 1);

    });

    dialog.addEventListener('keydown', (event) => {

        if (event.key === 'ArrowRight') {

            event.preventDefault();

            selectImage(currentIndex - 1);

        }

        if (event.key === 'ArrowLeft') {

            event.preventDefault();

            selectImage(currentIndex + 1);

        }

    });

    if (thumbs.length) {
        selectImage(0);
    }

})();
</script>

@endpush