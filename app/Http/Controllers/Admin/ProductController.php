<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\ProductImage;
use App\Models\Admin;
use App\Services\Inventory\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class ProductController extends Controller
{
    public function __construct(
        private readonly InventoryService $inventoryService
    ) {
    }

    /**
     * فهرست محصولات همراه با جست‌وجو، فیلتر و صفحه‌بندی
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'status' => ['nullable', Rule::in(['all', 'active', 'inactive'])],
            'stock' => ['nullable', Rule::in([
                'all',
                'available',
                'low',
                'out',
                'untracked',
            ])],
            'sort' => ['nullable', Rule::in([
                'newest',
                'oldest',
                'name',
                'price_asc',
                'price_desc',
            ])],
        ]);

        $query = Product::query()
            ->with(['category', 'inventory', 'images'])
            ->withCount('images');

        if (! empty($filters['q'])) {
            $term = trim($filters['q']);

            $like = '%' . str_replace(
                ['%', '_'],
                ['\\%', '\\_'],
                $term
            ) . '%';

            $query->where(function ($builder) use ($like) {
                $builder
                    ->where('name', 'like', $like)
                    ->orWhere('sku', 'like', $like)
                    ->orWhere('barcode', 'like', $like);
            });
        }

        if (! empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        match ($filters['status'] ?? 'all') {
            'active' => $query->where('is_active', true),
            'inactive' => $query->where('is_active', false),
            default => null,
        };

        match ($filters['stock'] ?? 'all') {
            'untracked' => $query->where('track_inventory', false),

            'available' => $query
                ->where('track_inventory', true)
                ->whereHas('inventory', fn ($inventory) =>
                    $inventory->whereColumn(
                        'quantity',
                        '>',
                        'reserved_quantity'
                    )
                ),

            'low' => $query
                ->where('track_inventory', true)
                ->whereHas('inventory', function ($inventory) {
                    $inventory
                        ->whereColumn(
                            'quantity',
                            '>',
                            'reserved_quantity'
                        )
                        ->whereRaw(
                            '(quantity - reserved_quantity) <= low_stock_threshold'
                        );
                }),

            'out' => $query
                ->where('track_inventory', true)
                ->where(function ($builder) {
                    $builder
                        ->whereDoesntHave('inventory')
                        ->orWhereHas('inventory', fn ($inventory) =>
                            $inventory->whereColumn(
                                'quantity',
                                '<=',
                                'reserved_quantity'
                            )
                        );
                }),

            default => null,
        };

        match ($filters['sort'] ?? 'newest') {
            'oldest' => $query->oldest(),
            'name' => $query->orderBy('name'),
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            default => $query->latest(),
        };

        return view('admin.products.index', [
            'products' => $query->paginate(15)->withQueryString(),
            'categories' => $this->activeCategories(),
            'filters' => $filters,
        ]);
    }

    /**
     * نمایش فرم افزودن محصول
     */
    public function create(): View
    {
        return view('admin.products.create', [
            'categories' => $this->activeCategories(),
            'defaultLowStockThreshold' => (int) StoreSetting::getValue(
                'inventory.default_low_stock_threshold',
                5
            ),
        ]);
    }

    /**
     * ثبت محصول جدید
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProduct($request);

        $storedPaths = [];
        $mainImagePath = null;
        $galleryPaths = [];

        try {
            if ($request->hasFile('image')) {
                $mainImagePath = $this->storeImage(
                    $request->file('image')
                );

                $storedPaths[] = $mainImagePath;
            }

            foreach (($request->file('images') ?? []) as $image) {
                $path = $this->storeImage($image);

                $galleryPaths[] = $path;
                $storedPaths[] = $path;
            }

            DB::transaction(function () use (
                $request,
                $data,
                $mainImagePath,
                $galleryPaths
            ) {
                $product = Product::create(
                    $this->productAttributes(
                        $request,
                        $data,
                        $mainImagePath
                    )
                );

                $this->syncInventory(
                    $request,
                    $product,
                    true
                );

                $this->attachGalleryImages(
                    $product,
                    $galleryPaths
                );
            });
        } catch (Throwable $exception) {
            $this->deleteManagedImages($storedPaths);

            throw $exception;
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'محصول جدید با موفقیت ثبت شد.');
    }

    /**
     * نمایش جزئیات محصول
     */
    public function show(Product $product): View
    {
        $product->load([
            'category.parent',
            'images',
            'inventory',
            'inventoryMovements' => fn ($query) =>
                $query->with('user:id,name')->latest()->limit(20),
        ]);

        return view('admin.products.show', [
            'product' => $product,
        ]);
    }

    /**
     * نمایش فرم ویرایش محصول
     */
    public function edit(Product $product): View
    {
        $product->load([
            'category.parent',
            'images',
            'inventory',
        ]);

        return view('admin.products.edit', [
            'product' => $product,
            'categories' => $this->activeCategories(),
            'defaultLowStockThreshold' => (int) StoreSetting::getValue(
                'inventory.default_low_stock_threshold',
                5
            ),
        ]);
    }

    /**
     * ذخیره تغییرات محصول
     */
    public function update(
        Request $request,
        Product $product
    ): RedirectResponse {
        $data = $this->validateProduct($request, $product);

        $oldImagePath = $product->image_path;
        $newImagePath = null;

        $storedPaths = [];
        $galleryPaths = [];

        try {
            if ($request->hasFile('image')) {
                $newImagePath = $this->storeImage(
                    $request->file('image')
                );

                $storedPaths[] = $newImagePath;
            }

            foreach (($request->file('images') ?? []) as $image) {
                $path = $this->storeImage($image);

                $galleryPaths[] = $path;
                $storedPaths[] = $path;
            }

            DB::transaction(function () use (
                $request,
                $data,
                $product,
                $newImagePath,
                $galleryPaths
            ) {
                $product->update(
                    $this->productAttributes(
                        $request,
                        $data,
                        $newImagePath ?? $product->image_path,
                        $product
                    )
                );

                $this->syncInventory(
                    $request,
                    $product,
                    false
                );

                $this->attachGalleryImages(
                    $product,
                    $galleryPaths
                );
            });
        } catch (Throwable $exception) {
            $this->deleteManagedImages($storedPaths);

            throw $exception;
        }

        // پس از ثبت موفق تغییرات، تصویر اصلی قبلی حذف می‌شود.
        if ($newImagePath && $oldImagePath !== $newImagePath) {
            $this->deleteManagedImages([$oldImagePath]);
        }

        return redirect()
            ->route('admin.products.show', $product)
            ->with('success', 'تغییرات محصول با موفقیت ذخیره شد.');
    }

    /**
     * آرشیو محصول به جای حذف دائمی
     */
    public function destroy(Product $product): RedirectResponse
    {
        $product->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'محصول با موفقیت بایگانی شد.');
    }

    /**
     * قوانین اعتبارسنجی محصول
     */
    private function validateProduct(
        Request $request,
        ?Product $product = null
    ): array {
        $skuRule = Rule::unique('products', 'sku');
        $barcodeRule = Rule::unique('products', 'barcode');

        if ($product) {
            $skuRule->ignore($product->id);
            $barcodeRule->ignore($product->id);
        }

        return $request->validate([
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')
                    ->where(fn ($query) =>
                        $query->where('is_active', true)
                    ),
            ],

            'name' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string'],

            'price' => ['required', 'integer', 'min:0'],
            'compare_at_price' => [
                'nullable',
                'integer',
                'gt:price',
            ],

            'sku' => ['nullable', 'string', 'max:80', $skuRule],
            'barcode' => ['nullable', 'string', 'max:100', $barcodeRule],

            'badge' => ['nullable', 'string', 'max:80'],
            'image_alt' => ['nullable', 'string', 'max:180'],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'images' => ['nullable', 'array', 'max:8'],
            'images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'sizes' => ['nullable', 'array', 'max:30'],
            'sizes.*' => ['string', 'max:40'],

            'colors' => ['nullable', 'array', 'max:30'],
            'colors.*' => ['string', 'max:60'],

            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'is_limited_collection' => ['nullable', 'boolean'],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
                'max:65535',
            ],

            'track_inventory' => ['nullable', 'boolean'],

            'weight_grams' => ['nullable', 'integer', 'min:0'],

            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'published_at' => ['nullable', 'date'],

            'inventory_quantity' => ['nullable', 'integer', 'min:0'],
            'low_stock_threshold' => ['nullable', 'integer', 'min:0'],
            'allow_backorder' => ['nullable', 'boolean'],
        ]);
    }

    /**
     * آماده‌سازی اطلاعات قابل ذخیره در جدول محصولات
     */
    private function productAttributes(
        Request $request,
        array $data,
        ?string $imagePath,
        ?Product $product = null
    ): array {
        return [
            'category_id' => $data['category_id'],

            'name' => $data['name'],

            'slug' => $this->makeUniqueSlug(
                $data['slug'] ?? $data['name'],
                $product
            ),

            'description' => $data['description'] ?? null,

            'price' => $data['price'],
            'compare_at_price' => $data['compare_at_price'] ?? null,

            'image_path' => $imagePath,
            'image_alt' => $data['image_alt'] ?? $data['name'],

            'badge' => $data['badge'] ?? null,

            'sizes' => $data['sizes'] ?? [],
            'colors' => $data['colors'] ?? [],

            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
            'is_limited_collection' => $request->boolean('is_limited_collection'),

            'sort_order' => $data['sort_order'] ?? 0,

            'sku' => $data['sku'] ?? null,
            'barcode' => $data['barcode'] ?? null,

            'track_inventory' => $request->boolean('track_inventory'),

            'weight_grams' => $data['weight_grams'] ?? null,

            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,

            'published_at' => $data['published_at'] ?? null,
        ];
    }

    /**
     * تولید Slug یکتا
     */
    private function makeUniqueSlug(
        string $value,
        ?Product $product = null
    ): string {
        $base = Str::slug(trim($value));

        if ($base === '') {
            $base = 'product-' . Str::lower(Str::random(8));
        }

        $slug = $base;
        $counter = 2;

        while (
            Product::query()
                ->where('slug', $slug)
                ->when(
                    $product,
                    fn ($query) => $query->where(
                        'id',
                        '!=',
                        $product->id
                    )
                )
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    /**
     * دریافت دسته‌بندی‌های فعال
     */
    private function activeCategories()
    {
        return Category::query()
            ->where('is_active', true)
            ->with('parent:id,name')
            ->orderBy('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    /**
     * ذخیره تصویر روی فضای عمومی Laravel
     */
    private function storeImage(UploadedFile $image): string
    {
        $path = $image->store('products', 'public');

        if (! $path) {
            throw new \RuntimeException(
                'ذخیره تصویر محصول انجام نشد.'
            );
        }

        return 'storage/' . $path;
    }

    /**
     * اضافه کردن تصاویر گالری
     */
    private function attachGalleryImages(
        Product $product,
        array $paths
    ): void {
        if (empty($paths)) {
            return;
        }

        $nextSortOrder = (int) (
            $product->images()->max('sort_order') ?? -1
        ) + 1;

        foreach ($paths as $index => $path) {
            ProductImage::create([
                'product_id' => $product->id,
                'path' => $path,
                'alt' => $product->name,
                'sort_order' => $nextSortOrder + $index,
                'is_primary' => false,
            ]);
        }
    }

    /**
     * اتصال سرویس انبار به کنترلر محصولات
     */
    private function syncInventory(
        Request $request,
        Product $product,
        bool $isNew
    ): void {
        // با غیرفعال‌کردن کنترل موجودی، سوابق قبلی پاک نمی‌شوند.
        if (! $request->boolean('track_inventory')) {
            return;
        }

        $actor = $request->user('admin');

        if (! ($actor instanceof Admin)) {
            abort(401);
        }

        $quantity = (int) $request->input(
            'inventory_quantity',
            0
        );

        $threshold = (int) $request->input(
            'low_stock_threshold',
            (int) StoreSetting::getValue(
                'inventory.default_low_stock_threshold',
                5
            )
        );

        $allowBackorder = $request->boolean('allow_backorder');

        if ($isNew) {
            $this->inventoryService->initialize(
                $product,
                $quantity,
                $threshold,
                $allowBackorder,
                $actor,
                'ثبت موجودی اولیه از طریق پنل مدیریت محصولات'
            );

            return;
        }

        $this->inventoryService->adjust(
            $product,
            $quantity,
            $threshold,
            $allowBackorder,
            $actor,
            'اصلاح موجودی از طریق پنل مدیریت محصولات'
        );
    }

    /**
     * حذف امن فایل‌های مدیریت‌شده محصولات
     */
    private function deleteManagedImages(array $paths): void
    {
        foreach ($paths as $path) {
            if (
                is_string($path)
                && Str::startsWith($path, 'storage/products/')
            ) {
                Storage::disk('public')->delete(
                    Str::after($path, 'storage/')
                );
            }
        }
    }
}