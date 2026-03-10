<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    public function handle(Request $request, Closure $next, $permission): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if (!$user->isAdmin() || !$user->hasPermission($permission)) {
            abort(403, "Unauthorized access. Permission '{$permission}' required.");
        }

        return $next($request);
    }
}

class AnyPermissionMiddleware
{
    public function handle(Request $request, Closure $next, ...$permissions): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if (!$user->isAdmin() || !$user->hasAnyPermission($permissions)) {
            $permissionList = implode(', ', $permissions);
            abort(403, "Unauthorized access. Any of these permissions required: {$permissionList}");
        }

        return $next($request);
    }
}

class AllPermissionsMiddleware
{
    public function handle(Request $request, Closure $next, ...$permissions): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if (!$user->isAdmin() || !$user->hasAllPermissions($permissions)) {
            $permissionList = implode(', ', $permissions);
            abort(403, "Unauthorized access. All these permissions required: {$permissionList}");
        }

        return $next($request);
    }
}
