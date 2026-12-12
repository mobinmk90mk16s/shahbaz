<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderReturn extends Model
{
    public const ACTIVE_STATUSES = [
        'pending',
        'approved',
        'received',
    ];

    public const STATUS_LABELS = [
        'pending' => 'در انتظار بررسی',
        'approved' => 'تأیید شده؛ در انتظار دریافت کالا',
        'rejected' => 'رد شده',
        'received' => 'کالا دریافت و بررسی شد',
        'cancelled' => 'انصراف مشتری',
    ];

    protected $fillable = [
        'return_number',
        'order_id',
        'order_item_id',
        'customer_id',
        'quantity',
        'restocked_quantity',
        'reason',
        'status',
        'customer_message',
        'inspection_note',
        'reviewed_by',
        'received_by',
        'reviewed_at',
        'received_at',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'restocked_quantity' => 'integer',
            'reviewed_at' => 'datetime',
            'received_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(
            OrderItem::class,
            'order_item_id'
        );
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(
            Admin::class,
            'reviewed_by'
        );
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(
            Admin::class,
            'received_by'
        );
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status]
            ?? 'وضعیت نامشخص';
    }
}

