<?php

declare(strict_types=1);

namespace App\Domains\Admin\DTOs;

use App\Core\Enums\RoleEnum;

final readonly class CreateAdminDTO
{
    public function __construct(
        public int     $userId,
        public RoleEnum $role,
        public array   $permissions = [],
    ) {}

    public static function fromRequest(array $data): self
    {
        $role = RoleEnum::from($data['role']);
        return new self(
            userId:      (int) $data['user_id'],
            role:        $role,
            permissions: $data['permissions'] ?? [],
        );
    }
}
