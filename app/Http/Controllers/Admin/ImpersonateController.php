<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Core\Exceptions\ImpersonateException;
use App\Domains\Impersonate\Services\ImpersonateService;
use App\Domains\User\Models\User;
use App\Http\Controllers\Controller;

final class ImpersonateController extends Controller
{
    public function __construct(
        private readonly ImpersonateService $impersonate,
    ) {}

    public function start(User $user)
    {
        try {
            $this->impersonate->start(auth()->user(), $user);
            return redirect()->route('timeline')
                ->with('success', "Now impersonating {$user->name} (@{$user->username})");
        } catch (ImpersonateException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Stop impersonation — never returns 403.
     * Permissions restored fresh from DB via Auth::login().
     */
    public function stop()
    {
        try {
            $name = $this->impersonate->getOriginalUser()?->name ?? 'Admin';
            $this->impersonate->stop();
            return redirect()->route('admin.dashboard')
                ->with('success', "Welcome back, {$name}! Impersonation stopped.");
        } catch (ImpersonateException $e) {
            return redirect()->route('login')->with('error', $e->getMessage());
        }
    }
}
