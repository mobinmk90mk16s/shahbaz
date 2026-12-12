<?php

namespace App\Services\Orders;

use App\Models\Admin;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Shipment;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderFulfillmentService
{
    /**
     * تأیید سفارش بدون تغییر وضعیت پرداخت یا موجودی انبار.
     */
    public function confirm(
        Order $order,
        Admin $admin,
        ?string $note = null
    ): Order {
        return DB::transaction(function () use ($order, $admin, $note): Order {
            $order = $this->lockOrder($order);

            if ($order->status !== 'pending') {
                $this->reject('فقط سفارش‌های در انتظار بررسی قابل تأیید هستند.');
            }

            $previousStatus = $order->status;
            $order->status = 'confirmed';
            $order->save();

            $this->recordStatus(
                $order,
                $admin,
                $previousStatus,
                'confirmed',
                $this->cleanNote($note) ?? 'سفارش توسط مدیر تأیید شد.'
            );

            return $this->reload($order);
        }, 3);
    }

    /**
     * شروع آماده‌سازی سفارش تأییدشده.
     */
    public function startProcessing(
        Order $order,
        Admin $admin,
        ?string $note = null
    ): Order {
        return DB::transaction(function () use ($order, $admin, $note): Order {
            $order = $this->lockOrder($order);

            if (
                $order->status !== 'confirmed'
                || $order->fulfillment_status !== 'unfulfilled'
            ) {
                $this->reject('فقط سفارش تأییدشده و آماده‌سازی‌نشده قابل پردازش است.');
            }

            $previousStatus = $order->status;

            $order->status = 'processing';
            $order->fulfillment_status = 'processing';
            $order->save();

            $this->recordStatus(
                $order,
                $admin,
                $previousStatus,
                'processing',
                $this->cleanNote($note) ?? 'آماده‌سازی سفارش آغاز شد.'
            );

            return $this->reload($order);
        }, 3);
    }

    /**
     * ثبت ارسال و تبدیل رزرو فعال به فروش قطعی.
     *
     * کاهش موجودی فیزیکی، کاهش رزرو و ثبت گردش sale همگی در یک
     * تراکنش انجام می‌شوند؛ در صورت بروز خطا هیچ‌کدام ثبت نمی‌شوند.
     */
    public function ship(
        Order $order,
        Admin $admin,
        string $carrier,
        ?string $trackingNumber = null,
        ?string $notes = null
    ): Order {
        $carrier = trim($carrier);
        $trackingNumber = $trackingNumber !== null
            ? trim($trackingNumber)
            : null;
        $notes = $this->cleanNote($notes, 2000);

        if ($carrier === '') {
            $this->reject('نام شرکت یا روش ارسال الزامی است.');
        }

        return DB::transaction(function () use (
            $order,
            $admin,
            $carrier,
            $trackingNumber,
            $notes
        ): Order {
            $order = $this->lockOrder($order);

            if (
                $order->status !== 'processing'
                || $order->fulfillment_status !== 'processing'
            ) {
                $this->reject('فقط سفارش در حال آماده‌سازی قابل ارسال است.');
            }

            $items = $order->items()
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($items->isEmpty()) {
                $this->reject('این سفارش هیچ قلمی ندارد و قابل ارسال نیست.');
            }

            $reservedItems = $items->filter(
                fn (OrderItem $item): bool => (int) $item->reserved_quantity > 0
            );

            if ($reservedItems->contains(
                fn (OrderItem $item): bool => $item->product_id === null
            )) {
                $this->reject(
                    'یکی از کالاهای رزروشده دیگر به محصول موجود متصل نیست؛ ابتدا اطلاعات انبار بررسی شود.'
                );
            }

            /*
             * قفل و مصرف موجودی به ترتیب شناسه محصول انجام می‌شود
             * تا احتمال deadlock در سفارش‌های چندقلمی کمتر شود.
             */
            foreach ($reservedItems->groupBy('product_id')->sortKeys() as $productId => $productItems) {
                $this->consumeReservedStock(
                    (int) $productId,
                    $productItems,
                    $order,
                    $admin
                );
            }

            $shipment = Shipment::query()
                ->where('order_id', $order->id)
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            if (! $shipment) {
                $shipment = new Shipment();
                $shipment->order_id = $order->id;
            }

            $shipment->carrier = $carrier;
            $shipment->tracking_number = $trackingNumber !== ''
                ? $trackingNumber
                : null;
            $shipment->status = 'shipped';
            $shipment->shipped_at = now();

            if ($notes !== null) {
                $shipment->notes = $notes;
            }

            $shipment->save();

            $previousStatus = $order->status;
            $order->status = 'shipped';
            $order->fulfillment_status = 'shipped';
            $order->save();

            $historyNote = 'سفارش ارسال شد؛ خروج قطعی کالا از انبار ثبت شد.';
            if ($trackingNumber !== null && $trackingNumber !== '') {
                $historyNote .= ' کد رهگیری: ' . $trackingNumber;
            }

            $this->recordStatus(
                $order,
                $admin,
                $previousStatus,
                'shipped',
                $historyNote
            );

            return $this->reload($order);
        }, 3);
    }

    /**
     * ثبت تحویل سفارش.
     */
    public function deliver(
        Order $order,
        Admin $admin,
        ?string $note = null
    ): Order {
        return DB::transaction(function () use ($order, $admin, $note): Order {
            $order = $this->lockOrder($order);

            if (
                $order->status !== 'shipped'
                || $order->fulfillment_status !== 'shipped'
            ) {
                $this->reject('فقط سفارش ارسال‌شده قابل ثبت به‌عنوان تحویل‌شده است.');
            }

            $shipment = Shipment::query()
                ->where('order_id', $order->id)
                ->where('status', 'shipped')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            if (! $shipment) {
                $this->reject('اطلاعات مرسوله ارسال‌شده پیدا نشد.');
            }

            $shipment->status = 'delivered';
            $shipment->delivered_at = now();
            $shipment->save();

            $previousStatus = $order->status;
            $order->status = 'completed';
            $order->fulfillment_status = 'delivered';
            $order->save();

            $this->recordStatus(
                $order,
                $admin,
                $previousStatus,
                'completed',
                $this->cleanNote($note) ?? 'تحویل سفارش به مشتری ثبت شد.'
            );

            return $this->reload($order);
        }, 3);
    }

    /**
     * مصرف رزرو یک محصول و ثبت گردش فروش.
     *
     * @param Collection<int, OrderItem> $items
     */
    private function consumeReservedStock(
        int $productId,
        Collection $items,
        Order $order,
        Admin $admin
    ): void {
        $quantity = (int) $items->sum(
            fn (OrderItem $item): int => (int) $item->reserved_quantity
        );

        if ($quantity <= 0) {
            return;
        }

        $product = Product::query()
            ->whereKey($productId)
            ->lockForUpdate()
            ->first();

        if (! $product) {
            $this->reject('محصول رزروشده پیدا نشد؛ خروج انبار قابل ثبت نیست.');
        }

        $inventory = Inventory::query()
            ->where('product_id', $productId)
            ->lockForUpdate()
            ->first();

        if (! $inventory) {
            $this->reject("رکورد انبار محصول «{$product->name}» پیدا نشد.");
        }

        if ((int) $inventory->reserved_quantity < $quantity) {
            $this->reject(
                "موجودی رزروشده محصول «{$product->name}» با اقلام سفارش سازگار نیست."
            );
        }

        if ((int) $inventory->quantity < $quantity) {
            $this->reject(
                "موجودی فیزیکی محصول «{$product->name}» برای ارسال کافی نیست."
            );
        }

        $inventory->quantity = (int) $inventory->quantity - $quantity;
        $inventory->reserved_quantity = (int) $inventory->reserved_quantity - $quantity;
        $inventory->save();

        InventoryMovement::create([
            'product_id' => $product->id,
            'admin_id' => $admin->id,
            'user_id' => null,
            'order_id' => $order->id,
            'type' => 'sale',
            'quantity_delta' => -$quantity,
            'quantity_after' => $inventory->quantity,
            'reference' => $order->order_number,
            'note' => "خروج قطعی {$quantity} عدد برای ارسال سفارش {$order->order_number}",
        ]);

        foreach ($items as $item) {
            $item->reserved_quantity = 0;
            $item->save();
        }
    }

    private function lockOrder(Order $order): Order
    {
        return Order::query()
            ->whereKey($order->getKey())
            ->lockForUpdate()
            ->firstOrFail();
    }

    private function recordStatus(
        Order $order,
        Admin $admin,
        ?string $from,
        string $to,
        string $note
    ): void {
        $order->statusHistory()->create([
            'admin_id' => $admin->id,
            'user_id' => null,
            'from_status' => $from,
            'to_status' => $to,
            'note' => $note,
        ]);
    }

    private function reload(Order $order): Order
    {
        return Order::query()
            ->with([
                'items',
                'shipments',
                'statusHistory.admin:id,name',
            ])
            ->findOrFail($order->id);
    }

    private function cleanNote(?string $note, int $maxLength = 500): ?string
    {
        if ($note === null) {
            return null;
        }

        $note = trim($note);

        if ($note === '') {
            return null;
        }

        if (mb_strlen($note) > $maxLength) {
            $this->reject('طول توضیحات از حد مجاز بیشتر است.');
        }

        return $note;
    }

    private function reject(string $message): never
    {
        throw ValidationException::withMessages([
            'order' => $message,
        ]);
    }
}
