<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Admins signed in with a temporary password must choose their own before using the admin. */
class EnsurePasswordChanged
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->must_change_password && ! $request->routeIs('admin.password.change', 'admin.password.update', 'admin.logout')) {
            return redirect()->route('admin.password.change');
        }

        return $next($request);
    }
}
