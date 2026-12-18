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
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class ProductController extends Controller
{
    public function __construct(
        private readonly InventoryService $inventoryService
    ) {
    }

    /**
     * فهرست محصولات
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'category_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
            ],
            'status' => [
                'nullable',
                Rule::in(['all', 'active', 'inactive']),
            ],
            'stock' => [
                'nullable',
                Rule::in([
                    'all',
                    'available',
                    'low',
                    'out',
                    'untracked',
                ]),
            ],
            'sort' => [
                'nullable',
                Rule::in([
                    'newest',
                    'oldest',
                    'name',
                    'price_asc',
                    'price_desc',
                ]),
            ],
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
            $query->where(
                'category_id',
                $filters['category_id']
            );
        }

        match ($filters['status'] ?? 'all') {
            'active' => $query->where('is_active', true),
            'inactive' => $query->where('is_active', false),
            default => null,
        };

        match ($filters['stock'] ?? 'all') {
            'untracked' => $query
                ->where('track_inventory', false),

            'available' => $query
                ->where('track_inventory', true)
                ->whereHas(
                    'inventory',
                    fn ($inventory) => $inventory
                        ->whereColumn(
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
                        ->orWhereHas(
                            'inventory',
                            fn ($inventory) => $inventory
                                ->whereColumn(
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
            'products' => $query
                ->paginate(15)
                ->withQueryString(),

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
                    $data,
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
            ->with(
                'success',
                $data['uses_variant_inventory']
                    ? 'محصول و موجودی ترکیب‌ها ذخیره شد. تا تکمیل خرید، محصول غیرفعال است.'
                    : 'محصول جدید با موفقیت ثبت شد.'
            );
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
            'variants',
            'inventoryMovements' => fn ($query) =>
                $query->with('user:id,name')
                    ->latest()
                    ->limit(20),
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
            'variants',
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
                $product = Product::query()
                    ->whereKey($product->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $product->uses_variant_inventory
                    !== $data['uses_variant_inventory']
                ) {
                    throw ValidationException::withMessages([
                        'uses_variant_inventory' =>
                            'نوع موجودی تغییر کرده است. صفحه را دوباره باز کنید.',
                    ]);
                }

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
                    $data,
                    false
                );

                if ($newImagePath) {
                    $product->images()->update([
                        'is_primary' => false,
                    ]);
                }

                $this->attachGalleryImages(
                    $product,
                    $galleryPaths
                );
            });
        } catch (Throwable $exception) {
            $this->deleteManagedImages($storedPaths);

            throw $exception;
        }

        // جلوگیری از حذف تصاویری که هنوز استفاده می‌شوند
        if (
            $newImagePath
            && $oldImagePath
            && $oldImagePath !== $newImagePath
            && ! Product::query()
                ->where('image_path', $oldImagePath)
                ->exists()
            && ! ProductImage::query()
                ->where('path', $oldImagePath)
                ->exists()
        ) {
            $this->deleteManagedImages([$oldImagePath]);
        }

        $product->refresh();

        return redirect()
            ->route('admin.products.show', $product)
            ->with(
                'success',
                $data['uses_variant_inventory']
                    ? 'تغییرات و موجودی ترکیب‌ها ذخیره شد. محصول فعلاً غیرفعال است.'
                    : 'تغییرات محصول با موفقیت ذخیره شد.'
            );
    }

    /**
     * بایگانی محصول
     */
    public function destroy(Product $product): RedirectResponse
    {
        $product->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with(
                'success',
                'محصول با موفقیت بایگانی شد.'
            );
    }

    /**
     * اعتبارسنجی اطلاعات محصول
     */
    private function validateProduct(
        Request $request,
        ?Product $product = null
    ): array {
        $skuRule = Rule::unique('products', 'sku');

        $barcodeRule = Rule::unique(
            'products',
            'barcode'
        );

        if ($product) {
            $skuRule->ignore($product->id);
            $barcodeRule->ignore($product->id);
        }

        $data = $request->validate([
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

            'sku' => [
                'nullable',
                'string',
                'max:80',
                $skuRule,
            ],

            'barcode' => [
                'nullable',
                'string',
                'max:100',
                $barcodeRule,
            ],

            'badge' => ['nullable', 'string', 'max:80'],

            'image_alt' => [
                'nullable',
                'string',
                'max:180',
            ],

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

            'sizes' => [
                'nullable',
                'array',
                'max:30',
            ],

            'sizes.*' => [
                'nullable',
                'string',
                'max:40',
            ],

            'colors' => [
                'nullable',
                'array',
                'max:30',
            ],

            'colors.*' => [
                'nullable',
                'string',
                'max:60',
            ],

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

            'uses_variant_inventory' => [
                'nullable',
                'boolean',
            ],

            'variants' => [
                'nullable',
                'array',
                'max:100',
            ],

            'variants.*' => [
                'array:size,color,quantity',
            ],

            'variants.*.size' => [
                'nullable',
                'string',
                'max:40',
            ],

            'variants.*.color' => [
                'nullable',
                'string',
                'max:60',
            ],

            'variants.*.quantity' => [
                'required',
                'integer',
                'min:0',
                'max:1000000',
            ],

            'weight_grams' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'meta_title' => [
                'nullable',
                'string',
                'max:180',
            ],

            'meta_description' => [
                'nullable',
                'string',
                'max:320',
            ],

            'published_at' => ['nullable', 'date'],

            'inventory_quantity' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'low_stock_threshold' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'allow_backorder' => [
                'nullable',
                'boolean',
            ],
        ], [
            'image.uploaded' =>
                'آپلود تصویر اصلی ناموفق بود. حجم فایل را بررسی کنید.',

            'image.image' =>
                'فایل انتخاب‌شده باید یک تصویر معتبر باشد.',

            'image.mimes' =>
                'فرمت تصویر باید JPG، PNG یا WebP باشد.',

            'image.max' =>
                'حجم تصویر اصلی نباید بیشتر از ۵ مگابایت باشد.',

            'images.array' =>
                'تصاویر گالری باید به‌درستی انتخاب شوند.',

            'images.max' =>
                'حداکثر ۸ تصویر گالری قابل انتخاب است.',

            'images.*.uploaded' =>
                'آپلود یکی از تصاویر گالری ناموفق بود.',

            'images.*.image' =>
                'تمام فایل‌های گالری باید تصویر معتبر باشند.',

            'images.*.mimes' =>
                'فرمت تصاویر گالری باید JPG، PNG یا WebP باشد.',

            'images.*.max' =>
                'حجم هر تصویر گالری نباید بیشتر از ۵ مگابایت باشد.',

            'variants.max' =>
                'حداکثر ۱۰۰ ترکیب رنگ و سایز مجاز است.',

            'variants.*.quantity.required' =>
                'موجودی همه ترکیب‌ها را وارد کنید.',

            'variants.*.quantity.integer' =>
                'موجودی باید عدد صحیح باشد.',

            'variants.*.quantity.min' =>
                'موجودی نمی‌تواند منفی باشد.',

            'variants.*.quantity.max' =>
                'موجودی هر ترکیب حداکثر یک میلیون عدد است.',
        ]);

        $data['sizes'] = $this->normalizeOptions(
            $data['sizes'] ?? []
        );

        $data['colors'] = $this->normalizeOptions(
            $data['colors'] ?? []
        );

        $data['uses_variant_inventory'] = $request->boolean(
            'uses_variant_inventory'
        );

        // جلوگیری از تغییر نوع موجودی محصولات قبلی
        if (
            $product
            && $product->uses_variant_inventory
                !== $data['uses_variant_inventory']
        ) {
            throw ValidationException::withMessages([
                'uses_variant_inventory' =>
                    'فعلاً تغییر نوع موجودی محصول ثبت‌شده مجاز نیست.',
            ]);
        }

        if ($data['uses_variant_inventory']) {
            $data['variants'] = $this->validateVariantRows(
                $data
            );
        } else {
            $data['variants'] = [];
        }

        return $data;
    }

    /**
     * حذف مقادیر خالی و تکراری رنگ و سایز
     */
    private function normalizeOptions(array $values): array
    {
        $result = [];

        foreach ($values as $value) {
            $value = trim((string) $value);

            if ($value !== '') {
                $result[mb_strtolower($value)] ??= $value;
            }
        }

        return array_values($result);
    }

    /**
     * تولید کلید یکتای ترکیب
     */
    private function variantKey(
        string $size,
        string $color
    ): string {
        return json_encode(
            [
                mb_strtolower($size),
                mb_strtolower($color),
            ],
            JSON_THROW_ON_ERROR
        );
    }

    /**
     * اعتبارسنجی ترکیب‌های رنگ و سایز
     */
    private function validateVariantRows(array $data): array
    {
        if (
            empty($data['sizes'])
            && empty($data['colors'])
        ) {
            throw ValidationException::withMessages([
                'variants' =>
                    'حداقل یک رنگ یا سایز وارد کنید.',
            ]);
        }

        $expected = [];

        foreach ($data['sizes'] ?: [''] as $size) {
            foreach ($data['colors'] ?: [''] as $color) {
                $key = $this->variantKey($size, $color);

                $expected[$key] = [
                    'size' => $size,
                    'color' => $color,
                ];
            }
        }

        if (count($expected) > 100) {
            throw ValidationException::withMessages([
                'variants' =>
                    'تعداد ترکیب‌های رنگ و سایز نمی‌تواند از ۱۰۰ بیشتر شود.',
            ]);
        }

        $result = [];

        foreach ($data['variants'] ?? [] as $row) {
            $key = $this->variantKey(
                trim((string) ($row['size'] ?? '')),
                trim((string) ($row['color'] ?? ''))
            );

            if (
                ! isset($expected[$key])
                || isset($result[$key])
            ) {
                throw ValidationException::withMessages([
                    'variants' =>
                        'یک ترکیب رنگ و سایز تکراری یا نامعتبر است.',
                ]);
            }

            $result[$key] = $expected[$key] + [
                'quantity' => (int) $row['quantity'],
            ];
        }

        if (count($result) !== count($expected)) {
            throw ValidationException::withMessages([
                'variants' =>
                    'موجودی تمام ترکیب‌های رنگ و سایز را وارد کنید.',
            ]);
        }

        return $result;
    }

    /**
     * آماده‌سازی اطلاعات محصول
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

            'compare_at_price' =>
                $data['compare_at_price'] ?? null,

            'image_path' => $imagePath,

            'image_alt' =>
                $data['image_alt'] ?? $data['name'],

            'badge' => $data['badge'] ?? null,

            'sizes' => $data['sizes'] ?? [],

            'colors' => $data['colors'] ?? [],

            // محصولات دارای موجودی مستقل فعلاً غیرفعال هستند
            'is_active' =>
                ! $data['uses_variant_inventory']
                && $request->boolean('is_active'),

            'is_featured' =>
                $request->boolean('is_featured'),

            'is_limited_collection' =>
                $request->boolean('is_limited_collection'),

            'sort_order' => $data['sort_order'] ?? 0,

            'sku' => $data['sku'] ?? null,

            'barcode' => $data['barcode'] ?? null,

            'track_inventory' =>
                $data['uses_variant_inventory']
                || $request->boolean('track_inventory'),

            'uses_variant_inventory' =>
                $data['uses_variant_inventory'],

            'weight_grams' =>
                $data['weight_grams'] ?? null,

            'meta_title' =>
                $data['meta_title'] ?? null,

            'meta_description' =>
                $data['meta_description'] ?? null,

            'published_at' =>
                $data['published_at'] ?? null,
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
            $base = 'product-' . Str::lower(
                Str::random(8)
            );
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
     * ذخیره تصاویر محصول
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
        if (! empty($paths)) {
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

        // انتخاب خودکار تصویر اصلی از گالری
        if (blank($product->image_path)) {
            $firstImage = $product->images()
                ->orderBy('id')
                ->first();

            if ($firstImage) {
                $product->images()->update([
                    'is_primary' => false,
                ]);

                $firstImage->update([
                    'is_primary' => true,
                ]);

                $product->update([
                    'image_path' => $firstImage->path,

                    'image_alt' =>
                        $firstImage->alt ?: $product->name,
                ]);
            }
        }
    }

    /**
     * اتصال سیستم انبار
     */
    private function syncInventory(
        Request $request,
        Product $product,
        array $data,
        bool $isNew
    ): void {
        if (! $product->track_inventory) {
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

        $allowBackorder = $request->boolean(
            'allow_backorder'
        );

        // محاسبه موجودی کل از روی ترکیب‌ها
        if ($product->uses_variant_inventory) {
            $quantity = $this->syncVariants(
                $product,
                $data['variants']
            );

            $allowBackorder = false;
        }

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
     * ذخیره موجودی مستقل هر ترکیب رنگ و سایز
     */
    private function syncVariants(
        Product $product,
        array $rows
    ): int {
        $current = $product->variants()
            ->lockForUpdate()
            ->get()
            ->keyBy(
                fn ($variant) => $this->variantKey(
                    (string) $variant->size,
                    (string) $variant->color
                )
            );

        // غیرفعال کردن ترکیب‌های حذف‌شده
        foreach ($current as $key => $variant) {
            if (! isset($rows[$key])) {
                if (
                    $variant->quantity > 0
                    || $variant->reserved_quantity > 0
                ) {
                    throw ValidationException::withMessages([
                        'variants' =>
                            'برای حذف یک ترکیب، ابتدا موجودی آن را به صفر برسانید.',
                    ]);
                }

                $variant->update([
                    'is_active' => false,
                ]);
            }
        }

        $total = 0;

        foreach ($rows as $key => $row) {
            $variant = $current->get($key);

            if (
                $variant
                && $row['quantity']
                    < $variant->reserved_quantity
            ) {
                throw ValidationException::withMessages([
                    'variants' =>
                        'موجودی یک ترکیب از تعداد رزروشده کمتر است.',
                ]);
            }

            if ($variant) {
                $variant->update(
                    $row + [
                        'is_active' => true,
                    ]
                );
            } else {
                $product->variants()->create(
                    $row + [
                        'reserved_quantity' => 0,
                        'is_active' => true,
                    ]
                );
            }

            $total += $row['quantity'];
        }

        return $total;
    }

    /**
     * حذف امن تصاویر
     */
    private function deleteManagedImages(
        array $paths
    ): void {
        foreach ($paths as $path) {
            if (
                is_string($path)
                && Str::startsWith(
                    $path,
                    'storage/products/'
                )
            ) {
                Storage::disk('public')->delete(
                    Str::after($path, 'storage/')
                );
            }
        }
    }
}
