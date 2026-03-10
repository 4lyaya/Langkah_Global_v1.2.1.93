<?php

declare(strict_types=1);

namespace App\Domains\Admin\DTOs;

use App\Core\Enums\RoleEnum;

final readonly class UpdateAdminDTO
{
    public function __construct(
        public RoleEnum $role,
        public array    $permissions = [],
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            role:        RoleEnum::from($data['role']),
            permissions: $data['permissions'] ?? [],
        );
    }
}
