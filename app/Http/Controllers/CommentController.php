<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domains\Comment\DTOs\CreateCommentDTO;
use App\Domains\Comment\Models\Comment;
use App\Domains\Comment\Services\CommentService;
use App\Domains\Notification\Services\NotificationService;
use App\Domains\Post\Models\Post;
use App\Http\Requests\Comment\CreateCommentRequest;
use App\Http\Requests\Comment\UpdateCommentRequest;

final class CommentController extends Controller
{
    public function __construct(
        private readonly CommentService      $comments,
        private readonly NotificationService $notifications,
    ) {}

    public function store(CreateCommentRequest $request, Post $post)
    {
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('comments', 'public');
        }

        $dto     = CreateCommentDTO::fromRequest(
            array_merge($request->validated(), ['image' => $imagePath]),
            auth()->id(),
            $post->id
        );
        $comment = $this->comments->create($dto);

        $this->notifications->notifyNewComment($post->user, auth()->user(), $post->id, $comment->id);

        if ($comment->parent_id && $comment->parent?->user_id !== auth()->id()) {
            $this->notifications->notifyCommentReply($comment->parent->user, auth()->user(), $post->id, $comment->id);
        }

        return back()->with('success', __('messages.comment_added'));
    }

    public function update(UpdateCommentRequest $request, Comment $comment)
    {
        $this->authorize('update', $comment);
        $this->comments->update($comment, auth()->user(), array_merge(
            $request->validated(),
            ['image_file' => $request->file('image')]
        ));
        return back()->with('success', 'Comment updated successfully.');
    }

    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);
        $this->comments->delete($comment, auth()->user());
        return back()->with('success', 'Comment deleted successfully.');
    }

    public function like(Comment $comment)
    {
        $result = $this->comments->toggleLike($comment, auth()->user());
        return response()->json($result);
    }
}
