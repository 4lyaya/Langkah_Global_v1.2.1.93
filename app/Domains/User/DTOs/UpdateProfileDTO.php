<?php

declare(strict_types=1);

namespace App\Domains\User\DTOs;

final readonly class UpdateProfileDTO
{
    public function __construct(
        public string  $name,
        public string  $username,
        public string  $email,
        public string  $language,
        public ?string $phone       = null,
        public ?string $birthdate   = null,
        public ?string $bio         = null,
        public ?string $website     = null,
        public ?string $profilePhoto = null,
        public bool    $isPrivate   = false,
        public bool    $darkMode    = false,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            name:         $data['name'],
            username:     $data['username'],
            email:        $data['email'],
            language:     $data['language'] ?? 'en',
            phone:        $data['phone'] ?? null,
            birthdate:    $data['birthdate'] ?? null,
            bio:          $data['bio'] ?? null,
            website:      $data['website'] ?? null,
            profilePhoto: $data['profile_photo'] ?? null,
            isPrivate:    (bool) ($data['is_private'] ?? false),
            darkMode:     (bool) ($data['dark_mode'] ?? false),
        );
    }
}
