<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // التأكد إن المستخدم مسجل دخول
        if (! $request->user()) {
            return redirect()->route('login');
        }

        if (! $request->user()->is_active) {
            auth()->logout();

            return redirect()->route('login')->withErrors([
                'email' => 'هذا الحساب غير مفعل. تواصل مع مدير النظام.',
            ]);
        }

        // التأكد من صلاحية المستخدم
        if (! in_array($request->user()->role, $roles)) {
            abort(403, 'You are not authorized to access this page.');
        }

        return $next($request);

    }
}
