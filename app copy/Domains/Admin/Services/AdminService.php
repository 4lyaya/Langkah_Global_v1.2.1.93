<?php

namespace App\Domains\Admin\Services;

use App\Core\Contracts\AdminServiceInterface;
use App\Domains\User\Models\User;
use App\Domains\Admin\Models\Admin;
use App\Domains\Admin\Repositories\AdminRepository;
use App\Domains\Admin\Services\PermissionService;
use App\Domains\Admin\DataTransferObjects\AdminData;
use App\Core\Exceptions\AdminException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminService implements AdminServiceInterface
{
    private AdminRepository $adminRepository;
    private PermissionService $permissionService;

    public function __construct(
        AdminRepository $adminRepository,
        PermissionService $permissionService
    ) {
        $this->adminRepository = $adminRepository;
        $this->permissionService = $permissionService;
    }

    /**
     * Get all admins with filters
     */
    public function getAllAdmins(array $filters = []): LengthAwarePaginator
    {
        return $this->adminRepository->getAllAdmins($filters);
    }

    /**
     * Create new admin
     */
    public function createAdmin(array $data): User
    {
        // Validasi input
        $adminData = AdminData::fromArray($data);

        // Cek user exists dan belum jadi admin
        $user = User::find($adminData->userId);

        if (!$user) {
            throw new AdminException('User not found.', 404);
        }

        if ($user->isAdmin()) {
            throw new AdminException('User is already an admin.', 400);
        }

        // Set default permissions if not provided
        $permissions = $adminData->permissions ??
            $this->permissionService->getDefaultPermissions($adminData->role);

        // Validasi permissions
        if (!$this->permissionService->validatePermissions($permissions)) {
            throw new AdminException('Invalid permissions provided.', 400);
        }

        DB::beginTransaction();

        try {
            $admin = Admin::create([
                'user_id' => $user->id,
                'role' => $adminData->role,
                'permissions' => $permissions,
            ]);

            DB::commit();

            Log::info('Admin created', [
                'admin_id' => $admin->id,
                'user_id' => $user->id,
                'created_by' => auth()->id()
            ]);

            return $user->load('admin');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to create admin', [
                'error' => $e->getMessage(),
                'data' => $data
            ]);

            throw new AdminException('Failed to create admin: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update admin
     */
    public function updateAdmin(int $adminId, array $data): User
    {
        $admin = Admin::findOrFail($adminId);
        $adminData = AdminData::fromArray($data);

        // Cek jika mencoba modify super admin terakhir
        if (
            $admin->role === 'super_admin' &&
            $adminData->role !== 'super_admin' &&
            $this->adminRepository->getSuperAdminCount() <= 1
        ) {
            throw new AdminException('Cannot demote the only super admin.', 400);
        }

        // Validasi permissions
        $permissions = $adminData->permissions ?? $admin->permissions;

        if (!$this->permissionService->validatePermissions($permissions)) {
            throw new AdminException('Invalid permissions provided.', 400);
        }

        DB::beginTransaction();

        try {
            $admin->update([
                'role' => $adminData->role,
                'permissions' => $permissions,
            ]);

            DB::commit();

            Log::info('Admin updated', [
                'admin_id' => $admin->id,
                'updated_by' => auth()->id()
            ]);

            return $admin->user->load('admin');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to update admin', [
                'error' => $e->getMessage(),
                'admin_id' => $adminId
            ]);

            throw new AdminException('Failed to update admin: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Delete admin (soft delete)
     */
    public function deleteAdmin(int $adminId): bool
    {
        $admin = Admin::findOrFail($adminId);

        // Cek jika menghapus super admin terakhir
        if (
            $admin->role === 'super_admin' &&
            $this->adminRepository->getSuperAdminCount() <= 1
        ) {
            throw new AdminException('Cannot delete the only super admin.', 400);
        }

        // Cek jika menghapus diri sendiri
        if ($admin->user_id === auth()->id()) {
            throw new AdminException('You cannot delete your own admin account.', 400);
        }

        DB::beginTransaction();

        try {
            $admin->delete();

            DB::commit();

            Log::info('Admin deleted', [
                'admin_id' => $admin->id,
                'deleted_by' => auth()->id()
            ]);

            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to delete admin', [
                'error' => $e->getMessage(),
                'admin_id' => $adminId
            ]);

            throw new AdminException('Failed to delete admin: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Restore soft-deleted admin
     */
    public function restoreAdmin(int $adminId): bool
    {
        $admin = Admin::withTrashed()->findOrFail($adminId);

        DB::beginTransaction();

        try {
            $admin->restore();

            DB::commit();

            Log::info('Admin restored', [
                'admin_id' => $admin->id,
                'restored_by' => auth()->id()
            ]);

            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to restore admin', [
                'error' => $e->getMessage(),
                'admin_id' => $adminId
            ]);

            throw new AdminException('Failed to restore admin: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get admin statistics
     */
    public function getAdminStats(): array
    {
        return [
            'total_admins' => Admin::count(),
            'super_admins' => Admin::where('role', 'super_admin')->count(),
            'regular_admins' => Admin::where('role', 'admin')->count(),
            'recent_admins' => Admin::with('user')
                ->latest()
                ->take(5)
                ->get()
                ->map(fn($admin) => [
                    'id' => $admin->id,
                    'name' => $admin->user->name,
                    'role' => $admin->role,
                    'created_at' => $admin->created_at->format('Y-m-d H:i:s'),
                ]),
            'permission_stats' => $this->getPermissionStats(),
        ];
    }

    /**
     * Check if user has specific permission
     */
    public function hasPermission(User $user, string $permission): bool
    {
        return $this->permissionService->userHasPermission($user, $permission);
    }

    /**
     * Get permission statistics
     */
    private function getPermissionStats(): array
    {
        $permissions = $this->permissionService->getAvailablePermissions();
        $stats = [];

        foreach (array_keys($permissions) as $permission) {
            $stats[$permission] = Admin::whereJsonContains('permissions', $permission)->count();
        }

        return $stats;
    }
}
