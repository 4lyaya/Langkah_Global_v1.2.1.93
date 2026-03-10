<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Domains\Impersonate\DTOs\ImpersonateDTO;
use App\Domains\User\Models\User;
use Closure;
use Illuminate\Http\Request;

final class ImpersonateMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $dto = ImpersonateDTO::fromSession();

        if ($dto !== null) {
            $original = User::find($dto->impersonatorId);
            view()->share('isImpersonating', true);
            view()->share('impersonatorName', $original?->name ?? 'Admin');
            view()->share('impersonatorId', $dto->impersonatorId);
        } else {
            view()->share('isImpersonating', false);
            view()->share('impersonatorName', null);
            view()->share('impersonatorId', null);
        }

        return $next($request);
    }
}
