<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Domains\Admin\Services\AdminService;
use App\Domains\Post\Services\PostService;
use App\Domains\User\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

final class AdminDashboardController extends Controller
{
    public function __construct(
        private readonly AdminService $admins,
        private readonly PostService  $posts,
    ) {}

    public function __invoke()
    {
        $stats = [
            'users'     => User::count(),
            'posts'     => \App\Domains\Post\Models\Post::count(),
            'comments'  => \App\Domains\Comment\Models\Comment::count(),
            'admins'    => \App\Domains\Admin\Models\Admin::count(),
            'new_users' => User::where('created_at', '>=', now()->subDays(7))->count(),
        ];

        $recentUsers    = User::withCount(['posts', 'followers'])->latest()->take(5)->get();
        $popularPosts   = auth()->user()->hasPermission('manage_posts')
            ? $this->posts->topByEngagement(5)
            : collect();
        $adminStats     = $this->admins->getStats();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'popularPosts', 'adminStats'));
    }
}
