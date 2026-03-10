<?php

declare(strict_types=1);

namespace App\Domains\Auth\DTOs;

final readonly class ForgotPasswordDTO
{
    public function __construct(
        public string $email,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(email: $data['email']);
    }
}
