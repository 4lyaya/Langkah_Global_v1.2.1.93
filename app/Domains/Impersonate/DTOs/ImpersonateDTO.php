<?php

declare(strict_types=1);

namespace App\Domains\Impersonate\DTOs;

final readonly class ImpersonateDTO
{
    private const SESSION_KEY = 'impersonator_id';

    public function __construct(
        public int $impersonatorId,
    ) {}

    public function storeInSession(): void
    {
        session()->put(self::SESSION_KEY, $this->impersonatorId);
    }

    public static function fromSession(): ?self
    {
        $id = session()->get(self::SESSION_KEY);
        return $id ? new self((int) $id) : null;
    }

    public static function clearSession(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public static function sessionKey(): string
    {
        return self::SESSION_KEY;
    }
}
