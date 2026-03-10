<?php

declare(strict_types=1);

namespace App\Domains\User\Models;

use App\Core\Traits\HasTimestamps;
use App\Domains\Admin\Models\Admin;
use App\Domains\Comment\Models\Comment;
use App\Domains\Notification\Models\Notification;
use App\Domains\Post\Models\Post;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, HasTimestamps;

    protected $fillable = [
        'name', 'username', 'email', 'phone', 'password',
        'birthdate', 'profile_photo', 'bio', 'website',
        'language', 'is_private', 'dark_mode',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'birthdate'         => 'date',
        'is_private'        => 'boolean',
        'dark_mode'         => 'boolean',
    ];

    /* ------------------------------------------------------------------ */
    /*  Relationships                                                       */
    /* ------------------------------------------------------------------ */

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function customNotifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function admin(): HasOne
    {
        return $this->hasOne(Admin::class);
    }

    public function adminWithTrashed(): HasOne
    {
        return $this->hasOne(Admin::class)->withTrashed();
    }

    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'follows', 'following_id', 'follower_id')
            ->withTimestamps();
    }

    public function following(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'following_id')
            ->withTimestamps();
    }

    /* ------------------------------------------------------------------ */
    /*  Admin / Permission Helpers                                          */
    /* ------------------------------------------------------------------ */

    public function isAdmin(): bool
    {
        return $this->admin()->exists();
    }

    public function isSuperAdmin(): bool
    {
        return $this->admin?->role === 'super_admin';
    }

    public function hasPermission(string $permission): bool
    {
        if (!$this->isAdmin()) return false;
        return $this->admin->hasPermission($permission);
    }

    public function hasAnyPermission(array $permissions): bool
    {
        if (!$this->isAdmin()) return false;
        return $this->admin->hasAnyPermission($permissions);
    }

    public function hasAllPermissions(array $permissions): bool
    {
        if (!$this->isAdmin()) return false;
        return $this->admin->hasAllPermissions($permissions);
    }

    /* ------------------------------------------------------------------ */
    /*  Social Helpers                                                      */
    /* ------------------------------------------------------------------ */

    public function isFollowing(User $user): bool
    {
        return $this->following()->where('following_id', $user->id)->exists();
    }

    public function isFollowedBy(User $user): bool
    {
        return $this->followers()->where('follower_id', $user->id)->exists();
    }

    public function canViewProfile(User $viewer): bool
    {
        if (!$this->is_private) return true;
        return $this->id === $viewer->id
            || $this->followers()->where('follower_id', $viewer->id)->exists();
    }

    /* ------------------------------------------------------------------ */
    /*  Accessors                                                           */
    /* ------------------------------------------------------------------ */

    public function getProfilePhotoUrlAttribute(): string
    {
        return $this->profile_photo
            ? asset('storage/' . $this->profile_photo)
            : asset('images/default-avatar.png');
    }

    public function getPermissionsAttribute(): array
    {
        return $this->admin?->permissions ?? [];
    }

    public function unreadNotificationsCount(): int
    {
        return $this->customNotifications()->whereNull('read_at')->count();
    }

    /* ------------------------------------------------------------------ */
    /*  Scopes                                                              */
    /* ------------------------------------------------------------------ */

    public function scopeAdmins($query)
    {
        return $query->whereHas('admin');
    }

    public function scopeSuperAdmins($query)
    {
        return $query->whereHas('admin', fn($q) => $q->where('role', 'super_admin'));
    }
}
