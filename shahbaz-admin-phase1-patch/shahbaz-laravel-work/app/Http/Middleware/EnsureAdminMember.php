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

        abort_unless($user && $user->isAdminMember(), 403, 'دسترسی به پنل مدیریت برای این حساب مجاز نیست.');

        return $next($request);
    }
}
