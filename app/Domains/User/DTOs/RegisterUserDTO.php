<?php

declare(strict_types=1);

namespace App\Domains\User\DTOs;

final readonly class RegisterUserDTO
{
    public function __construct(
        public string  $name,
        public string  $username,
        public string  $email,
        public string  $password,
        public ?string $phone     = null,
        public ?string $birthdate = null,
        public ?string $profilePhoto = null,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            name:         $data['name'],
            username:     $data['username'],
            email:        $data['email'],
            password:     $data['password'],
            phone:        $data['phone'] ?? null,
            birthdate:    $data['birthdate'] ?? null,
            profilePhoto: $data['profile_photo'] ?? null,
        );
    }
}
