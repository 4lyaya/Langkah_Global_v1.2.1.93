<?php

declare(strict_types=1);

namespace App\Core\Exceptions;

final class PostException extends DomainException
{
    public static function notFound(): self       { return new self('Post not found.', 404); }
    public static function notAuthorized(): self  { return new self('You are not authorized to perform this action.', 403); }
    public static function alreadyLiked(): self   { return new self('You have already liked this post.', 400); }
    public static function notLiked(): self       { return new self('You have not liked this post.', 400); }
}
