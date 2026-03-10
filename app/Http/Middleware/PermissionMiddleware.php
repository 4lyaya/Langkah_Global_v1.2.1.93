<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class PermissionMiddleware
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        if (!auth()->check()) return redirect()->route('login');

        $user = auth()->user();

        // Super admin always passes
        if ($user->isSuperAdmin()) return $next($request);

        if (!$user->isAdmin() || !$user->hasPermission($permission)) {
            abort(403, "Permission '{$permission}' required.");
        }

        return $next($request);
    }
}
