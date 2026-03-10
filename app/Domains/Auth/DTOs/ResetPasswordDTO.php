<?php

declare(strict_types=1);

namespace App\Domains\Auth\DTOs;

final readonly class ResetPasswordDTO
{
    public function __construct(
        public string $token,
        public string $email,
        public string $password,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            token:    $data['token'],
            email:    $data['email'],
            password: $data['password'],
        );
    }
}
