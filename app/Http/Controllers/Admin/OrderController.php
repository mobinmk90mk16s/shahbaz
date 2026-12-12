<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Order;
use App\Services\Orders\OrderCancellationService;
use App\Services\Orders\OrderFulfillmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    private const ORDER_STATUSES = [
        'pending',
        'confirmed',
        'processing',
        'shipped',
        'completed',
        'cancelled',
        'on_hold',
    ];

    private const PAYMENT_STATUSES = [
        'unpaid',
        'pending',
        'paid',
        'failed',
        'refunded',
        'partially_refunded',
    ];

    private const FULFILLMENT_STATUSES = [
        'unfulfilled',
        'processing',
        'shipped',
        'delivered',
        'returned',
    ];

    /**
     * فهرست سفارش‌ها همراه با جست‌وجو، فیلتر و آمار.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', Rule::in(self::ORDER_STATUSES)],
            'payment_status' => ['nullable', Rule::in(self::PAYMENT_STATUSES)],
            'fulfillment_status' => ['nullable', Rule::in(self::FULFILLMENT_STATUSES)],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'sort' => ['nullable', Rule::in([
                'newest',
                'oldest',
                'amount_asc',
                'amount_desc',
            ])],
        ]);

        $query = Order::query()
            ->with([
                'items:id,order_id,product_name,quantity',
                'shipments:id,order_id,status,tracking_number,carrier',
            ]);

        if (! empty($filters['q'])) {
            $term = trim($filters['q']);

            $query->where(function ($builder) use ($term): void {
                $builder
                    ->where('order_number', 'like', '%' . $term . '%')
                    ->orWhere('customer_name', 'like', '%' . $term . '%')
                    ->orWhere('customer_mobile', 'like', '%' . $term . '%');
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['payment_status'])) {
            $query->where('payment_status', $filters['payment_status']);
        }

        if (! empty($filters['fulfillment_status'])) {
            $query->where('fulfillment_status', $filters['fulfillment_status']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        match ($filters['sort'] ?? 'newest') {
            'oldest' => $query->oldest('created_at'),
            'amount_asc' => $query->orderBy('grand_total'),
            'amount_desc' => $query->orderByDesc('grand_total'),
            default => $query->latest('created_at'),
        };

        $orders = $query
            ->paginate(15)
            ->withQueryString();

        $metrics = [
            'total' => Order::query()->count(),
            'pending' => Order::query()->where('status', 'pending')->count(),
            'processing' => Order::query()
                ->where('fulfillment_status', 'processing')
                ->count(),
            'shipped' => Order::query()
                ->where('fulfillment_status', 'shipped')
                ->count(),
            'today' => Order::query()
                ->whereDate('created_at', today())
                ->count(),
        ];

        return view('admin.orders.index', [
            'orders' => $orders,
            'metrics' => $metrics,
            'filters' => $filters,
        ]);
    }

    /**
     * نمایش جزئیات و تاریخچه یک سفارش.
     */
    public function show(Order $order): View
    {
        $order->load([
            'customer:id,name,mobile,email',
            'items.product:id,name,slug,image_path,sku',
            'shipments',
            'statusHistory.admin:id,name',
            'payments',
        ]);

        return view('admin.orders.show', [
            'order' => $order,
        ]);
    }

    /**
     * تأیید عملیاتی سفارش.
     *
     * وضعیت پرداخت در این عملیات تغییر نمی‌کند؛ مدیر باید پیش از تأیید
     * وضعیت پرداخت یا روش تسویه خارج از پنل را بررسی کرده باشد.
     */
    public function confirm(
        Request $request,
        Order $order,
        OrderFulfillmentService $fulfillment
    ): RedirectResponse {
        $validated = $request->validate([
            'payment_checked' => ['required', 'accepted'],
            'note' => ['nullable', 'string', 'max:500'],
        ], [
            'payment_checked.accepted' =>
                'برای تأیید سفارش، ابتدا بررسی وضعیت پرداخت را تأیید کنید.',
        ]);

        $fulfillment->confirm(
            $order,
            $this->currentAdmin($request),
            $validated['note'] ?? null
        );

        return $this->showRedirect($order)
            ->with('success', 'سفارش با موفقیت تأیید شد.');
    }

    /**
     * شروع آماده‌سازی سفارش تأییدشده.
     */
    public function process(
        Request $request,
        Order $order,
        OrderFulfillmentService $fulfillment
    ): RedirectResponse {
        $validated = $request->validate([
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $fulfillment->startProcessing(
            $order,
            $this->currentAdmin($request),
            $validated['note'] ?? null
        );

        return $this->showRedirect($order)
            ->with('success', 'آماده‌سازی سفارش آغاز شد.');
    }

    /**
     * ثبت ارسال و تبدیل رزروهای فعال به خروج قطعی انبار.
     */
    public function ship(
        Request $request,
        Order $order,
        OrderFulfillmentService $fulfillment
    ): RedirectResponse {
        $validated = $request->validate([
            'carrier' => ['required', 'string', 'max:80'],
            'tracking_number' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'carrier.required' => 'نام شرکت یا روش ارسال را وارد کنید.',
        ]);

        $fulfillment->ship(
            $order,
            $this->currentAdmin($request),
            $validated['carrier'],
            $validated['tracking_number'] ?? null,
            $validated['notes'] ?? null
        );

        return $this->showRedirect($order)
            ->with('success', 'ارسال ثبت شد و خروج کالا از انبار با موفقیت انجام گرفت.');
    }

    /**
     * ثبت تحویل نهایی سفارش به مشتری.
     */
    public function deliver(
        Request $request,
        Order $order,
        OrderFulfillmentService $fulfillment
    ): RedirectResponse {
        $validated = $request->validate([
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $fulfillment->deliver(
            $order,
            $this->currentAdmin($request),
            $validated['note'] ?? null
        );

        return $this->showRedirect($order)
            ->with('success', 'تحویل سفارش ثبت شد.');
    }

    /**
     * لغو سفارش پرداخت‌نشده و آزادسازی رزروهای آن.
     */
    public function cancel(
        Request $request,
        Order $order,
        OrderCancellationService $cancellations
    ): RedirectResponse {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ], [
            'reason.required' => 'برای لغو سفارش، علت آن را وارد کنید.',
        ]);

        $cancelled = $cancellations->cancelByAdmin(
            $order,
            $this->currentAdmin($request),
            $validated['reason']
        );

        if (! $cancelled) {
            return back()->withErrors([
                'order' => 'این سفارش در وضعیت فعلی قابل لغو نیست.',
            ]);
        }

        return $this->showRedirect($order)
            ->with('success', 'سفارش لغو و موجودی رزروشده آن آزاد شد.');
    }

    private function currentAdmin(Request $request): Admin
    {
        $admin = $request->user('admin');

        abort_unless($admin instanceof Admin, 403);

        return $admin;
    }

    private function showRedirect(Order $order): RedirectResponse
    {
        return redirect()->route('admin.orders.show', $order);
    }
}