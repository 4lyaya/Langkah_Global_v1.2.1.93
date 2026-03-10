<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domains\Notification\Services\NotificationService;
use App\Domains\Post\DTOs\CreatePostDTO;
use App\Domains\Post\DTOs\UpdatePostDTO;
use App\Domains\Post\Models\Post;
use App\Domains\Post\Resources\PostResource;
use App\Domains\Post\Services\PostService;
use App\Http\Requests\Post\CreatePostRequest;
use App\Http\Requests\Post\UpdatePostRequest;
use Illuminate\Http\Request;

final class PostController extends Controller
{
    public function __construct(
        private readonly PostService          $posts,
        private readonly NotificationService  $notifications,
    ) {}

    public function index(Request $request)
    {
        $timeline = $this->posts->getTimeline(auth()->id());

        if ($request->ajax()) {
            return response()->json([
                'html'      => view('posts.partials.posts', compact('timeline'))->render(),
                'next_page' => $timeline->nextPageUrl(),
            ]);
        }

        return view('timeline.index', compact('timeline'));
    }

    public function store(CreatePostRequest $request)
    {
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $this->posts->storeImage($request->file('image'));
        }

        $dto  = CreatePostDTO::fromRequest(array_merge($request->validated(), ['image' => $imagePath]), auth()->id());
        $post = $this->posts->create($dto);

        // Notify followers
        foreach (auth()->user()->followers as $follower) {
            $this->notifications->notifyNewPost($follower, auth()->user(), $post->id);
        }

        if ($request->ajax()) {
            $post->load('user');
            return response()->json([
                'success' => true,
                'post'    => new PostResource($post),
                'message' => __('messages.post_created'),
            ]);
        }

        return back()->with('success', __('messages.post_created'));
    }

    public function show(Post $post)
    {
        $this->authorize('view', $post);
        $post->load(['user', 'comments.user', 'likes.user']);
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        $this->authorize('update', $post);
        return view('posts.edit', compact('post'));
    }

    public function update(UpdatePostRequest $request, Post $post)
    {
        $this->authorize('update', $post);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $this->posts->storeImage($request->file('image'));
        }

        $dto = UpdatePostDTO::fromRequest(array_merge($request->validated(), ['image' => $imagePath]));
        $this->posts->update($post, $dto, auth()->user());

        return redirect()->route('posts.edit', $post)->with('success', __('messages.post_updated'));
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $this->posts->delete($post, auth()->user());
        return back()->with('success', __('messages.post_deleted'));
    }

    public function like(Post $post)
    {
        $result = $this->posts->toggleLike($post, auth()->user());

        if ($result['liked']) {
            $this->notifications->notifyPostLike($post->user, auth()->user(), $post->id);
        }

        return response()->json($result);
    }

    public function unlike(Post $post)
    {
        $this->posts->toggleLike($post, auth()->user());
        return response()->json(['liked' => false, 'likes_count' => $post->likes()->count()]);
    }
}
