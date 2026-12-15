<?php

namespace App\Services\Orders;

use App\Models\Admin;
use App\Models\Customer;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderReturn;
use App\Models\Product;
use App\Models\Shipment;
use App\Models\StoreSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ReturnService
{
    /*
    |--------------------------------------------------------------------------
    | ثبت درخواست مرجوعی توسط مشتری
    |--------------------------------------------------------------------------
    */

    public function create(
        Customer $customer,
        int $itemId,
        int $quantity,
        string $reason
    ): OrderReturn {
        abort_unless($customer->is_active, 403);

        return DB::transaction(function () use (
            $customer,
            $itemId,
            $quantity,
            $reason
        ) {
            $item = OrderItem::query()
                ->whereKey($itemId)
                ->whereHas('order', function ($query) use ($customer) {
                    $query->where('customer_id', $customer->id);
                })
                ->firstOrFail();

            $order = Order::query()
                ->whereKey($item->order_id)
                ->where('customer_id', $customer->id)
                ->lockForUpdate()
                ->firstOrFail();

            $item = OrderItem::query()
                ->whereKey($itemId)
                ->where('order_id', $order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $order->status !== 'completed'
                || $order->fulfillment_status !== 'delivered'
            ) {
                $this->rejectValidation(
                    'order',
                    'فقط سفارش‌های تحویل‌شده قابل مرجوعی هستند.'
                );
            }

            $shipment = Shipment::query()
                ->where('order_id', $order->id)
                ->where('status', 'delivered')
                ->whereNotNull('delivered_at')
                ->orderByDesc('delivered_at')
                ->first();

            $returnWindowHours = max(
                1,
                (int) StoreSetting::getValue(
                    'returns.window_hours',
                    48
                )
            );

            if (
                ! $shipment
                || now()->greaterThan(
                    $shipment->delivered_at
                        ->copy()
                        ->addHours($returnWindowHours)
                )
            ) {
                $this->rejectValidation(
                    'order',
                    "مهلت ثبت درخواست مرجوعی تا {$returnWindowHours} ساعت پس از تحویل سفارش است."
                );
            }

            if ($quantity < 1) {
                $this->rejectValidation(
                    'quantity',
                    'تعداد کالا باید حداقل یک عدد باشد.'
                );
            }

            $reason = trim($reason);

            if (
                mb_strlen($reason) < 5
                || mb_strlen($reason) > 2000
            ) {
                $this->rejectValidation(
                    'reason',
                    'دلیل مرجوعی باید بین ۵ تا ۲۰۰۰ کاراکتر باشد.'
                );
            }

            $requestedQuantity = (int) OrderReturn::query()
                ->where('order_item_id', $item->id)
                ->whereIn(
                    'status',
                    OrderReturn::ACTIVE_STATUSES
                )
                ->sum('quantity');

            $availableQuantity = max(
                0,
                $item->quantity - $requestedQuantity
            );

            if ($quantity > $availableQuantity) {
                $this->rejectValidation(
                    'quantity',
                    "حداکثر تعداد قابل مرجوعی {$availableQuantity} عدد است."
                );
            }

            return OrderReturn::create([
                'return_number' => 'RT-' . Str::ulid(),
                'order_id' => $order->id,
                'order_item_id' => $item->id,
                'customer_id' => $customer->id,
                'quantity' => $quantity,
                'restocked_quantity' => 0,
                'reason' => $reason,
                'status' => 'pending',
            ]);
        }, 3);
    }

    /*
    |--------------------------------------------------------------------------
    | تأیید درخواست مرجوعی
    |--------------------------------------------------------------------------
    */

    public function approve(
        Admin $admin,
        OrderReturn $orderReturn,
        ?string $message = null
    ): OrderReturn {
        $this->authorizeAdmin($admin);

        return DB::transaction(function () use (
            $admin,
            $orderReturn,
            $message
        ) {
            $orderReturn = $this->lockReturn($orderReturn);

            $this->ensureStatus($orderReturn, 'pending');

            $orderReturn->update([
                'status' => 'approved',
                'customer_message' => $message
                    ?: 'درخواست مرجوعی شما تأیید شد. برای تحویل کالا با فروشگاه هماهنگ کنید.',
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
            ]);

            return $orderReturn->refresh();
        }, 3);
    }

    /*
    |--------------------------------------------------------------------------
    | رد درخواست مرجوعی
    |--------------------------------------------------------------------------
    */

    public function reject(
        Admin $admin,
        OrderReturn $orderReturn,
        string $message
    ): OrderReturn {
        $this->authorizeAdmin($admin);

        return DB::transaction(function () use (
            $admin,
            $orderReturn,
            $message
        ) {
            $orderReturn = $this->lockReturn($orderReturn);

            $this->ensureStatus($orderReturn, 'pending');

            $message = trim($message);

            if (
                mb_strlen($message) < 3
                || mb_strlen($message) > 2000
            ) {
                $this->rejectValidation(
                    'customer_message',
                    'دلیل رد درخواست را به‌درستی وارد کنید.'
                );
            }

            $orderReturn->update([
                'status' => 'rejected',
                'customer_message' => $message,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
            ]);

            return $orderReturn->refresh();
        }, 3);
    }

    /*
    |--------------------------------------------------------------------------
    | دریافت فیزیکی کالا و بررسی سلامت
    |--------------------------------------------------------------------------
    */

    public function receive(
        Admin $admin,
        OrderReturn $orderReturn,
        int $restockQuantity,
        ?string $inspectionNote = null,
        ?string $customerMessage = null
    ): OrderReturn {
        $this->authorizeAdmin($admin);

        return DB::transaction(function () use (
            $admin,
            $orderReturn,
            $restockQuantity,
            $inspectionNote,
            $customerMessage
        ) {
            $orderReturn = $this->lockReturn($orderReturn);

            $this->ensureStatus($orderReturn, 'approved');

            if (
                $restockQuantity < 0
                || $restockQuantity > $orderReturn->quantity
            ) {
                $this->rejectValidation(
                    'restocked_quantity',
                    'تعداد کالای قابل بازگشت به انبار نامعتبر است.'
                );
            }

            if ($restockQuantity < $orderReturn->quantity) {
                if (blank($inspectionNote)) {
                    $this->rejectValidation(
                        'inspection_note',
                        'دلیل بازنگشتن تمام کالاها به موجودی قابل فروش را وارد کنید.'
                    );
                }
            }

            $item = OrderItem::query()
                ->whereKey($orderReturn->order_item_id)
                ->where('order_id', $orderReturn->order_id)
                ->lockForUpdate()
                ->firstOrFail();

            /*
            |--------------------------------------------------------------------------
            | بازگرداندن کالاهای سالم به انبار
            |--------------------------------------------------------------------------
            */

            if ($restockQuantity > 0) {
                if (! $item->product_id) {
                    $this->rejectValidation(
                        'product',
                        'محصول اصلی دیگر در سیستم وجود ندارد.'
                    );
                }

                $product = Product::query()
                    ->whereKey($item->product_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (! $product->track_inventory) {
                    $this->rejectValidation(
                        'restocked_quantity',
                        'مدیریت موجودی این محصول فعال نیست.'
                    );
                }

                $inventory = Inventory::query()
                    ->where('product_id', $product->id)
                    ->lockForUpdate()
                    ->first();

                if (! $inventory) {
                    $this->rejectValidation(
                        'inventory',
                        'رکورد موجودی محصول یافت نشد.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | کنترل خروج واقعی کالا از انبار
                |--------------------------------------------------------------------------
                */

                $soldQuantity = abs(
                    (int) InventoryMovement::query()
                        ->where('order_id', $orderReturn->order_id)
                        ->where('product_id', $product->id)
                        ->where('type', 'sale')
                        ->where('quantity_delta', '<', 0)
                        ->sum('quantity_delta')
                );

                $previousReturns = (int) InventoryMovement::query()
                    ->where('order_id', $orderReturn->order_id)
                    ->where('product_id', $product->id)
                    ->where('type', 'return')
                    ->where('quantity_delta', '>', 0)
                    ->sum('quantity_delta');

                $maximumRestock = max(
                    0,
                    $soldQuantity - $previousReturns
                );

                if ($restockQuantity > $maximumRestock) {
                    $this->rejectValidation(
                        'restocked_quantity',
                        'تعداد مرجوعی از خروج ثبت‌شده کالا در انبار بیشتر است.'
                    );
                }

                $inventory->quantity =
                    (int) $inventory->quantity + $restockQuantity;

                $inventory->save();

                /*
                |--------------------------------------------------------------------------
                | ثبت گردش مرجوعی در تاریخچه انبار
                |--------------------------------------------------------------------------
                */

                InventoryMovement::create([
                    'product_id' => $product->id,
                    'admin_id' => $admin->id,
                    'user_id' => null,
                    'order_id' => $orderReturn->order_id,
                    'type' => 'return',
                    'quantity_delta' => $restockQuantity,
                    'quantity_after' => $inventory->quantity,
                    'reference' => $orderReturn->return_number,
                    'note' => sprintf(
                        'بازگشت %d عدد کالا به انبار بابت مرجوعی %s',
                        $restockQuantity,
                        $orderReturn->return_number
                    ),
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | ثبت نتیجه نهایی دریافت کالا
            |--------------------------------------------------------------------------
            */

            $orderReturn->update([
                'status' => 'received',
                'restocked_quantity' => $restockQuantity,
                'inspection_note' => $inspectionNote,
                'customer_message' => $customerMessage
                    ?: 'کالای مرجوعی شما دریافت و بررسی شد.',
                'received_by' => $admin->id,
                'received_at' => now(),
            ]);

            return $orderReturn->refresh();
        }, 3);
    }

    /*
    |--------------------------------------------------------------------------
    | انصراف مشتری از درخواست مرجوعی
    |--------------------------------------------------------------------------
    */

    public function cancel(
        Customer $customer,
        OrderReturn $orderReturn
    ): OrderReturn {
        abort_unless($customer->is_active, 403);

        return DB::transaction(function () use (
            $customer,
            $orderReturn
        ) {
            abort_unless(
                (int) $orderReturn->customer_id === (int) $customer->id,
                404
            );

            $orderReturn = $this->lockReturn($orderReturn);

            abort_unless(
                (int) $orderReturn->customer_id === (int) $customer->id,
                404
            );

            $this->ensureStatus($orderReturn, 'pending');

            $orderReturn->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'customer_message' => 'درخواست توسط مشتری لغو شد.',
            ]);

            return $orderReturn->refresh();
        }, 3);
    }

    /*
    |--------------------------------------------------------------------------
    | قفل سفارش و درخواست مرجوعی
    |--------------------------------------------------------------------------
    */

    private function lockReturn(
        OrderReturn $orderReturn
    ): OrderReturn {
        Order::query()
            ->whereKey($orderReturn->order_id)
            ->lockForUpdate()
            ->firstOrFail();

        return OrderReturn::query()
            ->whereKey($orderReturn->id)
            ->where('order_id', $orderReturn->order_id)
            ->lockForUpdate()
            ->firstOrFail();
    }

    /*
    |--------------------------------------------------------------------------
    | بررسی مجوز مدیر
    |--------------------------------------------------------------------------
    */

    private function authorizeAdmin(Admin $admin): void
    {
        abort_unless(
            $admin->is_active
            && $admin->isAdminMember()
            && $admin->hasPermission('returns.manage'),
            403
        );
    }

    /*
    |--------------------------------------------------------------------------
    | کنترل وضعیت درخواست
    |--------------------------------------------------------------------------
    */

    private function ensureStatus(
        OrderReturn $orderReturn,
        string $expectedStatus
    ): void {
        if ($orderReturn->status !== $expectedStatus) {
            $this->rejectValidation(
                'status',
                'انجام این عملیات در وضعیت فعلی درخواست امکان‌پذیر نیست.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | خطای اعتبارسنجی
    |--------------------------------------------------------------------------
    */

    private function rejectValidation(
        string $field,
        string $message
    ): never {
        throw ValidationException::withMessages([
            $field => $message,
        ]);
    }
}
