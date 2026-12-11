<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = request()->user();

        $isOrderStaffOnly = $user->hasRole('order_staff')
            && ! $user->isSuperAdmin()
            && ! $user->hasRole('store_manager');

        // آمار واقعی سفارش‌ها
        $metrics = [
            'orders_total' => Order::query()->count(),

            'orders_new' => Order::query()
                ->where('status', 'pending')
                ->count(),

            'orders_today' => Order::query()
                ->whereDate('created_at', today())
                ->count(),
        ];

        // آخرین سفارش‌های ثبت‌شده
        $latestOrders = Order::query()
            ->select([
                'id',
                'order_number',
                'customer_name',
                'customer_mobile',
                'status',
                'payment_status',
                'grand_total',
                'created_at',
            ])
            ->latest('created_at')
            ->limit(8)
            ->get();

        // فعالیت مدیران فقط برای مدیر اصلی
        $activities = collect();

        if ($user->isSuperAdmin()) {
            $activities = AdminActivityLog::query()
                ->with('user:id,name')
                ->latest('created_at')
                ->limit(6)
                ->get();
        }

        // فهرست محصولات تک‌مانده
        $lowStockProducts = collect();

        // آمار فروشگاه برای مدیران مجاز
        if (! $isOrderStaffOnly) {

            $metrics += [

                'sales_today' => Order::query()
                    ->where('payment_status', 'paid')
                    ->whereDate('created_at', today())
                    ->sum('grand_total'),

                'sales_month' => Order::query()
                    ->where('payment_status', 'paid')
                    ->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->sum('grand_total'),

                'products_active' => Product::query()
                    ->where('is_active', true)
                    ->count(),

                'products_out_of_stock' => Inventory::query()
                    ->whereColumn(
                        'quantity',
                        '<=',
                        'reserved_quantity'
                    )
                    ->count(),

                'products_low_stock' => Inventory::query()
                    ->whereColumn(
                        'quantity',
                        '>',
                        'reserved_quantity'
                    )
                    ->whereRaw(
                        '(quantity - reserved_quantity) <= low_stock_threshold'
                    )
                    ->count(),

            ];

            $lowStockProducts = Product::active()
                ->with('inventory')
                ->where('track_inventory', true)
                ->whereHas('inventory', function ($query) {
                    $query->whereRaw(
                        '(quantity - reserved_quantity) <= 2'
                    );
                })
                ->orderByRaw(
                    '(SELECT quantity - reserved_quantity
                      FROM inventories
                      WHERE inventories.product_id = products.id
                      LIMIT 1) ASC'
                )
                ->limit(8)
                ->get();
        }

        return view('admin.dashboard', [
            'metrics' => $metrics,
            'latestOrders' => $latestOrders,
            'activities' => $activities,
            'isOrderStaffOnly' => $isOrderStaffOnly,
            'lowStockProducts' => $lowStockProducts,
        ]);
    }
}
