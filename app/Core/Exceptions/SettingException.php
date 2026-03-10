<?php

declare(strict_types=1);

namespace App\Core\Exceptions;

final class SettingException extends DomainException
{
    public static function notFound(string $key): self  { return new self("Setting '{$key}' not found.", 404); }
    public static function readOnly(string $key): self  { return new self("Setting '{$key}' is read-only.", 400); }
    public static function invalidValue(): self         { return new self('Invalid setting value provided.', 400); }
}
