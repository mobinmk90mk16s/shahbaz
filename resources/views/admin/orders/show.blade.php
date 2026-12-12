@extends('admin.layouts.app')

@section('title', 'جزئیات سفارش ' . $order->order_number)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-orders.css') }}">
@endpush

@section('content')

@php
    $faNumber = fn ($number) => strtr(
        (string) $number,
        ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']
    );

    $statusLabels = [
        'pending' => 'در انتظار بررسی',
        'confirmed' => 'تأیید شده',
        'processing' => 'در حال آماده‌سازی',
        'shipped' => 'ارسال شده',
        'completed' => 'تکمیل شده',
        'cancelled' => 'لغو شده',
        'on_hold' => 'متوقف شده',
    ];

    $statusClasses = [
        'pending' => 'warning',
        'confirmed' => 'info',
        'processing' => 'info',
        'shipped' => 'purple',
        'completed' => 'success',
        'cancelled' => 'danger',
        'on_hold' => 'muted',
    ];

    $paymentLabels = [
        'unpaid' => 'پرداخت نشده',
        'pending' => 'در انتظار پرداخت',
        'paid' => 'پرداخت شده',
        'failed' => 'ناموفق',
        'refunded' => 'بازپرداخت شده',
        'partially_refunded' => 'بازپرداخت جزئی',
    ];

    $paymentClasses = [
        'paid' => 'success',
        'unpaid' => 'warning',
        'pending' => 'warning',
        'failed' => 'danger',
        'refunded' => 'muted',
        'partially_refunded' => 'purple',
    ];

    $fulfillmentLabels = [
        'unfulfilled' => 'آماده‌سازی نشده',
        'processing' => 'در حال آماده‌سازی',
        'shipped' => 'ارسال شده',
        'delivered' => 'تحویل شده',
        'returned' => 'مرجوع شده',
    ];

    $address = $order->shipping_address_snapshot ?? [];
    $latestShipment = $order->shipments->sortByDesc('id')->first();

    $canCancel = $order->status === 'pending'
        && $order->payment_status === 'unpaid'
        && $order->fulfillment_status === 'unfulfilled';
@endphp

<div class="orders-page" dir="rtl">

    <header class="orders-header orders-detail-header">
        <div>
            <div class="orders-breadcrumb">
                <a href="{{ route('admin.orders.index') }}">سفارش‌ها</a>
                <span>/</span>
                جزئیات سفارش
            </div>

            <h1>سفارش {{ $order->order_number }}</h1>

            <p>
                ثبت‌شده در
                {{ $order->created_at?->format('Y/m/d - H:i') ?? '—' }}
            </p>
        </div>

        <a href="{{ route('admin.orders.index') }}" class="orders-back-link">← بازگشت به سفارش‌ها</a>
    </header>

    @if(session('success'))
        <div class="orders-alert success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="orders-alert danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if($order->payment_status !== 'paid')
        <div class="orders-alert warning">
            وضعیت پرداخت این سفارش «{{ $paymentLabels[$order->payment_status] ?? $order->payment_status }}» است.
            عملیات این صفحه وضعیت پرداخت را تغییر نمی‌دهد. پیش از تأیید یا ارسال، وضعیت تسویه را طبق روال مالی فروشگاه بررسی کنید.
        </div>
    @endif

    <section class="orders-detail-summary">
        <div>
            <small>وضعیت سفارش</small>
            <span class="orders-badge {{ $statusClasses[$order->status] ?? 'muted' }}">
                {{ $statusLabels[$order->status] ?? $order->status }}
            </span>
        </div>

        <div>
            <small>وضعیت پرداخت</small>
            <span class="orders-badge {{ $paymentClasses[$order->payment_status] ?? 'muted' }}">
                {{ $paymentLabels[$order->payment_status] ?? $order->payment_status }}
            </span>
        </div>

        <div>
            <small>وضعیت آماده‌سازی و ارسال</small>
            <strong>{{ $fulfillmentLabels[$order->fulfillment_status] ?? $order->fulfillment_status }}</strong>
        </div>

        <div>
            <small>مبلغ نهایی</small>
            <strong class="orders-final-price">{{ number_format($order->grand_total) }} تومان</strong>
        </div>
    </section>

    <div class="orders-detail-grid">

        <div class="orders-detail-main">

            <section class="orders-panel">
                <div class="orders-panel-heading">
                    <div>
                        <h2>اقلام سفارش</h2>
                        <p>{{ $faNumber($order->items->sum('quantity')) }} عدد کالا در {{ $faNumber($order->items->count()) }} ردیف</p>
                    </div>
                </div>

                <div class="orders-table-wrap">
                    <table class="orders-table orders-items-table">
                        <thead>
                            <tr>
                                <th>محصول</th>
                                <th>مشخصات</th>
                                <th>قیمت واحد</th>
                                <th>تعداد</th>
                                <th>جمع ردیف</th>
                                <th>رزرو فعال</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="orders-product-cell">
                                            @if($item->product_image)
                                                <img
                                                    src="{{ asset($item->product_image) }}"
                                                    alt="{{ $item->product_name }}"
                                                    loading="lazy"
                                                >
                                            @else
                                                <span class="orders-product-placeholder">◇</span>
                                            @endif

                                            <div>
                                                <strong>{{ $item->product_name }}</strong>
                                                <small class="orders-muted">
                                                    {{ $item->sku ?: 'بدون کد کالا' }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="orders-option-list">
                                            @if($item->selected_size)
                                                <span>سایز: {{ $item->selected_size }}</span>
                                            @endif
                                            @if($item->selected_color)
                                                <span>رنگ: {{ $item->selected_color }}</span>
                                            @endif
                                            @if(is_array($item->options) && count($item->options))
                                                @foreach($item->options as $key => $value)
                                                    <span>{{ $key }}: {{ is_scalar($value) ? $value : json_encode($value, JSON_UNESCAPED_UNICODE) }}</span>
                                                @endforeach
                                            @endif
                                            @if(!$item->selected_size && !$item->selected_color && empty($item->options))
                                                <span>—</span>
                                            @endif
                                        </div>
                                    </td>

                                    <td>{{ number_format($item->unit_price) }} تومان</td>
                                    <td>{{ $faNumber($item->quantity) }}</td>
                                    <td><strong>{{ number_format($item->line_total) }} تومان</strong></td>
                                    <td>
                                        @if((int) $item->reserved_quantity > 0)
                                            <span class="orders-badge warning">{{ $faNumber($item->reserved_quantity) }} عدد</span>
                                        @else
                                            <span class="orders-muted">ندارد</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6">اقلامی برای این سفارش ثبت نشده است.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="orders-totals">
                    <div><span>جمع کالاها</span><strong>{{ number_format($order->subtotal) }} تومان</strong></div>
                    <div><span>تخفیف</span><strong>{{ number_format($order->discount_total) }} تومان</strong></div>
                    <div><span>هزینه ارسال</span><strong>{{ number_format($order->shipping_total) }} تومان</strong></div>
                    <div><span>مالیات</span><strong>{{ number_format($order->tax_total) }} تومان</strong></div>
                    <div class="grand"><span>مبلغ نهایی</span><strong>{{ number_format($order->grand_total) }} تومان</strong></div>
                </div>
            </section>

            <section class="orders-panel">
                <div class="orders-panel-heading">
                    <div>
                        <h2>اطلاعات ارسال</h2>
                        <p>آدرس ثبت‌شده هنگام نهایی‌کردن سفارش</p>
                    </div>
                </div>

                <div class="orders-address">
                    <strong>{{ $address['recipient_name'] ?? $order->customer_name }}</strong>
                    <span>{{ $address['mobile'] ?? $order->customer_mobile }}</span>

                    <p>
                        {{ $address['province'] ?? '' }}
                        {{ $address['city'] ?? '' }}
                        {{ $address['district'] ?? '' }}
                        {{ $address['address_line'] ?? 'آدرسی ثبت نشده است.' }}
                    </p>

                    @if(!empty($address['plaque']))
                        <span>پلاک: {{ $address['plaque'] }}</span>
                    @endif

                    @if(!empty($address['unit']))
                        <span>واحد: {{ $address['unit'] }}</span>
                    @endif

                    @if(!empty($address['postal_code']))
                        <span>کد پستی: {{ $address['postal_code'] }}</span>
                    @endif

                    @if(!empty($address['delivery_note']))
                        <p>توضیحات تحویل: {{ $address['delivery_note'] }}</p>
                    @endif
                </div>

                @if($latestShipment)
                    <div class="orders-shipment-info">
                        <div><span>شرکت / روش ارسال</span><strong>{{ $latestShipment->carrier ?: $latestShipment->service ?: '—' }}</strong></div>
                        <div><span>کد رهگیری</span><strong dir="ltr">{{ $latestShipment->tracking_number ?: '—' }}</strong></div>
                        <div><span>وضعیت مرسوله</span><strong>{{ $latestShipment->status }}</strong></div>
                        <div><span>تاریخ ارسال</span><strong>{{ $latestShipment->shipped_at?->format('Y/m/d H:i') ?? '—' }}</strong></div>
                        <div><span>تاریخ تحویل</span><strong>{{ $latestShipment->delivered_at?->format('Y/m/d H:i') ?? '—' }}</strong></div>
                    </div>
                @endif
            </section>

            <section class="orders-panel">
                <div class="orders-panel-heading">
                    <div>
                        <h2>تاریخچه سفارش</h2>
                        <p>سوابق تغییر وضعیت و عملیات مدیران</p>
                    </div>
                </div>

                <div class="orders-timeline">
                    @forelse($order->statusHistory->sortByDesc('created_at') as $history)
                        <article class="orders-timeline-item">
                            <span class="orders-timeline-dot"></span>
                            <div>
                                <strong>{{ $statusLabels[$history->to_status] ?? $history->to_status }}</strong>
                                <p>{{ $history->note ?: 'بدون توضیحات' }}</p>
                                <small>
                                    {{ $history->created_at?->format('Y/m/d H:i') ?? '—' }}
                                    @if($history->admin)
                                        — {{ $history->admin->name }}
                                    @endif
                                </small>
                            </div>
                        </article>
                    @empty
                        <p class="orders-muted">تاریخچه‌ای برای این سفارش ثبت نشده است.</p>
                    @endforelse
                </div>
            </section>

        </div>

        <aside class="orders-detail-side">

            <section class="orders-panel orders-customer-panel">
                <h2>اطلاعات مشتری</h2>
                <div class="orders-customer-avatar">
                    {{ mb_substr($order->customer_name ?: 'م', 0, 1, 'UTF-8') }}
                </div>
                <strong>{{ $order->customer_name }}</strong>
                <span dir="ltr">{{ $order->customer_mobile }}</span>
                @if($order->customer_email)
                    <span>{{ $order->customer_email }}</span>
                @endif

                @if($order->customer)
                    <small>شناسه مشتری: {{ $faNumber($order->customer->id) }}</small>
                @endif
            </section>

            <section class="orders-panel">
                <h2>یادداشت مشتری</h2>
                <p class="orders-note-text">{{ $order->customer_note ?: 'مشتری توضیحی ثبت نکرده است.' }}</p>
            </section>

            @if($order->admin_note)
                <section class="orders-panel">
                    <h2>یادداشت مدیر</h2>
                    <p class="orders-note-text">{{ $order->admin_note }}</p>
                </section>
            @endif

            <section class="orders-panel orders-actions-panel">
                <h2>عملیات سفارش</h2>

                @if($order->status === 'pending')
                    <form
                        method="POST"
                        action="{{ route('admin.orders.confirm', $order) }}"
                        class="orders-action-form"
                    >
                        @csrf
                        @method('PATCH')

                        <label class="orders-confirm-check">
                            <input type="checkbox" name="payment_checked" value="1" required>
                            <span>وضعیت پرداخت یا تسویه این سفارش را بررسی کرده‌ام.</span>
                        </label>

                        <label class="orders-field-label" for="confirm-note">یادداشت تأیید (اختیاری)</label>
                        <textarea id="confirm-note" name="note" rows="2" placeholder="توضیحی برای ثبت در تاریخچه..."></textarea>

                        <button type="submit" class="orders-action-button primary">تأیید سفارش</button>
                    </form>
                @endif

                @if($order->status === 'confirmed' && $order->fulfillment_status === 'unfulfilled')
                    <form method="POST" action="{{ route('admin.orders.process', $order) }}" class="orders-action-form">
                        @csrf
                        @method('PATCH')
                        <label class="orders-field-label" for="process-note">یادداشت آماده‌سازی (اختیاری)</label>
                        <textarea id="process-note" name="note" rows="2" placeholder="توضیحات داخلی..."></textarea>
                        <button type="submit" class="orders-action-button primary">شروع آماده‌سازی</button>
                    </form>
                @endif

                @if($order->status === 'processing' && $order->fulfillment_status === 'processing')
                    <form method="POST" action="{{ route('admin.orders.ship', $order) }}" class="orders-action-form">
                        @csrf

                        <label class="orders-field-label" for="carrier">شرکت یا روش ارسال</label>
                        <input id="carrier" type="text" name="carrier" maxlength="80" required placeholder="مثلاً پست، تیپاکس...">

                        <label class="orders-field-label" for="tracking-number">کد رهگیری (اختیاری)</label>
                        <input id="tracking-number" type="text" name="tracking_number" maxlength="120" dir="ltr" placeholder="Tracking number">

                        <label class="orders-field-label" for="shipment-notes">توضیحات مرسوله (اختیاری)</label>
                        <textarea id="shipment-notes" name="notes" rows="2" maxlength="2000"></textarea>

                        <button type="submit" class="orders-action-button primary">
                            ثبت ارسال و خروج کالا از انبار
                        </button>
                    </form>
                @endif

                @if($order->status === 'shipped' && $order->fulfillment_status === 'shipped')
                    <form method="POST" action="{{ route('admin.orders.deliver', $order) }}" class="orders-action-form">
                        @csrf
                        @method('PATCH')
                        <label class="orders-field-label" for="deliver-note">یادداشت تحویل (اختیاری)</label>
                        <textarea id="deliver-note" name="note" rows="2"></textarea>
                        <button type="submit" class="orders-action-button success">ثبت تحویل به مشتری</button>
                    </form>
                @endif

                @if(
                    $canCancel
                    && (auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('orders.cancel'))
                )
                    <div class="orders-cancel-divider"></div>
                    <form
                        method="POST"
                        action="{{ route('admin.orders.cancel', $order) }}"
                        class="orders-action-form"
                        onsubmit="return confirm('از لغو این سفارش و آزادسازی رزروهای آن مطمئن هستید؟');"
                    >
                        @csrf

                        <label class="orders-field-label" for="cancel-reason">علت لغو سفارش</label>
                        <textarea id="cancel-reason" name="reason" rows="3" maxlength="500" required placeholder="علت لغو را بنویسید..."></textarea>

                        <button type="submit" class="orders-action-button danger">لغو سفارش و آزادسازی رزرو</button>
                    </form>
                @endif

                @if(
                    !in_array($order->status, ['pending', 'confirmed', 'processing', 'shipped'], true)
                    || ($order->status === 'pending' && !$canCancel)
                )
                    <p class="orders-no-actions">در وضعیت فعلی، عملیات دیگری برای این سفارش تعریف نشده است.</p>
                @endif
            </section>

        </aside>

    </div>
</div>

@endsection