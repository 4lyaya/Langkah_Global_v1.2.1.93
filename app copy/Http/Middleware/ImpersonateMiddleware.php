<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ImpersonateMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (session()->has('impersonator_id')) {
            // Misalnya kamu mau tampilkan banner bahwa sedang impersonate
            view()->share('isImpersonating', true);
        }

        return $next($request);
    }
}
