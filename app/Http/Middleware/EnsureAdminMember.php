<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminMember
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->is_active || ! $user->isAdminMember()) {
            abort(403, 'شما اجازه دسترسی به پنل مدیریت را ندارید.');
        }

        return $next($request);
    }
}
