<?php

declare(strict_types=1);

namespace App\Core\Enums;

enum NotificationTypeEnum: string
{
    case PostLike      = 'post_like';
    case NewComment    = 'new_comment';
    case CommentReply  = 'comment_reply';
    case NewFollower   = 'new_follower';
    case NewPost       = 'new_post';
    case CommentLike   = 'comment_like';
    case Mention       = 'mention';
    case SystemMessage = 'system_message';

    public function label(): string
    {
        return match($this) {
            self::PostLike      => 'Liked your post',
            self::NewComment    => 'Commented on your post',
            self::CommentReply  => 'Replied to your comment',
            self::NewFollower   => 'Started following you',
            self::NewPost       => 'Posted something new',
            self::CommentLike   => 'Liked your comment',
            self::Mention       => 'Mentioned you',
            self::SystemMessage => 'System message',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::PostLike      => '❤️',
            self::NewComment    => '💬',
            self::CommentReply  => '↩️',
            self::NewFollower   => '👤',
            self::NewPost       => '📝',
            self::CommentLike   => '👍',
            self::Mention       => '@',
            self::SystemMessage => '🔔',
        };
    }
}
