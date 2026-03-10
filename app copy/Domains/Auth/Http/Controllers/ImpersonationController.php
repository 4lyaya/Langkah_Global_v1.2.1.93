<?php

namespace App\Domains\Auth\Http\Controllers;

use App\Domains\Auth\Services\ImpersonationService;
use App\Domains\User\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Core\Exceptions\ImpersonationException;

class ImpersonationController extends Controller
{
    private ImpersonationService $impersonationService;

    public function __construct(ImpersonationService $impersonationService)
    {
        $this->impersonationService = $impersonationService;
    }

    /**
     * Start impersonating a user
     */
    public function impersonate(User $user)
    {
        try {
            $this->impersonationService->startImpersonating(
                auth()->user(),
                $user
            );

            return redirect()->route('timeline')
                ->with('success', "You are now impersonating {$user->name} (@{$user->username})");
        } catch (ImpersonationException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Stop impersonating and return to original user
     */
    public function stopImpersonating()
    {
        try {
            $originalUserData = $this->impersonationService->getOriginalUserData();
            $this->impersonationService->stopImpersonating();

            return redirect()->route('admin.dashboard')
                ->with('success', "Welcome back, {$originalUserData['name']}! Impersonation stopped.");
        } catch (ImpersonationException $e) {
            return redirect()->route('login')
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Get impersonation status
     */
    public function status()
    {
        return response()->json(
            $this->impersonationService->getImpersonationStatus()
        );
    }
}
