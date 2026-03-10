<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Domains\Post\Models\Post;
use App\Domains\Admin\Models\Admin;
use App\Domains\Comment\Models\Comment;
use App\Domains\User\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

final class AnalyticsController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'    => User::count(),
            'total_posts'    => Post::count(),
            'total_comments' => Comment::count(),
            'total_admins'   => Admin::count(),
            'new_users_today'=> User::whereDate('created_at', today())->count(),
        ];

        $userGrowth = User::select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')->orderBy('date')->get();

        $postGrowth = Post::select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')->orderBy('date')->get();

        $topPosts = Post::withCount(['likes', 'comments'])->with('user')
            ->orderByRaw('(likes_count + comments_count) DESC')->take(10)->get();

        return view('admin.analytics.index', compact('stats', 'userGrowth', 'postGrowth', 'topPosts'));
    }
}
