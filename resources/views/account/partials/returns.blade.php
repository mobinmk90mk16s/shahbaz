@php
    $statusClasses = [
        'pending' => 'pending',
        'approved' => 'approved',
        'rejected' => 'rejected',
        'received' => 'received',
        'cancelled' => 'cancelled',
    ];
@endphp

<div class="return-dashboard">

    {{-- آمار مرجوعی‌ها --}}

    <div class="return-stat-grid">

        <article class="return-stat-card">
            <small>کل درخواست‌ها</small>
            <strong>{{ $returnStats['total'] ?? 0 }}</strong>
        </article>

        <article class="return-stat-card">
            <small>در انتظار بررسی</small>
            <strong>{{ $returnStats['pending'] ?? 0 }}</strong>
        </article>

        <article class="return-stat-card">
            <small>تأیید شده</small>
            <strong>{{ $returnStats['approved'] ?? 0 }}</strong>
        </article>

        <article class="return-stat-card">
            <small>دریافت و بررسی شده</small>
            <strong>{{ $returnStats['received'] ?? 0 }}</strong>
        </article>

    </div>


    {{-- خطاهای اعتبارسنجی --}}

    @if($errors->any())

        <div class="return-alert">

            <strong>لطفاً موارد زیر را بررسی کن:</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>

    @endif


    {{-- ثبت درخواست جدید --}}

    <section class="account-section">

        <div class="section-title-row">

            <div>
                <h3>ثبت درخواست مرجوعی</h3>

                <p>
                    فقط کالاهای سفارش‌های تحویل‌شده
                    در این قسمت قابل انتخاب هستند.
                </p>
            </div>

        </div>


        @forelse($returnOrders as $order)

            <article class="return-order-card">

                <header class="return-order-header">

                    <div>
                        <small>شماره سفارش</small>

                        <strong>
                            {{ $order->order_number }}
                        </strong>
                    </div>

                    <span>
                        {{ $order->placed_at?->format('Y/m/d') }}
                    </span>

                </header>


                <div class="return-order-items">

                    @foreach($order->items as $item)

                        @php
                            $requestedQuantity = (int) $item
                                ->returnRequests
                                ->sum('quantity');

                            $availableQuantity = max(
                                0,
                                (int) $item->quantity - $requestedQuantity
                            );
                        @endphp

                        @if($availableQuantity > 0)

                            <article class="return-item-card">

                                <div class="return-item-info">

                                    @if($item->product_image)

                                        <img
                                            src="{{ asset($item->product_image) }}"
                                            alt="{{ $item->product_name }}"
                                            loading="lazy"
                                        >

                                    @else

                                        <div class="return-item-placeholder">
                                            ▤
                                        </div>

                                    @endif


                                    <div>

                                        <strong>
                                            {{ $item->product_name }}
                                        </strong>

                                        <small>
                                            تعداد خرید:
                                            {{ $item->quantity }}
                                        </small>

                                        @if($item->selected_size)
                                            <small>
                                                سایز:
                                                {{ $item->selected_size }}
                                            </small>
                                        @endif

                                        @if($item->selected_color)
                                            <small>
                                                رنگ:
                                                {{ $item->selected_color }}
                                            </small>
                                        @endif

                                        <small class="return-available">
                                            تعداد باقی‌مانده قابل درخواست:
                                            {{ $availableQuantity }}
                                        </small>

                                    </div>

                                </div>


                                <form
                                    action="{{ route('account.returns.store') }}"
                                    method="POST"
                                    class="return-request-form"
                                >

                                    @csrf

                                    <input
                                        type="hidden"
                                        name="order_item_id"
                                        value="{{ $item->id }}"
                                    >

                                    <label>

                                        تعداد مرجوعی

                                        <input
                                            type="number"
                                            name="quantity"
                                            min="1"
                                            max="{{ $availableQuantity }}"
                                            value="{{ old('order_item_id') == $item->id ? old('quantity', 1) : 1 }}"
                                            required
                                        >

                                    </label>


                                    <label class="return-reason-field">

                                        دلیل درخواست مرجوعی

                                        <textarea
                                            name="reason"
                                            rows="3"
                                            minlength="5"
                                            maxlength="2000"
                                            required
                                            placeholder="لطفاً دلیل مرجوعی کالا را توضیح بده..."
                                        >{{ old('order_item_id') == $item->id ? old('reason') : '' }}</textarea>

                                    </label>


                                    <button
                                        type="submit"
                                        class="account-primary-button"
                                    >
                                        ثبت درخواست مرجوعی
                                    </button>

                                </form>

                            </article>

                        @endif

                    @endforeach

                </div>

            </article>

        @empty

            <div class="account-empty">

                <span>↩</span>

                <h3>کالای قابل مرجوعی وجود ندارد</h3>

                <p>
                    در حال حاضر سفارش تحویل‌شده‌ای با
                    کالای باقی‌مانده برای مرجوعی نداری.
                </p>

                <a href="{{ route('account.index', ['tab' => 'orders']) }}">
                    مشاهده سفارش‌ها
                </a>

            </div>

        @endforelse

    </section>


    {{-- تاریخچه درخواست‌ها --}}

    <section class="account-section">

        <div class="section-title-row">

            <div>
                <h3>تاریخچه درخواست‌های من</h3>

                <p>
                    مشاهده وضعیت و جزئیات درخواست‌های مرجوعی
                </p>
            </div>

            <span class="section-count">
                {{ $returnStats['total'] ?? 0 }} درخواست
            </span>

        </div>


        <div class="return-history-list">

            @forelse($returnRequests as $return)

                <article class="return-history-card">

                    <div class="return-history-header">

                        <div>

                            <strong>
                                {{ $return->return_number }}
                            </strong>

                            <small>
                                سفارش:
                                {{ $return->order?->order_number ?? 'نامشخص' }}
                            </small>

                        </div>


                        <span class="return-status-badge {{ $statusClasses[$return->status] ?? '' }}">

                            {{ $return->status_label }}

                        </span>

                    </div>


                    <div class="return-history-product">

                        @if($return->item?->product_image)

                            <img
                                src="{{ asset($return->item->product_image) }}"
                                alt="{{ $return->item->product_name }}"
                                loading="lazy"
                            >

                        @endif

                        <div>

                            <strong>
                                {{ $return->item?->product_name ?? 'محصول حذف‌شده' }}
                            </strong>

                            <small>
                                تعداد درخواستی:
                                {{ $return->quantity }}
                            </small>

                            @if($return->item?->selected_size)
                                <small>
                                    سایز:
                                    {{ $return->item->selected_size }}
                                </small>
                            @endif

                            @if($return->item?->selected_color)
                                <small>
                                    رنگ:
                                    {{ $return->item->selected_color }}
                                </small>
                            @endif

                        </div>

                    </div>


                    <div class="return-history-reason">

                        <strong>دلیل مرجوعی:</strong>

                        <p>{{ $return->reason }}</p>

                    </div>


                    @if($return->customer_message)

                        <div class="return-customer-message">

                            <strong>پیام فروشگاه:</strong>

                            <p>
                                {{ $return->customer_message }}
                            </p>

                        </div>

                    @endif


                    <div class="return-history-footer">

                        <small>
                            تاریخ ثبت:
                            {{ $return->created_at?->format('Y/m/d H:i') }}
                        </small>


                        @if($return->status === 'pending')

                            <form
                                action="{{ route('account.returns.cancel', $return) }}"
                                method="POST"
                                onsubmit="return confirm('آیا از لغو درخواست مرجوعی مطمئنی؟')"
                            >

                                @csrf

                                <button
                                    type="submit"
                                    class="return-cancel-button"
                                >
                                    لغو درخواست
                                </button>

                            </form>

                        @endif

                    </div>

                </article>

            @empty

                <div class="account-empty">

                    <span>↩</span>

                    <h3>هنوز درخواست مرجوعی ثبت نکرده‌ای</h3>

                    <p>
                        پس از ثبت درخواست، وضعیت و نتیجه
                        بررسی آن را در این قسمت مشاهده می‌کنی.
                    </p>

                </div>

            @endforelse

        </div>


        @if($returnRequests && $returnRequests->hasPages())

            <div class="account-pagination">

                {{ $returnRequests->links() }}

            </div>

        @endif

    </section>

</div>
