<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with(['user', 'likes', 'comments'])
            ->withCount(['likes', 'comments']);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('content', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', '%' . $search . '%')
                            ->orWhere('username', 'like', '%' . $search . '%');
                    });
            });
        }

        $posts = $query->latest()->paginate(10);

        return view('admin.posts.index', compact('posts'));
    }

    public function show(Post $post)
    {
        $post->load(['user', 'comments.user', 'likes.user']);

        return view('admin.posts.show', compact('post'));
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post deleted successfully');
    }

    public function bulkAction(Request $request)
    {
        // Debug: lihat data yang diterima
        // dd($request->all());

        $request->validate([
            'action' => 'required|in:delete,public,private',
            'posts' => 'required|array|min:1',
            'posts.*' => 'exists:posts,id'
        ]);

        $count = 0;
        $action = $request->action;

        switch ($action) {
            case 'delete':
                // Gunakan chunk untuk menghindari memory issue
                Post::whereIn('id', $request->posts)->chunkById(100, function ($posts) {
                    foreach ($posts as $post) {
                        $post->delete();
                    }
                });
                $count = count($request->posts);
                $message = $count . ' post(s) deleted successfully';
                break;

            case 'public':
                $count = Post::whereIn('id', $request->posts)->update(['is_public' => true]);
                $message = $count . ' post(s) made public successfully';
                break;

            case 'private':
                $count = Post::whereIn('id', $request->posts)->update(['is_public' => false]);
                $message = $count . ' post(s) made private successfully';
                break;

            default:
                return redirect()->back()->with('error', 'Invalid action');
        }

        return redirect()->route('admin.posts.index')
            ->with('success', $message);
    }

    public function updateVisibility(Request $request, Post $post)
    {
        $request->validate([
            'is_public' => 'required|boolean'
        ]);

        $post->update(['is_public' => $request->is_public]);

        return redirect()->route('admin.posts.show', $post)
            ->with('success', 'Post visibility updated successfully');
    }
}
