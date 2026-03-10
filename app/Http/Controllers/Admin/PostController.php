<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Domains\Post\Models\Post;
use App\Domains\Post\Services\PostService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

final class PostController extends Controller
{
    public function __construct(
        private readonly PostService $posts,
    ) {}

    public function index(Request $request)
    {
        $posts = $this->posts->paginateAdmin($request->all());
        return view('admin.posts.index', compact('posts'));
    }

    public function show(Post $post)
    {
        $post->load(['user', 'comments.user', 'likes.user']);
        return view('admin.posts.show', compact('post'));
    }

    public function destroy(Post $post)
    {
        $this->posts->delete($post, auth()->user());
        return redirect()->route('admin.posts.index')->with('success', 'Post deleted.');
    }
}
