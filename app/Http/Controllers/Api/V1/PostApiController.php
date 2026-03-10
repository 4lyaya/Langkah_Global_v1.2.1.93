<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Domains\Post\DTOs\CreatePostDTO;
use App\Domains\Post\Resources\PostCollection;
use App\Domains\Post\Resources\PostResource;
use App\Domains\Post\Services\PostService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Post\CreatePostRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class PostApiController extends Controller
{
    public function __construct(
        private readonly PostService $posts,
    ) {}

    public function timeline(Request $request): PostCollection
    {
        $timeline = $this->posts->getTimeline(
            auth()->id(),
            (int) $request->input('per_page', 10)
        );
        return new PostCollection($timeline);
    }

    public function store(CreatePostRequest $request): PostResource
    {
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $this->posts->storeImage($request->file('image'));
        }

        $dto  = CreatePostDTO::fromRequest(
            array_merge($request->validated(), ['image' => $imagePath]),
            auth()->id()
        );
        $post = $this->posts->create($dto);
        $post->load('user');
        $post->loadCount(['likes', 'comments']);

        return new PostResource($post);
    }

    public function like(int $postId): JsonResponse
    {
        $post   = \App\Domains\Post\Models\Post::findOrFail($postId);
        $result = $this->posts->toggleLike($post, auth()->user());
        return response()->json(['success' => true, ...$result]);
    }

    public function destroy(int $postId): JsonResponse
    {
        $post = \App\Domains\Post\Models\Post::findOrFail($postId);
        $this->authorize('delete', $post);
        $this->posts->delete($post, auth()->user());
        return response()->json(['success' => true, 'message' => 'Post deleted.']);
    }
}
