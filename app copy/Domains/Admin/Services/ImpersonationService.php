<?php

namespace App\Domains\Auth\Services;

use App\Core\Contracts\ImpersonationServiceInterface;
use App\Domains\User\Models\User;
use App\Domains\Admin\Services\PermissionService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Core\Exceptions\ImpersonationException;

class ImpersonationService implements ImpersonationServiceInterface
{
    private const IMPERSONATOR_ID_KEY = 'impersonator_id';
    private const IMPERSONATOR_PERMISSIONS_KEY = 'impersonator_permissions';
    private const IMPERSONATOR_USER_KEY = 'impersonator_user';

    private PermissionService $permissionService;

    public function __construct(PermissionService $permissionService)
    {
        $this->permissionService = $permissionService;
    }

    /**
     * Start impersonating a user
     */
    public function startImpersonating(User $impersonator, User $targetUser): bool
    {
        // Validasi permission
        if (!$this->hasPermissionToImpersonate($impersonator, $targetUser)) {
            throw new ImpersonationException(
                'You do not have permission to impersonate this user.',
                403
            );
        }

        // Cek jika sedang impersonate
        if ($this->isImpersonating()) {
            throw new ImpersonationException(
                'Already impersonating a user. Please stop current impersonation first.',
                400
            );
        }

        // Cek jika mencoba impersonate diri sendiri
        if ($impersonator->id === $targetUser->id) {
            throw new ImpersonationException(
                'You cannot impersonate yourself.',
                400
            );
        }

        // Simpan data original
        Session::put(self::IMPERSONATOR_ID_KEY, $impersonator->id);
        Session::put(self::IMPERSONATOR_USER_KEY, [
            'id' => $impersonator->id,
            'name' => $impersonator->name,
            'email' => $impersonator->email,
            'username' => $impersonator->username,
            'permissions' => $impersonator->permissions,
            'is_admin' => $impersonator->isAdmin(),
            'is_super_admin' => $impersonator->isSuperAdmin(),
        ]);

        if ($impersonator->isAdmin()) {
            Session::put(self::IMPERSONATOR_PERMISSIONS_KEY, $impersonator->permissions);
        }

        // Login sebagai target
        Auth::login($targetUser);

        // Dispatch event
        event(new \App\Domains\Auth\Events\UserImpersonated($impersonator, $targetUser));

        return true;
    }

    /**
     * Stop impersonating and return to original user
     */
    public function stopImpersonating(): bool
    {
        if (!$this->isImpersonating()) {
            throw new ImpersonationException('Not currently impersonating any user.', 400);
        }

        // Ambil data original dari session
        $originalUserId = Session::pull(self::IMPERSONATOR_ID_KEY);
        $originalUserData = Session::pull(self::IMPERSONATOR_USER_KEY);
        Session::pull(self::IMPERSONATOR_PERMISSIONS_KEY);

        if (!$originalUserId) {
            throw new ImpersonationException('Original user data not found.', 500);
        }

        // Cari user original
        $originalUser = User::find($originalUserId);

        if (!$originalUser) {
            // Jika user original tidak ditemukan (mungkin sudah dihapus)
            Auth::logout();
            throw new ImpersonationException('Original user account not found.', 500);
        }

        // Login kembali sebagai original
        Auth::login($originalUser);

        // Dispatch event
        event(new \App\Domains\Auth\Events\UserImpersonationStopped($originalUser));

        return true;
    }

    /**
     * Check if currently impersonating
     */
    public function isImpersonating(): bool
    {
        return Session::has(self::IMPERSONATOR_ID_KEY) &&
            Session::has(self::IMPERSONATOR_USER_KEY);
    }

    /**
     * Get original user data
     */
    public function getOriginalUser(): ?User
    {
        if (!$this->isImpersonating()) {
            return null;
        }

        $originalUserId = Session::get(self::IMPERSONATOR_ID_KEY);

        return $originalUserId ? User::find($originalUserId) : null;
    }

    /**
     * Get original user data as array (without database query)
     */
    public function getOriginalUserData(): ?array
    {
        return Session::get(self::IMPERSONATOR_USER_KEY);
    }

    /**
     * Get currently impersonated user
     */
    public function getImpersonatedUser(): ?User
    {
        return $this->isImpersonating() ? Auth::user() : null;
    }

    /**
     * Check if user has permission to impersonate target
     */
    public function hasPermissionToImpersonate(User $user, User $targetUser): bool
    {
        // Super admin bisa impersonate siapa saja
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Admin bisa impersonate user biasa, tapi tidak admin lain
        if ($user->isAdmin() && !$targetUser->isAdmin()) {
            return $this->permissionService->userHasPermission($user, 'impersonate_users');
        }

        return false;
    }

    /**
     * Get impersonation status for view
     */
    public function getImpersonationStatus(): array
    {
        if (!$this->isImpersonating()) {
            return [
                'is_impersonating' => false,
            ];
        }

        return [
            'is_impersonating' => true,
            'original_user' => $this->getOriginalUserData(),
            'current_user' => Auth::user(),
        ];
    }
}
