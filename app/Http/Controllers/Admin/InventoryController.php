<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Services\Inventory\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class InventoryController extends Controller
{
    /**
     * نمایش فهرست محصولات انبار همراه با جست‌وجو و فیلتر
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],

            'stock' => [
                'nullable',
                'in:all,normal,low,out',
            ],

            'sort' => [
                'nullable',
                'in:newest,oldest,name,quantity_asc,quantity_desc',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | آمار کلی انبار
        |--------------------------------------------------------------------------
        */

        $trackedProducts = Product::query()
            ->where('track_inventory', true);

        $totalProducts = (clone $trackedProducts)->count();

        $outOfStockProducts = (clone $trackedProducts)
            ->where(function ($query) {
                $query
                    ->whereDoesntHave('inventory')
                    ->orWhereHas('inventory', function ($inventory) {
                        $inventory->whereColumn(
                            'quantity',
                            '<=',
                            'reserved_quantity'
                        );
                    });
            })
            ->count();

        $lowStockProducts = (clone $trackedProducts)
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
            })
            ->count();

        $todayMovements = InventoryMovement::query()
            ->whereDate('created_at', today())
            ->count();

        /*
        |--------------------------------------------------------------------------
        | ساخت کوئری فهرست محصولات
        |--------------------------------------------------------------------------
        */

        $query = Product::query()
            ->where('track_inventory', true)
            ->with([
                'category',
                'inventory',
            ]);

        /*
        |--------------------------------------------------------------------------
        | جست‌وجوی محصول
        |--------------------------------------------------------------------------
        */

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

        /*
        |--------------------------------------------------------------------------
        | فیلتر وضعیت موجودی
        |--------------------------------------------------------------------------
        */

        match ($filters['stock'] ?? 'all') {
            'normal' => $query
                ->whereHas('inventory', function ($inventory) {
                    $inventory
                        ->whereColumn(
                            'quantity',
                            '>',
                            'reserved_quantity'
                        )
                        ->whereRaw(
                            '(quantity - reserved_quantity) > low_stock_threshold'
                        );
                }),

            'low' => $query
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
                ->where(function ($builder) {
                    $builder
                        ->whereDoesntHave('inventory')
                        ->orWhereHas('inventory', function ($inventory) {
                            $inventory->whereColumn(
                                'quantity',
                                '<=',
                                'reserved_quantity'
                            );
                        });
                }),

            default => null,
        };

        /*
        |--------------------------------------------------------------------------
        | مرتب‌سازی فهرست
        |--------------------------------------------------------------------------
        */

        match ($filters['sort'] ?? 'newest') {
            'oldest' => $query->oldest(),

            'name' => $query->orderBy('name'),

            'quantity_asc' => $query->orderByRaw(
                '(SELECT COALESCE(quantity - reserved_quantity, 0)
                FROM inventories
                WHERE inventories.product_id = products.id
                LIMIT 1) ASC'
            ),

            'quantity_desc' => $query->orderByRaw(
                '(SELECT COALESCE(quantity - reserved_quantity, 0)
                FROM inventories
                WHERE inventories.product_id = products.id
                LIMIT 1) DESC'
            ),

            default => $query->latest(),
        };

        /*
        |--------------------------------------------------------------------------
        | ارسال اطلاعات به صفحه
        |--------------------------------------------------------------------------
        */

        return view('admin.inventory.index', [
            'products' => $query
                ->paginate(15)
                ->withQueryString(),

            'metrics' => [
                'total_products' => $totalProducts,
                'low_stock' => $lowStockProducts,
                'out_of_stock' => $outOfStockProducts,
                'today_movements' => $todayMovements,
            ],

            'filters' => $filters,
        ]);
    }

    /**
     * ثبت ورود کالا به انبار
     */
    public function receive(
        Request $request,
        Product $product,
        InventoryService $inventoryService
    ): RedirectResponse {
        $validated = $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:1000000',
            ],

            'note' => [
                'nullable',
                'string',
                'max:500',
            ],
        ], [
            'quantity.required' => 'تعداد کالای ورودی را وارد کنید.',
            'quantity.integer' => 'تعداد باید عدد صحیح باشد.',
            'quantity.min' => 'تعداد ورود باید حداقل یک عدد باشد.',
            'quantity.max' => 'تعداد واردشده بیش از حد مجاز است.',
            'note.max' => 'توضیحات نمی‌تواند بیشتر از ۵۰۰ کاراکتر باشد.',
        ]);

        abort_unless(
            $product->track_inventory,
            422,
            'مدیریت موجودی برای این محصول فعال نیست.'
        );

        $inventoryService->receive(
            $product,
            (int) $validated['quantity'],
            $request->user(),
            $validated['note'] ?? null
        );

        return $this->redirectToInventory($request)
            ->with('success', 'ورود کالا با موفقیت ثبت شد.');
    }

    /**
     * ثبت خروج کالا از انبار
     */
    public function issue(
        Request $request,
        Product $product,
        InventoryService $inventoryService
    ): RedirectResponse {
        $validated = $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:1000000',
            ],

            'note' => [
                'nullable',
                'string',
                'max:500',
            ],
        ], [
            'quantity.required' => 'تعداد کالای خروجی را وارد کنید.',
            'quantity.integer' => 'تعداد باید عدد صحیح باشد.',
            'quantity.min' => 'تعداد خروج باید حداقل یک عدد باشد.',
            'quantity.max' => 'تعداد واردشده بیش از حد مجاز است.',
            'note.max' => 'توضیحات نمی‌تواند بیشتر از ۵۰۰ کاراکتر باشد.',
        ]);

        abort_unless(
            $product->track_inventory,
            422,
            'مدیریت موجودی برای این محصول فعال نیست.'
        );

        $inventoryService->issue(
            $product,
            (int) $validated['quantity'],
            $request->user(),
            $validated['note'] ?? null
        );

        return $this->redirectToInventory($request)
            ->with('success', 'خروج کالا با موفقیت ثبت شد.');
    }

    /**
     * بازگشت به فهرست انبار با حفظ فیلترهای فعال
     */
    private function redirectToInventory(Request $request): RedirectResponse
    {
        return redirect()->route(
            'admin.inventory.index',
            $request->only([
                'q',
                'stock',
                'sort',
                'page',
            ])
        );
    }
}
