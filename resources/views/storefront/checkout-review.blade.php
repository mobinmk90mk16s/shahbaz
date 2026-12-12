@extends('layouts.storefront')

@section('title', 'بررسی نهایی سفارش | شهباز')

@section('robots', 'noindex,follow')

@section('page-type', 'checkout-review')

@section('page-styles')
<style>
.order-review {
    max-width: 1000px;
    margin: 40px auto 75px;
    padding: 0 16px;
    direction: rtl;
}

.review-heading {
    margin-bottom: 25px;
}

.review-heading h1 {
    font-size: 25px;
    font-weight: 800;
}

.review-heading p {
    color: #777;
    font-size: 13px;
    margin-top: 10px;
}

.review-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 340px;
    gap: 22px;
    align-items: start;
}

.review-card {
    background: #fff;
    border: 1px solid #e8e8e8;
    border-radius: 15px;
    padding: 25px;
    margin-bottom: 20px;
}

.review-card h2 {
    font-size: 17px;
    margin-bottom: 20px;
}

.review-address {
    line-height: 2.2;
    font-size: 13px;
}

.review-address p {
    margin: 3px 0;
}

.review-item {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 14px 0;
    border-bottom: 1px solid #eee;
}

.review-item-name {
    font-size: 13px;
    font-weight: 700;
}

.review-item-meta {
    color: #888;
    font-size: 12px;
    margin-top: 6px;
    line-height: 1.8;
}

.review-item-price {
    white-space: nowrap;
    font-size: 13px;
    font-weight: 700;
}

.review-row {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 13px 0;
    border-bottom: 1px solid #eee;
    font-size: 13px;
}

.review-row.total {
    font-size: 17px;
    font-weight: 800;
    border-bottom: none;
    padding-top: 20px;
}

.review-notice {
    margin-top: 20px;
    padding: 14px;
    background: #f5f5f2;
    color: #666;
    font-size: 12px;
    line-height: 2;
    border-radius: 8px;
}

.review-error {
    background: #fff0f0;
    border: 1px solid #efcccc;
    color: #a12626;
    padding: 14px;
    border-radius: 8px;
    margin-bottom: 18px;
    font-size: 13px;
}

.review-actions {
    display: grid;
    gap: 12px;
    margin-top: 23px;
}

.review-button {
    display: block;
    width: 100%;
    min-height: 48px;
    border: none;
    border-radius: 8px;
    text-align: center;
    padding: 13px;
    text-decoration: none;
    font-family: inherit;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}

.review-button.primary {
    background: #202020;
    color: #fff;
}

.review-button.primary:disabled {
    opacity: .5;
    cursor: not-allowed;
}

.review-button.secondary {
    background: #f1f1ef;
    color: #222;
}

@media(max-width: 800px) {
    .review-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection

@section('content')

<main class="order-review">

    <header class="review-heading">

        <h1>بررسی نهایی سفارش</h1>

        <p>
            لطفاً قبل از ثبت سفارش، اطلاعات و مبلغ نهایی را بررسی کنید.
        </p>

    </header>

    @if($errors->any())

        <div class="review-error" role="alert">

            @foreach($errors->all() as $error)

                <p>{{ $error }}</p>

            @endforeach

        </div>

    @endif

    <div class="review-grid">

        {{-- اطلاعات ارسال و محصولات --}}

        <div>

            <section class="review-card">

                <h2>اطلاعات تحویل‌گیرنده</h2>

                <div class="review-address">

                    <p>
                        <strong>نام:</strong>
                        {{ $draft['shipping']['recipient_name'] }}
                    </p>

                    <p>
                        <strong>موبایل:</strong>
                        {{ $draft['shipping']['mobile'] }}
                    </p>

                    <p>
                        <strong>استان:</strong>
                        {{ $draft['shipping']['province'] }}
                    </p>

                    <p>
                        <strong>شهر:</strong>
                        {{ $draft['shipping']['city'] }}
                    </p>

                    <p>
                        <strong>آدرس:</strong>
                        {{ $draft['shipping']['address_line'] }}
                    </p>

                    <p>
                        <strong>پلاک:</strong>
                        {{ $draft['shipping']['plaque'] ?: '—' }}
                    </p>

                    <p>
                        <strong>واحد:</strong>
                        {{ $draft['shipping']['unit'] ?: '—' }}
                    </p>

                    <p>
                        <strong>کد پستی:</strong>
                        {{ $draft['shipping']['postal_code'] }}
                    </p>

                    @if(!empty($draft['shipping']['email']))

                        <p>
                            <strong>ایمیل:</strong>
                            {{ $draft['shipping']['email'] }}
                        </p>

                    @endif

                    @if(!empty($draft['shipping']['customer_note']))

                        <p>
                            <strong>توضیحات:</strong>
                            {{ $draft['shipping']['customer_note'] }}
                        </p>

                    @endif

                </div>

            </section>

            <section class="review-card">

                <h2>محصولات سفارش</h2>

                @foreach($draft['lines'] as $line)

                    <div class="review-item">

                        <div>

                            <div class="review-item-name">
                                {{ $line['name'] }}
                            </div>

                            <div class="review-item-meta">

                                تعداد:
                                {{ $line['quantity'] }}

                                @if(!empty($line['size']))
                                    | سایز: {{ $line['size'] }}
                                @endif

                                @if(!empty($line['color']))
                                    | رنگ: {{ $line['color'] }}
                                @endif

                                <br>

                                قیمت واحد:
                                {{ number_format($line['unit_price']) }}
                                تومان

                            </div>

                        </div>

                        <div class="review-item-price">

                            {{ number_format($line['line_total']) }}

                            تومان

                        </div>

                    </div>

                @endforeach

            </section>

        </div>

        {{-- خلاصه مالی --}}

        <aside>

            <section class="review-card">

                <h2>خلاصه مبلغ سفارش</h2>

                <div class="review-row">

                    <span>جمع محصولات</span>

                    <strong>
                        {{ number_format($draft['subtotal']) }}
                        تومان
                    </strong>

                </div>

                <div class="review-row">

                    <span>روش ارسال</span>

                    <strong>
                        {{ $draft['shipping_label'] }}
                    </strong>

                </div>

                <div class="review-row">

                    <span>هزینه ارسال</span>

                    <strong>
                        {{ number_format($draft['shipping_total']) }}
                        تومان
                    </strong>

                </div>

                <div class="review-row total">

                    <span>مبلغ نهایی</span>

                    <strong>
                        {{ number_format($draft['grand_total']) }}
                        تومان
                    </strong>

                </div>

                @if($draft['save_address'])

                    <div class="review-notice">
                        آدرس انتخاب‌شده پس از ثبت موفق سفارش در حساب شما ذخیره خواهد شد.
                    </div>

                @endif

                <div class="review-notice">

                    این مرحله صرفاً ثبت آزمایشی سفارش است.

                    هیچ مبلغی از حساب شما کسر نمی‌شود و
                    وضعیت سفارش پس از ثبت، در انتظار پرداخت خواهد بود.

                </div>

                <div class="review-actions">

                    @if(app()->isLocal())

                        <form
                            action="{{ route('checkout.place') }}"
                            method="POST"
                            id="place-order-form"
                        >

                            @csrf

                            <input
                                type="hidden"
                                name="checkout_key"
                                value="{{ $draft['checkout_key'] }}"
                            >

                            <button
                                type="submit"
                                class="review-button primary"
                                id="place-order-button"
                            >
                                ثبت نهایی سفارش
                            </button>

                        </form>

                    @else

                        <div class="review-notice">
                            ثبت سفارش تا زمان تکمیل سیستم پرداخت غیرفعال است.
                        </div>

                    @endif

                    <a
                        href="{{ route('checkout.index') }}"
                        class="review-button secondary"
                    >
                        بازگشت و ویرایش اطلاعات
                    </a>

                    <a
                        href="{{ route('cart.index') }}"
                        class="review-button secondary"
                    >
                        بازگشت به سبد خرید
                    </a>

                </div>

            </section>

        </aside>

    </div>

</main>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById(
        'place-order-form'
    );

    const button = document.getElementById(
        'place-order-button'
    );

    if (!form || !button) {
        return;
    }

    form.addEventListener('submit', function () {

        button.disabled = true;

        button.textContent = 'در حال ثبت سفارش...';

    });

});
</script>
@endpush

