<?php

namespace App\Services\Orders;

use App\Models\Admin;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\Product;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderCancellationService
{
    /*
    |--------------------------------------------------------------------------
    | لغو سفارش پرداخت‌نشده توسط مدیر
    |--------------------------------------------------------------------------
    */

    public function cancelByAdmin(
        Order $order,
        Admin $admin,
        string $reason
    ): bool {

        abort_unless(
            $admin->hasPermission('orders.cancel'),
            403
        );

        $reason = trim($reason);

        if ($reason === '' || mb_strlen($reason) > 500) {
            throw ValidationException::withMessages([
                'reason' => 'علت لغو سفارش معتبر نیست.',
            ]);
        }

        return $this->cancel(
            $order,
            $admin,
            $reason
        );
    }

    /*
    |--------------------------------------------------------------------------
    | لغو سفارش پرداخت‌نشده منقضی‌شده
    |--------------------------------------------------------------------------
    */

    public function expireUnpaid(
        Order $order,
        CarbonInterface $cutoff
    ): bool {

        return $this->cancel(
            $order,
            null,
            'مهلت پرداخت سفارش به پایان رسید.',
            $cutoff
        );
    }

    /*
    |--------------------------------------------------------------------------
    | منطق مشترک و اتمیک لغو سفارش
    |--------------------------------------------------------------------------
    */

    private function cancel(
        Order $order,
        ?Admin $admin,
        string $reason,
        ?CarbonInterface $cutoff = null
    ): bool {

        return DB::transaction(function () use (
            $order,
            $admin,
            $reason,
            $cutoff
        ): bool {

            /*
            |--------------------------------------------------------------------------
            | قفل سفارش
            |--------------------------------------------------------------------------
            */

            $order = Order::query()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            /*
            |--------------------------------------------------------------------------
            | جلوگیری از لغو تکراری
            |--------------------------------------------------------------------------
            */

            if ($order->status === 'cancelled') {
                return false;
            }

            /*
            |--------------------------------------------------------------------------
            | بررسی امکان لغو سفارش
            |--------------------------------------------------------------------------
            */

            if (
                $order->status !== 'pending'
                || $order->payment_status !== 'unpaid'
                || $order->fulfillment_status !== 'unfulfilled'
            ) {
                return false;
            }

            /*
            |--------------------------------------------------------------------------
            | بررسی انقضای سفارش
            |--------------------------------------------------------------------------
            */

            if (
                $cutoff !== null
                && (
                    $order->placed_at === null
                    || $order->placed_at->gt($cutoff)
                )
            ) {
                return false;
            }

            /*
            |--------------------------------------------------------------------------
            | دریافت اقلام دارای رزرو فعال
            |--------------------------------------------------------------------------
            */

            $items = $order->items()
                ->where('reserved_quantity', '>', 0)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            /*
            |--------------------------------------------------------------------------
            | آزادسازی موجودی رزروشده هر محصول
            |--------------------------------------------------------------------------
            */

            foreach (
                $items->groupBy('product_id')->sortKeys()
                as $productId => $productItems
            ) {

                $quantity = (int) $productItems
                    ->sum('reserved_quantity');

                $product = Product::query()
                    ->whereKey($productId)
                    ->lockForUpdate()
                    ->firstOrFail();

                $inventory = Inventory::query()
                    ->where('product_id', $product->id)
                    ->lockForUpdate()
                    ->first();

                /*
                |--------------------------------------------------------------------------
                | بررسی صحت موجودی انبار
                |--------------------------------------------------------------------------
                */

                if (! $inventory) {

                    throw ValidationException::withMessages([
                        'inventory' =>
                            "موجودی محصول {$product->name} پیدا نشد.",
                    ]);
                }

                if (
                    $inventory->reserved_quantity
                    < $quantity
                ) {

                    throw ValidationException::withMessages([
                        'inventory' =>
                            "موجودی رزروشده محصول {$product->name} ناسازگار است.",
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | کاهش موجودی رزروشده
                |--------------------------------------------------------------------------
                */

                $inventory->reserved_quantity -= $quantity;

                $inventory->save();

                /*
                |--------------------------------------------------------------------------
                | ثبت تاریخچه آزادسازی موجودی
                |--------------------------------------------------------------------------
                */

                InventoryMovement::create([

                    'product_id' => $product->id,

                    'admin_id' => $admin?->id,

                    'user_id' => null,

                    'order_id' => $order->id,

                    'type' => 'release',

                    // موجودی فیزیکی تغییر نمی‌کند.
                    'quantity_delta' => 0,

                    'quantity_after' => $inventory->quantity,

                    'reference' => $order->order_number,

                    'note' => "آزادسازی {$quantity} عدد از رزرو سفارش "
                        . $order->order_number,
                ]);

                /*
                |--------------------------------------------------------------------------
                | حذف رزرو فعال از اقلام سفارش
                |--------------------------------------------------------------------------
                */

                foreach ($productItems as $item) {

                    $item->update([
                        'reserved_quantity' => 0,
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | تغییر وضعیت سفارش
            |--------------------------------------------------------------------------
            */

            $previousStatus = $order->status;

            $order->update([

                'status' => 'cancelled',

                'cancelled_at' => now(),

                'cancellation_reason' => $reason,
            ]);

            /*
            |--------------------------------------------------------------------------
            | ثبت تاریخچه تغییر وضعیت
            |--------------------------------------------------------------------------
            */

            $order->statusHistory()->create([

                'admin_id' => $admin?->id,

                'user_id' => null,

                'from_status' => $previousStatus,

                'to_status' => 'cancelled',

                'note' => $reason,
            ]);

            return true;

        }, 3);
    }
}

