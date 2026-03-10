<?php

declare(strict_types=1);

namespace App\Domains\Admin\Models;

use App\Core\Enums\PermissionEnum;
use App\Core\Enums\RoleEnum;
use App\Domains\User\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Admin extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['user_id', 'role', 'permissions'];

    protected $casts = [
        'permissions' => 'array',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
        'deleted_at'  => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getRole(): RoleEnum
    {
        return RoleEnum::from($this->role);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === RoleEnum::SuperAdmin->value;
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->isSuperAdmin()) return true;
        return in_array($permission, $this->permissions ?? [], true);
    }

    public function hasAnyPermission(array $permissions): bool
    {
        foreach ($permissions as $p) {
            if ($this->hasPermission($p)) return true;
        }
        return false;
    }

    public function hasAllPermissions(array $permissions): bool
    {
        foreach ($permissions as $p) {
            if (!$this->hasPermission($p)) return false;
        }
        return true;
    }

    public function getPermissionsLabelAttribute(): string
    {
        return collect($this->permissions ?? [])
            ->map(fn($p) => PermissionEnum::tryFrom($p)?->label() ?? $p)
            ->implode(', ');
    }

    public static function getAvailablePermissions(): array
    {
        return collect(PermissionEnum::cases())
            ->mapWithKeys(fn($p) => [$p->value => $p->label()])
            ->all();
    }

    public static function getDefaultPermissions(string $role): array
    {
        $roleEnum = RoleEnum::from($role);
        return array_map(fn($p) => $p->value, PermissionEnum::defaultFor($roleEnum));
    }

    public function scopeSuperAdmins($query) { return $query->where('role', RoleEnum::SuperAdmin->value); }
    public function scopeRegularAdmins($query) { return $query->where('role', RoleEnum::Admin->value); }
}
