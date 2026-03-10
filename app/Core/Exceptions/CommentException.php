<?php

declare(strict_types=1);

namespace App\Core\Exceptions;

final class CommentException extends DomainException
{
    public static function notFound(): self     { return new self('Comment not found.', 404); }
    public static function notAuthorized(): self { return new self('You are not authorized to perform this action on this comment.', 403); }
    public static function cannotReplyToReply(): self { return new self('You cannot reply to a reply.', 400); }
}
