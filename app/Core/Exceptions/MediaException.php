<?php

declare(strict_types=1);

namespace App\Core\Exceptions;

final class MediaException extends DomainException
{
    public static function uploadFailed(): self    { return new self('File upload failed. Please try again.', 500); }
    public static function invalidType(): self     { return new self('Invalid file type.', 400); }
    public static function tooLarge(): self        { return new self('File size exceeds the maximum allowed limit.', 400); }
    public static function notFound(): self        { return new self('Media file not found.', 404); }
    public static function deleteFailed(): self    { return new self('Failed to delete media file.', 500); }
}
