<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePermission
{
    public function handle(
        Request $request,
        Closure $next,
        string $permission
    ): Response {
        $admin = $request->user('admin');

        if (
            $admin instanceof Admin
            && $admin->is_active
            && $admin->isAdminMember()
            && $admin->hasPermission($permission)
        ) {
            return $next($request);
        }

        if ($admin instanceof Admin && $admin->is_active) {
            if ($request->routeIs('admin.dashboard')) {
                if ($admin->hasPermission('catalog.manage')) {
                    return redirect()->route('admin.products.index');
                }

                if ($admin->hasPermission('orders.view')) {
                    return redirect()->route('admin.orders.index');
                }

                if ($admin->hasPermission('inventory.manage')) {
                    return redirect()->route('admin.inventory.index');
                }
            }
        }

        abort(403);
    }
}