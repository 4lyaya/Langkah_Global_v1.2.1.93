<?php

declare(strict_types=1);

namespace App\Domains\Auth\DTOs;

final readonly class LoginDTO
{
    public function __construct(
        public string $login,
        public string $password,
        public bool   $remember = false,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            login:    trim($data['login']),
            password: $data['password'],
            remember: (bool) ($data['remember'] ?? false),
        );
    }

    /**
     * Determines whether login field is email, phone, or username.
     */
    public function getField(): string
    {
        if (filter_var($this->login, FILTER_VALIDATE_EMAIL)) return 'email';
        if (preg_match('/^[0-9+\-\s()]{7,20}$/', $this->login)) return 'phone';
        return 'username';
    }

    public function toCredentials(): array
    {
        return [$this->getField() => $this->login, 'password' => $this->password];
    }
}
