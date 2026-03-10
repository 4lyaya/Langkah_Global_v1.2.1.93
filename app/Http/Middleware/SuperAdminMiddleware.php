<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class SuperAdminMiddleware
{
    /**
     * "Grant All" — Super Admins bypass all permission checks in this group.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->isSuperAdmin()) {
            abort(403, 'Super Admin privileges required.');
        }
        return $next($request);
    }
}
