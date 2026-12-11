<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $isAdminRoute = $request->routeIs('admin.*');
        $guard = $isAdminRoute ? 'admin' : 'customer';
        $user = Auth::guard($guard)->user();

        if ($user && ! $user->is_active) {
            Auth::guard($guard)->logout();

            $request->session()->regenerate();
            $request->session()->regenerateToken();

            $route = $isAdminRoute ? 'admin.login' : 'login';

            return redirect()->route($route)->withErrors([
                'mobile' => 'این حساب کاربری غیرفعال شده است.',
            ]);
        }

        return $next($request);
    }
}
