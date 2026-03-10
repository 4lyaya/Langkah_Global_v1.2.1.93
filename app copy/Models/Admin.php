<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Admin extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'role',
        'permissions'
    ];

    protected $casts = [
        'permissions' => 'array'
    ];

    // Define available permissions
    const PERMISSIONS = [
        'manage_posts' => 'Manage Posts',
        'manage_comments' => 'Manage Comments',
        'manage_users' => 'Manage Users',
        'manage_admins' => 'Manage Admins',
        'manage_settings' => 'Manage Settings',
        'view_analytics' => 'View Analytics',
        'impersonate_users' => 'Impersonate Users'
    ];

    // Default permissions for each role
    const DEFAULT_PERMISSIONS = [
        'admin' => ['manage_posts', 'manage_comments', 'view_analytics'],
        'super_admin' => ['manage_posts', 'manage_comments', 'manage_users', 'manage_admins', 'manage_settings', 'view_analytics', 'impersonate_users']
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isSuperAdmin()
    {
        return $this->role === 'super_admin';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function hasPermission($permission)
    {
        // Super admin has all permissions
        if ($this->isSuperAdmin()) {
            return true;
        }

        $permissions = is_array($this->permissions)
            ? $this->permissions
            : json_decode($this->permissions, true);

        return in_array($permission, $permissions ?? []);
    }

    public function hasAnyPermission(array $permissions)
    {
        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }
        return false;
    }

    public function hasAllPermissions(array $permissions)
    {
        foreach ($permissions as $permission) {
            if (!$this->hasPermission($permission)) {
                return false;
            }
        }
        return true;
    }

    public function getPermissionsListAttribute()
    {
        $permissions = is_array($this->permissions)
            ? $this->permissions
            : json_decode($this->permissions, true);

        $permissionLabels = [];
        foreach ($permissions ?? [] as $permission) {
            if (array_key_exists($permission, self::PERMISSIONS)) {
                $permissionLabels[] = self::PERMISSIONS[$permission];
            }
        }

        return $permissionLabels;
    }

    public static function getAvailablePermissions()
    {
        return self::PERMISSIONS;
    }

    public static function getDefaultPermissions($role)
    {
        return self::DEFAULT_PERMISSIONS[$role] ?? [];
    }
}
