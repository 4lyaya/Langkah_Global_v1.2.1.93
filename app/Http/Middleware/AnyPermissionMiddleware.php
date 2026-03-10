<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class AnyPermissionMiddleware
{
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        if (!auth()->check()) return redirect()->route('login');

        $user = auth()->user();
        if ($user->isSuperAdmin()) return $next($request);

        if (!$user->isAdmin() || !$user->hasAnyPermission($permissions)) {
            abort(403, 'Insufficient permissions.');
        }

        return $next($request);
    }
}
