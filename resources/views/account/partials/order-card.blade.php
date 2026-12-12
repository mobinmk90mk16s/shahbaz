
@php
    $statusSteps = [
        'pending' => 'ثبت سفارش',
        'confirmed' => 'تأیید سفارش',
        'processing' => 'آماده‌سازی',
        'shipped' => 'ارسال سفارش',
        'completed' => 'تحویل سفارش',
    ];

    $currentStep = array_search(
        $order->status,
        array_keys($statusSteps),
        true
    );

    $statusLabel = $orderStatusLabels[$order->status]
        ?? $order->status;

    $paymentLabel = $paymentStatusLabels[$order->payment_status]
        ?? $order->payment_status;

    $shipment = $order->shipments
        ->sortByDesc('id')
        ->first();

    $shippingAddress = $order->shipping_address_snapshot ?? [];

    $placedAt = $order->placed_at ?? $order->created_at;
@endphp

<article class="order-card">

    {{-- ORDER HEADER --}}

    <header class="order-card-header">

        <div class="order-number">

            <small>شماره سفارش</small>

            <strong dir="ltr">
                {{ $order->order_number }}
            </strong>

            <span>
                تاریخ ثبت:
                {{ $placedAt?->format('Y/m/d H:i') }}
            </span>

        </div>


        <div class="order-badges">

            <span class="order-status-badge status-{{ $order->status }}">
                {{ $statusLabel }}
            </span>

            <span class="payment-status-badge payment-{{ $order->payment_status }}">
                {{ $paymentLabel }}
            </span>

        </div>

    </header>


    {{-- ORDER SUMMARY --}}

    <div class="order-card-summary">

        <div>
            <small>تعداد کالا</small>

            <strong>
                {{ $order->items->sum('quantity') }}
                عدد
            </strong>
        </div>

        <div>
            <small>مبلغ کل سفارش</small>

            <strong class="order-total">
                {{ number_format((int) $order->grand_total) }}
                تومان
            </strong>
        </div>

        <div>
            <small>وضعیت ارسال</small>

            <strong>
                @if($order->fulfillment_status === 'delivered')
                    تحویل‌شده
                @elseif($order->fulfillment_status === 'shipped')
                    ارسال‌شده
                @elseif($order->fulfillment_status === 'processing')
                    در حال آماده‌سازی
                @else
                    آماده ارسال نشده
                @endif
            </strong>
        </div>

    </div>


    {{-- ORDER DETAILS --}}

    <details class="order-details">

        <summary>
            <span>مشاهده جزئیات و پیگیری سفارش</span>
            <span class="details-arrow">⌄</span>
        </summary>


        <div class="order-details-body">


            {{-- ORDER PROGRESS --}}

            <section class="order-progress-section">

                <h4>مراحل سفارش</h4>

                @if($order->status === 'cancelled')

                    <div class="cancelled-order-notice">

                        <strong>این سفارش لغو شده است.</strong>

                        @if($order->cancellation_reason)
                            <p>
                                علت لغو:
                                {{ $order->cancellation_reason }}
                            </p>
                        @endif

                        @if($order->cancelled_at)
                            <small>
                                تاریخ لغو:
                                {{ $order->cancelled_at->format('Y/m/d H:i') }}
                            </small>
                        @endif

                    </div>

                @else

                    <div class="order-progress">

                        @foreach($statusSteps as $status => $label)

                            @php
                                $stepIndex = $loop->index;

                                $stepClass = '';

                                if ($currentStep !== false) {
                                    if ($stepIndex < $currentStep) {
                                        $stepClass = 'is-done';
                                    } elseif ($stepIndex === $currentStep) {
                                        $stepClass = 'is-current';
                                    }
                                }
                            @endphp

                            <div class="order-progress-step {{ $stepClass }}">

                                <span class="progress-circle">
                                    @if($stepClass === 'is-done')
                                        ✓
                                    @else
                                        {{ $stepIndex + 1 }}
                                    @endif
                                </span>

                                <span class="progress-label">
                                    {{ $label }}
                                </span>

                            </div>

                        @endforeach

                    </div>

                @endif

            </section>


            {{-- ORDER ITEMS --}}

            <section class="order-detail-section">

                <h4>محصولات سفارش</h4>

                <div class="order-items-list">

                    @foreach($order->items as $item)

                        <article class="order-item">

                            <div class="order-item-image">

                                @if($item->product_image)

                                    <img
                                        src="{{ str_starts_with($item->product_image, 'http') ? $item->product_image : asset($item->product_image) }}"
                                        alt="{{ $item->product_name }}"
                                        loading="lazy"
                                    >

                                @else

                                    <span>SHAHBAZ</span>

                                @endif

                            </div>


                            <div class="order-item-info">

                                <strong>
                                    {{ $item->product_name }}
                                </strong>

                                @if($item->selected_size)
                                    <span>
                                        سایز:
                                        {{ $item->selected_size }}
                                    </span>
                                @endif

                                @if($item->selected_color)
                                    <span>
                                        رنگ:
                                        {{ $item->selected_color }}
                                    </span>
                                @endif

                                <span>
                                    تعداد:
                                    {{ $item->quantity }}
                                </span>

                            </div>


                            <div class="order-item-price">

                                <strong>
                                    {{ number_format((int) $item->line_total) }}
                                </strong>

                                <small>تومان</small>

                            </div>

                        </article>

                    @endforeach

                </div>

            </section>


            {{-- PRICE BREAKDOWN --}}

            <section class="order-detail-section">

                <h4>جزئیات مبلغ سفارش</h4>

                <div class="order-price-breakdown">

                    <div>
                        <span>جمع محصولات</span>

                        <strong>
                            {{ number_format((int) $order->subtotal) }}
                            تومان
                        </strong>
                    </div>

                    @if($order->discount_total > 0)

                        <div>
                            <span>تخفیف</span>

                            <strong class="discount-value">
                                -
                                {{ number_format((int) $order->discount_total) }}
                                تومان
                            </strong>
                        </div>

                    @endif

                    <div>
                        <span>هزینه ارسال</span>

                        <strong>
                            {{ number_format((int) $order->shipping_total) }}
                            تومان
                        </strong>
                    </div>

                    @if($order->tax_total > 0)

                        <div>
                            <span>مالیات</span>

                            <strong>
                                {{ number_format((int) $order->tax_total) }}
                                تومان
                            </strong>
                        </div>

                    @endif

                    <div class="price-final">

                        <span>مبلغ نهایی</span>

                        <strong>
                            {{ number_format((int) $order->grand_total) }}
                            تومان
                        </strong>

                    </div>

                </div>

            </section>


            {{-- SHIPPING ADDRESS --}}

            <section class="order-detail-section">

                <h4>نشانی تحویل سفارش</h4>

                @if(!empty($shippingAddress))

                    <div class="order-shipping-address">

                        <p>
                            <strong>گیرنده:</strong>
                            {{ $shippingAddress['recipient_name'] ?? $order->customer_name }}
                        </p>

                        <p>
                            <strong>موبایل:</strong>
                            {{ $shippingAddress['mobile'] ?? $order->customer_mobile }}
                        </p>

                        <p>
                            <strong>استان:</strong>
                            {{ $shippingAddress['province'] ?? '' }}
                        </p>

                        <p>
                            <strong>شهر:</strong>
                            {{ $shippingAddress['city'] ?? '' }}
                        </p>

                        <p>
                            <strong>نشانی:</strong>
                            {{ $shippingAddress['address_line'] ?? '' }}
                        </p>

                        @if(!empty($shippingAddress['plaque']))
                            <p>
                                <strong>پلاک:</strong>
                                {{ $shippingAddress['plaque'] }}
                            </p>
                        @endif

                        @if(!empty($shippingAddress['unit']))
                            <p>
                                <strong>واحد:</strong>
                                {{ $shippingAddress['unit'] }}
                            </p>
                        @endif

                        @if(!empty($shippingAddress['postal_code']))
                            <p>
                                <strong>کد پستی:</strong>
                                {{ $shippingAddress['postal_code'] }}
                            </p>
                        @endif

                    </div>

                @else

                    <p class="muted-order-text">
                        اطلاعات نشانی در دسترس نیست.
                    </p>

                @endif

            </section>


            {{-- SHIPMENT INFORMATION --}}

            <section class="order-detail-section">

                <h4>اطلاعات مرسوله</h4>

                @if($shipment)

                    <div class="shipment-information">

                        <div>
                            <span>شرکت یا روش ارسال</span>

                            <strong>
                                {{ $shipment->carrier ?: 'ثبت نشده' }}
                            </strong>
                        </div>

                        <div>
                            <span>کد رهگیری</span>

                            <strong dir="ltr">
                                {{ $shipment->tracking_number ?: 'هنوز ثبت نشده' }}
                            </strong>
                        </div>

                        @if($shipment->shipped_at)
                            <div>
                                <span>تاریخ ارسال</span>

                                <strong>
                                    {{ $shipment->shipped_at->format('Y/m/d H:i') }}
                                </strong>
                            </div>
                        @endif

                        @if($shipment->delivered_at)
                            <div>
                                <span>تاریخ تحویل</span>

                                <strong>
                                    {{ $shipment->delivered_at->format('Y/m/d H:i') }}
                                </strong>
                            </div>
                        @endif

                        @if($shipment->notes)
                            <p>
                                {{ $shipment->notes }}
                            </p>
                        @endif

                    </div>

                @else

                    <p class="muted-order-text">
                        اطلاعات مرسوله هنوز ثبت نشده است.
                    </p>

                @endif

            </section>


            {{-- CUSTOMER NOTE --}}

            @if($order->customer_note)

                <section class="order-detail-section">

                    <h4>توضیحات شما هنگام ثبت سفارش</h4>

                    <div class="order-note">
                        {{ $order->customer_note }}
                    </div>

                </section>

            @endif


            {{-- ORDER STATUS HISTORY --}}

            <section class="order-detail-section">

                <h4>تاریخچه سفارش</h4>

                @if($order->statusHistory->isNotEmpty())

                    <div class="order-history">

                        @foreach($order->statusHistory->sortBy('created_at') as $history)

                            <article class="history-item">

                                <span class="history-dot"></span>

                                <div>

                                    <strong>
                                        {{ $orderStatusLabels[$history->to_status] ?? $history->to_status }}
                                    </strong>

                                    <small>
                                        {{ $history->created_at?->format('Y/m/d H:i') }}
                                    </small>

                                    @if($history->note)
                                        <p>
                                            {{ $history->note }}
                                        </p>
                                    @endif

                                    @if($history->admin)
                                        <small>
                                            ثبت توسط:
                                            {{ $history->admin->name }}
                                        </small>
                                    @endif

                                </div>

                            </article>

                        @endforeach

                    </div>

                @else

                    <p class="muted-order-text">
                        هنوز تاریخچه‌ای برای این سفارش ثبت نشده است.
                    </p>

                @endif
                

            </section>

        </div>

    </details>

</article>
