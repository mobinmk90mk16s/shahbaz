<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'compare_at_price',
        'image_path',
        'image_alt',
        'badge',
        'sizes',
        'colors',
        'is_active',
        'is_featured',
        'is_limited_collection',
        'sort_order',
        'sku',
        'barcode',
        'track_inventory',
        'uses_variant_inventory',
        'weight_grams',
        'meta_title',
        'meta_description',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'compare_at_price' => 'integer',
            'sizes' => 'array',
            'colors' => 'array',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'is_limited_collection' => 'boolean',
            'sort_order' => 'integer',
            'track_inventory' => 'boolean',
            'uses_variant_inventory' => 'boolean',
            'weight_grams' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    /**
     * استفاده از slug در آدرس محصولات
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * ارتباط با دسته‌بندی محصول
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * ارتباط با تصاویر گالری محصول
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)
            ->orderBy('sort_order');
    }

    /**
     * ارتباط با موجودی کلی محصول
     */
    public function inventory(): HasOne
    {
        return $this->hasOne(Inventory::class);
    }

    /**
     * ارتباط با موجودی مستقل رنگ و سایز
     */
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    /**
     * دریافت تنوع‌های فعال محصول
     */
    public function activeVariants(): HasMany
    {
        return $this->variants()
            ->where('is_active', true);
    }

    /**
     * ارتباط با گردش موجودی انبار
     */
    public function inventoryMovements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class);
    }

    /**
     * ارتباط با آیتم‌های سبد خرید
     */
    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * ارتباط با علاقه‌مندی‌های مشتریان
     */
    public function wishlistItems(): HasMany
    {
        return $this->hasMany(WishlistItem::class);
    }

    /**
     * دریافت محصولات فعال و منتشرشده
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->where(
                fn (Builder $published) => $published
                    ->whereNull('published_at')
                    ->orWhere('published_at', '<=', now())
            )
            ->whereHas(
                'category',
                fn (Builder $category) => $category
                    ->where('is_active', true)
            );
    }

    /**
     * محاسبه درصد تخفیف محصول
     */
    public function getDiscountPercentAttribute(): int
    {
        if (
            ! $this->compare_at_price
            || $this->compare_at_price <= $this->price
        ) {
            return 0;
        }

        return (int) round(
            (1 - ($this->price / $this->compare_at_price)) * 100
        );
    }

    /**
     * تولید آدرس تصویر محصول
     */
    public function getImageUrlAttribute(): string
    {
        $path = trim((string) $this->image_path);

        if ($path === '') {
            return asset(
                'assets/images/product-placeholder.svg'
            );
        }

        return asset($path);
    }
}