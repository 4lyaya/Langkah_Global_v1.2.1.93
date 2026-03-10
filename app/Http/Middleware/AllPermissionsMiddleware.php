<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class AllPermissionsMiddleware
{
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        if (!auth()->check()) return redirect()->route('login');

        $user = auth()->user();
        if ($user->isSuperAdmin()) return $next($request);

        if (!$user->isAdmin() || !$user->hasAllPermissions($permissions)) {
            abort(403, 'You do not have all required permissions.');
        }

        return $next($request);
    }
}
