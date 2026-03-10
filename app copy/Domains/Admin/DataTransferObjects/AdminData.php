<?php

namespace App\Domains\Admin\DataTransferObjects;

use Spatie\LaravelData\Data;

class AdminData extends Data
{
    public function __construct(
        public readonly ?int $id,
        public readonly int $userId,
        public readonly string $role,
        public readonly array $permissions = [],
        public readonly ?string $createdAt = null,
        public readonly ?string $updatedAt = null,
    ) {}

    /**
     * Create from array
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            userId: $data['user_id'],
            role: $data['role'],
            permissions: $data['permissions'] ?? [],
            createdAt: $data['created_at'] ?? null,
            updatedAt: $data['updated_at'] ?? null,
        );
    }

    /**
     * Create from model
     */
    public static function fromModel(Admin $admin): self
    {
        return new self(
            id: $admin->id,
            userId: $admin->user_id,
            role: $admin->role,
            permissions: $admin->permissions ?? [],
            createdAt: $admin->created_at?->toDateTimeString(),
            updatedAt: $admin->updated_at?->toDateTimeString(),
        );
    }

    /**
     * Get validation rules
     */
    public static function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:users,id'],
            'role' => ['required', 'in:admin,super_admin'],
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['in:' . implode(',', array_keys(Admin::PERMISSIONS))],
        ];
    }
}
