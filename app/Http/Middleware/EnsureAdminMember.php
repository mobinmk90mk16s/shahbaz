<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminMember
{
    public function handle(Request $request, Closure $next): Response
    {
        $admin = $request->user('admin');

        if (
            ! $admin instanceof Admin ||
            ! $admin->is_active ||
            ! $admin->isAdminMember()
        ) {
            abort(403, 'شما اجازه دسترسی به پنل مدیریت را ندارید.');
        }

        return $next($request);
    }
}
