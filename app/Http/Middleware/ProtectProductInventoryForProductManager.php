<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use App\Models\Product;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProtectProductInventoryForProductManager
{
    public function handle(Request $request, Closure $next): Response
    {
        $admin = $request->user('admin');

        if (! $admin instanceof Admin || ! $admin->isProductManager()) {
            return $next($request);
        }

        if ($request->routeIs('admin.products.store')) {
            $request->merge([
                'track_inventory' => false,
                'inventory_quantity' => 0,
                'low_stock_threshold' => 0,
                'allow_backorder' => false,
            ]);

            return $next($request);
        }

        if ($request->routeIs('admin.products.update')) {
            $product = $request->route('product');

            abort_unless($product instanceof Product, 404);

            if (! $product->track_inventory) {
                $request->merge([
                    'track_inventory' => false,
                    'inventory_quantity' => 0,
                    'low_stock_threshold' => 0,
                    'allow_backorder' => false,
                ]);

                return $next($request);
            }

            $inventory = $product->inventory;

            abort_unless(
                $inventory,
                403,
                'برای اصلاح این محصول، ابتدا وضعیت موجودی را به مدیر مجاز اطلاع دهید.'
            );

            $request->merge([
                'track_inventory' => true,
                'inventory_quantity' => (int) $inventory->quantity,
                'low_stock_threshold' => (int) $inventory->low_stock_threshold,
                'allow_backorder' => (bool) $inventory->allow_backorder,
            ]);
        }

        return $next($request);
    }
}