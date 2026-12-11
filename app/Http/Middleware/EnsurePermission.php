<?php

namespace App\Http\Middleware;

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

        abort_unless(
            $admin && ($admin->isSuperAdmin() || $admin->hasPermission($permission)),
            403
        );

        return $next($request);
    }
}
