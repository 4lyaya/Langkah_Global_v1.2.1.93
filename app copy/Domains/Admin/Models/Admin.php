<?php

namespace App\Domains\Admin\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Domains\User\Models\User;

class Admin extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'admins';

    protected $fillable = [
        'user_id',
        'role',
        'permissions'
    ];

    protected $casts = [
        'permissions' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Define available permissions
    public const PERMISSIONS = [
        'manage_posts' => 'Manage Posts',
        'manage_comments' => 'Manage Comments',
        'manage_users' => 'Manage Users',
        'manage_admins' => 'Manage Admins',
        'manage_settings' => 'Manage Settings',
        'view_analytics' => 'View Analytics',
        'impersonate_users' => 'Impersonate Users',
        'manage_reports' => 'Manage Reports',
        'manage_categories' => 'Manage Categories',
        'manage_tags' => 'Manage Tags',
    ];

    // Default permissions for each role
    public const DEFAULT_PERMISSIONS = [
        'admin' => [
            'manage_posts',
            'manage_comments',
            'view_analytics',
            'manage_reports',
        ],
        'super_admin' => [
            'manage_posts',
            'manage_comments',
            'manage_users',
            'manage_admins',
            'manage_settings',
            'view_analytics',
            'impersonate_users',
            'manage_reports',
            'manage_categories',
            'manage_tags',
        ]
    ];

    // Role constants
    public const ROLE_ADMIN = 'admin';
    public const ROLE_SUPER_ADMIN = 'super_admin';

    public const ROLES = [
        self::ROLE_ADMIN => 'Admin',
        self::ROLE_SUPER_ADMIN => 'Super Admin',
    ];

    /**
     * Get the user that owns the admin
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if super admin
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    /**
     * Check if regular admin
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Check if has specific permission
     */
    public function hasPermission(string $permission): bool
    {
        // Super admin has all permissions
        if ($this->isSuperAdmin()) {
            return true;
        }

        $permissions = $this->permissions ?? [];

        return in_array($permission, $permissions);
    }

    /**
     * Check if has any of the given permissions
     */
    public function hasAnyPermission(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if has all of the given permissions
     */
    public function hasAllPermissions(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if (!$this->hasPermission($permission)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get permissions with labels
     */
    public function getPermissionsListAttribute(): array
    {
        $permissions = $this->permissions ?? [];
        $list = [];

        foreach ($permissions as $permission) {
            if (isset(self::PERMISSIONS[$permission])) {
                $list[$permission] = self::PERMISSIONS[$permission];
            }
        }

        return $list;
    }

    /**
     * Get permission labels as string
     */
    public function getPermissionsLabelAttribute(): string
    {
        return implode(', ', array_values($this->permissions_list));
    }

    /**
     * Get role label
     */
    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }

    /**
     * Get available permissions
     */
    public static function getAvailablePermissions(): array
    {
        return self::PERMISSIONS;
    }

    /**
     * Get default permissions for role
     */
    public static function getDefaultPermissions(string $role): array
    {
        return self::DEFAULT_PERMISSIONS[$role] ?? [];
    }

    /**
     * Scope by role
     */
    public function scopeByRole($query, string $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Scope by permission
     */
    public function scopeWithPermission($query, string $permission)
    {
        return $query->whereJsonContains('permissions', $permission);
    }

    /**
     * Scope super admins
     */
    public function scopeSuperAdmins($query)
    {
        return $query->where('role', self::ROLE_SUPER_ADMIN);
    }

    /**
     * Scope regular admins
     */
    public function scopeRegularAdmins($query)
    {
        return $query->where('role', self::ROLE_ADMIN);
    }
}
