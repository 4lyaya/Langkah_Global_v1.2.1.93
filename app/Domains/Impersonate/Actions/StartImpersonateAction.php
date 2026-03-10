<?php

declare(strict_types=1);

namespace App\Domains\Impersonate\Actions;

use App\Core\Exceptions\ImpersonateException;
use App\Domains\Impersonate\DTOs\ImpersonateDTO;
use App\Domains\User\Models\User;
use Illuminate\Support\Facades\Auth;

final class StartImpersonateAction
{
    public function execute(User $impersonator, User $target): void
    {
        if ($impersonator->id === $target->id) {
            throw ImpersonateException::cannotImpersonateSelf();
        }

        if (ImpersonateDTO::fromSession() !== null) {
            throw ImpersonateException::alreadyImpersonating();
        }

        if (!$this->canImpersonate($impersonator, $target)) {
            throw ImpersonateException::noPermission();
        }

        // Store ONLY the ID — never permissions
        (new ImpersonateDTO($impersonator->id))->storeInSession();

        Auth::login($target);
        session()->regenerate();
    }

    private function canImpersonate(User $impersonator, User $target): bool
    {
        if ($impersonator->isSuperAdmin()) return true;

        return $impersonator->isAdmin()
            && !$target->isAdmin()
            && $impersonator->hasPermission('impersonate_users');
    }
}
