<?php

namespace App\Services\Inventory;

use App\Models\Admin;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Models\Product;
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
        Admin $actor,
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
     * اصلاح موجودی نهایی محصول
     */
    public function adjust(
        Product $product,
        int $targetQuantity,
        int $lowStockThreshold,
        bool $allowBackorder,
        Admin $actor,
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
     * افزایش موجودی محصول
     */
    public function receive(
        Product $product,
        int $quantity,
        Admin $actor,
        ?string $note = null
    ): Inventory {
        if ($quantity <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'تعداد کالای ورودی باید بیشتر از صفر باشد.',
            ]);
        }

        return $this->move(
            $product,
            $quantity,
            $actor,
            'receipt',
            $note
        );
    }

    /**
     * کاهش موجودی محصول
     */
    public function issue(
        Product $product,
        int $quantity,
        Admin $actor,
        ?string $note = null
    ): Inventory {
        if ($quantity <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'تعداد کالای خروجی باید بیشتر از صفر باشد.',
            ]);
        }

        return $this->move(
            $product,
            -$quantity,
            $actor,
            'adjustment',
            $note
        );
    }

    /**
     * اجرای امن عملیات ورود یا خروج کالا
     */
    private function move(
        Product $product,
        int $delta,
        Admin $actor,
        string $type,
        ?string $note
    ): Inventory {
        return DB::transaction(function () use (
            $product,
            $delta,
            $actor,
            $type,
            $note
        ) {
            // قفل محصول برای جلوگیری از هم‌زمانی عملیات ایجاد موجودی
            $lockedProduct = Product::query()
                ->whereKey($product->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedProduct->track_inventory) {
                throw ValidationException::withMessages([
                    'quantity' => 'کنترل موجودی برای این محصول فعال نیست.',
                ]);
            }

            $inventory = Inventory::query()
                ->where('product_id', $lockedProduct->id)
                ->lockForUpdate()
                ->first();

            // ایجاد رکورد موجودی در اولین ورود کالا
            if (! $inventory) {
                if ($delta < 0) {
                    throw ValidationException::withMessages([
                        'quantity' => 'برای این محصول موجودی ثبت‌شده‌ای وجود ندارد.',
                    ]);
                }

                $inventory = Inventory::create([
                    'product_id' => $lockedProduct->id,
                    'quantity' => 0,
                    'reserved_quantity' => 0,
                    'low_stock_threshold' => 5,
                    'allow_backorder' => false,
                ]);
            }

            $oldQuantity = (int) $inventory->quantity;
            $reserved = (int) $inventory->reserved_quantity;
            $newQuantity = $oldQuantity + $delta;

            if ($newQuantity < $reserved) {
                throw ValidationException::withMessages([
                    'quantity' =>
                        'موجودی قابل خروج کافی نیست. تعداد رزروشده: '
                        . $reserved
                        . ' عدد.',
                ]);
            }

            $inventory->quantity = $newQuantity;
            $inventory->save();

            $this->recordMovement(
                $lockedProduct,
                $actor,
                $type,
                $delta,
                $newQuantity,
                $type === 'receipt'
                    ? 'admin-inventory-receipt'
                    : 'admin-inventory-issue',
                $note ?? (
                    $type === 'receipt'
                        ? 'ورود کالا به انبار'
                        : 'خروج کالا از انبار'
                )
            );

            return $inventory;
        });
    }

    /**
     * ثبت گردش موجودی
     */
    private function recordMovement(
        Product $product,
        Admin $actor,
        string $type,
        int $delta,
        int $quantityAfter,
        string $reference,
        string $note
    ): void {
        InventoryMovement::create([
            'product_id' => $product->id,
            'admin_id' => $actor->id,
            'user_id' => null,
            'order_id' => null,
            'type' => $type,
            'quantity_delta' => $delta,
            'quantity_after' => $quantityAfter,
            'reference' => $reference,
            'note' => $note,
        ]);
    }
}