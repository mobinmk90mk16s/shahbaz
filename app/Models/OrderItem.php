<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'product_variant_id',
        'product_name',
        'product_slug',
        'sku',
        'product_image',
        'selected_size',
        'selected_color',
        'options',
        'unit_price',
        'quantity',
        'reserved_quantity',
        'line_discount',
        'line_total',
    ];

    protected function casts(): array
    {
        return [
            'product_variant_id' => 'integer',
            'options' => 'array',
            'unit_price' => 'integer',
            'quantity' => 'integer',
            'reserved_quantity' => 'integer',
            'line_discount' => 'integer',
            'line_total' => 'integer',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * ترکیب رنگ و سایز ثبت‌شده در سفارش
     */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(
            ProductVariant::class,
            'product_variant_id'
        );
    }

    /**
     * درخواست‌های مرجوعی این قلم سفارش
     */
    public function returnRequests(): HasMany
    {
        return $this->hasMany(
            OrderReturn::class,
            'order_item_id'
        );
    }
}