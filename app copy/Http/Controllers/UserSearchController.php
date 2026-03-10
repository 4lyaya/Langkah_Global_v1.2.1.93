<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class UserSearchController extends Controller
{
    public function index()
    {
        return view('search.index');
    }

    public function searchUsers(Request $request): JsonResponse
    {
        $request->validate([
            'query' => 'required|string|min:2|max:50',
        ]);

        $query = $request->input('query');

        $users = User::where(function ($q) use ($query) {
            $q->where('username', 'LIKE', "%{$query}%")
                ->orWhere('name', 'LIKE', "%{$query}%");
        })
            ->where('id', '!=', auth()->id()) // Exclude current user
            ->withCount(['posts', 'followers', 'following'])
            ->take(20)
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'profile_photo_url' => $user->profile_photo_url,
                    'bio' => $user->bio,
                    'is_private' => $user->is_private,
                    'is_verified' => (bool) $user->email_verified_at,
                    'stats' => [
                        'posts_count' => $user->posts_count,
                        'followers_count' => $user->followers_count,
                        'following_count' => $user->following_count,
                    ],
                    'is_following' => auth()->check() ? auth()->user()->isFollowing($user) : false,
                    'profile_url' => route('profile.show', $user->username),
                    'is_admin' => $user->isAdmin(),
                    'is_super_admin' => $user->isSuperAdmin(),
                ];
            });

        return response()->json([
            'success' => true,
            'users' => $users,
            'count' => $users->count(),
        ]);
    }
}
