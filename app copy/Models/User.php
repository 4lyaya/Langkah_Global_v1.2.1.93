<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'username',
        'email',
        'phone',
        'password',
        'birthdate',
        'profile_photo',
        'bio',
        'website',
        'language',
        'is_private',
        'dark_mode'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'birthdate' => 'date',
        'is_private' => 'boolean',
        'dark_mode' => 'boolean'
    ];

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function followers()
    {
        return $this->belongsToMany(User::class, 'follows', 'following_id', 'follower_id')
            ->withTimestamps();
    }

    public function following()
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'following_id')
            ->withTimestamps();
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function admin()
    {
        return $this->hasOne(Admin::class);
    }

    public function adminWithTrashed()
    {
        return $this->hasOne(Admin::class)->withTrashed();
    }

    public function wasAdmin()
    {
        return $this->adminWithTrashed()->exists();
    }

    public function isAdmin()
    {
        return $this->admin()->exists();
    }

    public function isSuperAdmin()
    {
        return $this->admin && $this->admin->role === 'super_admin';
    }

    /**
     * Check if user has specific permission
     */
    public function hasPermission($permission)
    {
        if (!$this->isAdmin()) {
            return false;
        }

        return $this->admin->hasPermission($permission);
    }

    /**
     * Check if user has any of the given permissions
     */
    public function hasAnyPermission(array $permissions)
    {
        if (!$this->isAdmin()) {
            return false;
        }

        return $this->admin->hasAnyPermission($permissions);
    }

    /**
     * Check if user has all of the given permissions
     */
    public function hasAllPermissions(array $permissions)
    {
        if (!$this->isAdmin()) {
            return false;
        }

        return $this->admin->hasAllPermissions($permissions);
    }

    /**
     * Get user's permissions list
     */
    public function getPermissionsAttribute()
    {
        if (!$this->isAdmin()) {
            return [];
        }

        return $this->admin->permissions ?? [];
    }

    /**
     * Get user's permissions with labels
     */
    public function getPermissionsListAttribute()
    {
        if (!$this->isAdmin()) {
            return [];
        }

        return $this->admin->permissions_list ?? [];
    }

    public function follows(User $user)
    {
        return $this->following()->where('following_id', $user->id)->exists();
    }

    public function canViewProfile(User $viewer)
    {
        if (!$this->is_private) {
            return true;
        }

        return $this->followers()->where('follower_id', $viewer->id)->exists() || $this->id === $viewer->id;
    }

    public function getProfilePhotoUrlAttribute(): string
    {
        return $this->profile_photo
            ? asset('storage/' . $this->profile_photo)
            : asset('images/default-avatar.png');
    }

    public function unreadNotifications()
    {
        return $this->notifications()->whereNull('read_at');
    }

    public function unreadNotificationsCount()
    {
        return $this->unreadNotifications()->count();
    }

    public function isFollowing(User $user): bool
    {
        return $this->following()->where('following_id', $user->id)->exists();
    }

    public function isFollowedBy(User $user): bool
    {
        return $this->followers()->where('follower_id', $user->id)->exists();
    }

    /**
     * Scope for users who are admins
     */
    public function scopeAdmins($query)
    {
        return $query->whereHas('admin');
    }

    /**
     * Scope for users who are super admins
     */
    public function scopeSuperAdmins($query)
    {
        return $query->whereHas('admin', function ($q) {
            $q->where('role', 'super_admin');
        });
    }

    /**
     * Scope for users with specific permission
     */
    public function scopeWithPermission($query, $permission)
    {
        return $query->whereHas('admin', function ($q) use ($permission) {
            $q->whereJsonContains('permissions', $permission);
        });
    }
}
