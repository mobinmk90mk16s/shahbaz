<?php

namespace App\Services\Inventory;

use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class InventoryService
{
    /**
     * ثبت موجودی اولیه محصول
     */
    public function initialize(
        Product $product,
        int $quantity,
        int $lowStockThreshold,
        bool $allowBackorder,
        User $actor,
        ?string $note = null
    ): Inventory {
        if ($quantity < 0 || $lowStockThreshold < 0) {
            throw ValidationException::withMessages([
                'inventory_quantity' => 'مقادیر موجودی معتبر نیستند.',
            ]);
        }

        return DB::transaction(function () use (
            $product,
            $quantity,
            $lowStockThreshold,
            $allowBackorder,
            $actor,
            $note
        ) {
            $inventory = Inventory::query()
                ->where('product_id', $product->id)
                ->lockForUpdate()
                ->first();

            if ($inventory) {
                throw new RuntimeException(
                    'برای این محصول قبلاً رکورد موجودی ایجاد شده است.'
                );
            }

            $inventory = Inventory::create([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'reserved_quantity' => 0,
                'low_stock_threshold' => $lowStockThreshold,
                'allow_backorder' => $allowBackorder,
            ]);

            if ($quantity > 0) {
                $this->recordMovement(
                    $product,
                    $actor,
                    'receipt',
                    $quantity,
                    $quantity,
                    'admin-product-create',
                    $note ?? 'ثبت موجودی اولیه محصول'
                );
            }

            return $inventory;
        });
    }

    /**
     * اصلاح موجودی محصول
     */
    public function adjust(
        Product $product,
        int $targetQuantity,
        int $lowStockThreshold,
        bool $allowBackorder,
        User $actor,
        ?string $note = null
    ): Inventory {
        if ($targetQuantity < 0 || $lowStockThreshold < 0) {
            throw ValidationException::withMessages([
                'inventory_quantity' => 'موجودی و حد هشدار نمی‌توانند منفی باشند.',
            ]);
        }

        return DB::transaction(function () use (
            $product,
            $targetQuantity,
            $lowStockThreshold,
            $allowBackorder,
            $actor,
            $note
        ) {
            $inventory = Inventory::query()
                ->where('product_id', $product->id)
                ->lockForUpdate()
                ->first();

            // فعال‌سازی کنترل موجودی برای محصولی که قبلاً موجودی نداشته است.
            if (! $inventory) {
                $inventory = Inventory::create([
                    'product_id' => $product->id,
                    'quantity' => $targetQuantity,
                    'reserved_quantity' => 0,
                    'low_stock_threshold' => $lowStockThreshold,
                    'allow_backorder' => $allowBackorder,
                ]);

                if ($targetQuantity > 0) {
                    $this->recordMovement(
                        $product,
                        $actor,
                        'receipt',
                        $targetQuantity,
                        $targetQuantity,
                        'admin-inventory-enable',
                        $note ?? 'ثبت موجودی هنگام فعال‌سازی کنترل انبار'
                    );
                }

                return $inventory;
            }

            $reserved = (int) $inventory->reserved_quantity;

            if ($targetQuantity < $reserved) {
                throw ValidationException::withMessages([
                    'inventory_quantity' =>
                        'موجودی کل نمی‌تواند کمتر از تعداد رزروشده باشد. تعداد رزروشده: '
                        . $reserved,
                ]);
            }

            $oldQuantity = (int) $inventory->quantity;

            $delta = $targetQuantity - $oldQuantity;

            $inventory->quantity = $targetQuantity;
            $inventory->low_stock_threshold = $lowStockThreshold;
            $inventory->allow_backorder = $allowBackorder;
            $inventory->save();

            // فقط در صورت تغییر واقعی تعداد، گردش ثبت می‌کنیم.
            if ($delta !== 0) {
                $this->recordMovement(
                    $product,
                    $actor,
                    'adjustment',
                    $delta,
                    $targetQuantity,
                    'admin-inventory-adjustment',
                    $note ?? 'اصلاح موجودی توسط مدیر'
                );
            }

            return $inventory;
        });
    }

    /**
     * ثبت گردش موجودی
     */
    private function recordMovement(
        Product $product,
        User $actor,
        string $type,
        int $delta,
        int $quantityAfter,
        string $reference,
        string $note
    ): void {
        InventoryMovement::create([
            'product_id' => $product->id,
            'user_id' => $actor->id,
            'order_id' => null,
            'type' => $type,
            'quantity_delta' => $delta,
            'quantity_after' => $quantityAfter,
            'reference' => $reference,
            'note' => $note,
        ]);
    }
}
