<?php

declare(strict_types=1);

namespace App\Domains\Impersonate\Actions;

use App\Core\Exceptions\ImpersonateException;
use App\Domains\Impersonate\DTOs\ImpersonateDTO;
use App\Domains\User\Models\User;
use Illuminate\Support\Facades\Auth;

final class StopImpersonateAction
{
    /**
     * Stops impersonation and returns the restored admin User.
     * FIX: session cleared BEFORE login so no stale data exists.
     * Permissions load fresh from DB — zero risk of 403.
     */
    public function execute(): User
    {
        $dto = ImpersonateDTO::fromSession();

        if ($dto === null) throw ImpersonateException::notImpersonating();

        $impersonator = User::find($dto->impersonatorId);

        // Clear session FIRST, then login
        ImpersonateDTO::clearSession();
        session()->regenerate();

        if (!$impersonator) {
            Auth::logout();
            throw ImpersonateException::originalUserNotFound();
        }

        Auth::login($impersonator);

        return $impersonator;
    }
}
