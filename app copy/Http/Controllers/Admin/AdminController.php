<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;
use App\Models\User;
use App\Models\Admin;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Basic statistics - accessible by all admins
        $stats = [
            'users' => User::count(),
            'posts' => Post::count(),
            'comments' => Comment::count(),
            'admins' => Admin::count(),
            'new_users' => User::where('created_at', '>=', now()->subDays(7))->count(),
        ];

        // Recent activity - filter based on permissions
        $recentUsers = User::withCount(['posts', 'followers'])->latest()->take(5)->get();

        // Only show admins if user has manage_admins permission
        $recentAdmins = [];
        if (auth()->user()->hasPermission('manage_admins')) {
            $recentAdmins = Admin::with('user')->latest()->take(5)->get();
        }

        // Popular posts - only if user has manage_posts permission
        $popularPosts = [];
        if (auth()->user()->hasPermission('manage_posts')) {
            $popularPosts = Post::withCount(['likes', 'comments'])
                ->with('user')
                ->orderBy('likes_count', 'desc')
                ->take(5)
                ->get();
        }

        return view('admin.dashboard', compact(
            'stats',
            'recentUsers',
            'recentAdmins',
            'popularPosts'
        ));
    }

    public function manageAdmins(Request $request)
    {
        /* ---------- 1.  Query dasar + eager load ---------- */
        $query = Admin::with([
            'user' => fn($q) => $q->withCount(['posts', 'followers', 'following'])
        ]);

        /* ---------- 2.  Pencarian (jika ada) ---------- */
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas(
                'user',
                fn($q) => $q
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
            );
        }

        /* ---------- 3.  Ambil semua data, kita akan sort di collection ---------- */
        $admins = $query->get();     // collection
        $authUser = auth()->user();  // user yang sedang login

        /* ---------- 4.  Urutkan ---------- */
        $sorted = $admins->sortBy(function ($admin) use ($authUser) {
            // super-admin yang login => prioritas 0 (paling atas)
            if ($admin->role === 'super_admin' && $admin->user_id === $authUser->id) {
                return [0, ''];
            }

            // super-admin lain => prioritas 1, lalu alfabet
            if ($admin->role === 'super_admin') {
                return [1, strtolower($admin->user->name)];
            }

            // admin biasa => prioritas 2, alfabet
            return [2, strtolower($admin->user->name)];
        })->values(); // reset key collection

        /* ---------- 5.  Paginasi manual karena kita sudah collection ---------- */
        $perPage = 10;
        $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage('page');
        $pagedAdmins = new \Illuminate\Pagination\LengthAwarePaginator(
            $sorted->slice(($currentPage - 1) * $perPage, $perPage),
            $sorted->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        /* ---------- 6.  Data lain yang dibutuhkan di view ---------- */
        $users = User::whereDoesntHave('admin')->orderBy('name')->get();
        $availablePermissions = Admin::getAvailablePermissions();

        $adminStats = Admin::selectRaw('
            COUNT(*) as total_admins,
            SUM(CASE WHEN role = "super_admin" THEN 1 ELSE 0 END) as super_admins_count,
            SUM(CASE WHEN role = "admin" THEN 1 ELSE 0 END) as regular_admins_count
        ')->first();

        return view('admin.admins.index', [
            'admins' => $pagedAdmins,
            'users' => $users,
            'availablePermissions' => $availablePermissions,
            'superAdminsCount' => $adminStats->super_admins_count ?? 0,
            'regularAdminsCount' => $adminStats->regular_admins_count ?? 0,
            'activeAdminsCount' => $adminStats->total_admins ?? 0
        ]);
    }

    public function create()
    {
        $users = User::whereDoesntHave('admin')
            ->where('id', '!=', auth()->id())
            ->orderBy('name')
            ->get(['id', 'name', 'username', 'email', 'profile_photo']);

        $availablePermissions = Admin::getAvailablePermissions();
        $defaultPermissions = Admin::DEFAULT_PERMISSIONS;

        return view('admin.admins.create', compact(
            'users',
            'availablePermissions',
            'defaultPermissions'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => [
                'required',
                'exists:users,id',
                Rule::unique('admins', 'user_id')->whereNull('deleted_at')
            ],
            'role' => 'required|in:admin,super_admin',
            'permissions' => 'sometimes|array',
            'permissions.*' => 'in:' . implode(',', array_keys(Admin::getAvailablePermissions()))
        ]);

        try {
            // Check if user has an admin record (including soft deleted)
            $existingAdmin = Admin::withTrashed()->where('user_id', $request->user_id)->first();

            if ($existingAdmin) {
                if ($existingAdmin->trashed()) {
                    // Restore the soft deleted admin
                    $existingAdmin->restore();
                    $existingAdmin->update([
                        'role' => $request->role,
                        'permissions' => $request->permissions ?? Admin::getDefaultPermissions($request->role)
                    ]);

                    return redirect()->route('admin.admins.index')
                        ->with('success', __('Admin privileges restored and updated successfully.'));
                } else {
                    return redirect()->back()
                        ->with('error', __('User @:username is already an administrator.', ['username' => $existingAdmin->user->username]))
                        ->withInput();
                }
            }

            DB::beginTransaction();

            $permissions = $request->permissions ?? Admin::getDefaultPermissions($request->role);

            $admin = Admin::create([
                'user_id' => $request->user_id,
                'role' => $request->role,
                'permissions' => $permissions
            ]);

            DB::commit();

            return redirect()->route('admin.admins.index')
                ->with('success', __('Admin created successfully.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', __('Failed to create admin. Please try again.'))
                ->withInput();
        }
    }

    public function edit(Admin $admin)
    {
        $availablePermissions = Admin::getAvailablePermissions();
        $defaultPermissions = Admin::DEFAULT_PERMISSIONS;

        return view('admin.admins.edit', compact(
            'admin',
            'availablePermissions',
            'defaultPermissions'
        ));
    }

    public function update(Request $request, Admin $admin)
    {
        // Prevent users from modifying their own admin record
        if ($admin->user_id === auth()->id()) {
            return redirect()->back()
                ->with('error', __('You cannot modify your own admin permissions.'))
                ->withInput();
        }

        $request->validate([
            'role' => 'required|in:admin,super_admin',
            'permissions' => 'sometimes|array',
            'permissions.*' => 'in:' . implode(',', array_keys(Admin::getAvailablePermissions()))
        ]);

        // Prevent demoting the only super admin
        if (
            $admin->role === 'super_admin' &&
            $request->role === 'admin' &&
            Admin::where('role', 'super_admin')->count() <= 1
        ) {
            return redirect()->back()
                ->with('error', __('Cannot demote the only super admin.'))
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $permissions = $request->permissions ?? Admin::getDefaultPermissions($request->role);

            $admin->update([
                'role' => $request->role,
                'permissions' => $permissions
            ]);

            DB::commit();

            return redirect()->route('admin.admins.index')
                ->with('success', __('Admin updated successfully.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', __('Failed to update admin. Please try again.'))
                ->withInput();
        }
    }

    public function deleteAdmin(Admin $admin)
    {
        // Prevent deleting the only super admin
        if ($admin->role === 'super_admin' && Admin::where('role', 'super_admin')->count() <= 1) {
            return redirect()->route('admin.admins.index')
                ->with('error', __('Cannot delete the only super admin.'));
        }

        // Prevent users from deleting themselves
        if ($admin->user_id === auth()->id()) {
            return redirect()->route('admin.admins.index')
                ->with('error', __('You cannot delete your own admin account.'));
        }

        try {
            DB::beginTransaction();

            // Use forceDelete for permanent deletion
            $admin->forceDelete();

            DB::commit();

            return redirect()->route('admin.admins.index')
                ->with('success', __('Admin deleted successfully.'));
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('admin.admins.index')
                ->with('error', __('Failed to delete admin. Please try again.'));
        }
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,change_role',
            'admins' => 'required|array',
            'admins.*' => 'exists:admins,id',
            'new_role' => 'required_if:action,change_role|in:admin,super_admin'
        ]);

        $admins = Admin::whereIn('id', $request->admins)->get();

        try {
            DB::beginTransaction();

            foreach ($admins as $admin) {
                // Skip if trying to modify the only super admin
                if (
                    $admin->role === 'super_admin' &&
                    Admin::where('role', 'super_admin')->count() <= 1
                ) {
                    continue;
                }

                // Skip if trying to modify own account
                if ($admin->user_id === auth()->id()) {
                    continue;
                }

                if ($request->action === 'delete') {
                    $admin->delete();
                } elseif ($request->action === 'change_role') {
                    $admin->update(['role' => $request->new_role]);
                }
            }

            DB::commit();

            return redirect()->route('admin.admins.index')
                ->with('success', __('Bulk action completed successfully.'));
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('admin.admins.index')
                ->with('error', __('Failed to perform bulk action. Please try again.'));
        }
    }

    public function analytics()
    {
        // Basic statistics
        $stats = [
            'total_users' => User::count(),
            'total_posts' => Post::count(),
            'total_comments' => Comment::count(),
            'total_admins' => Admin::count(),
            'active_users' => User::where('created_at', '>=', now()->subDays(30))->count(),
            'new_users_today' => User::whereDate('created_at', today())->count(),
        ];

        // User growth data (last 30 days)
        $userGrowth = User::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count')
        )
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Post growth data (last 30 days)
        $postGrowth = Post::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count')
        )
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Top users by posts
        $topUsersByPosts = User::withCount('posts')
            ->orderBy('posts_count', 'desc')
            ->take(10)
            ->get();

        // Top posts by engagement
        $topPostsByEngagement = Post::withCount(['likes', 'comments'])
            ->with('user')
            ->orderByRaw('(likes_count + comments_count) DESC')
            ->take(10)
            ->get();

        // Platform statistics
        $platformStats = [
            'average_posts_per_user' => $stats['total_users'] > 0 ? round($stats['total_posts'] / $stats['total_users'], 2) : 0,
            'average_comments_per_post' => $stats['total_posts'] > 0 ? round($stats['total_comments'] / $stats['total_posts'], 2) : 0,
            'engagement_rate' => $stats['total_users'] > 0 ? round(($stats['total_posts'] + $stats['total_comments']) / $stats['total_users'], 2) : 0,
            'private_accounts' => User::where('is_private', true)->count(),
            'public_accounts' => User::where('is_private', false)->count(),
        ];

        // Language distribution
        $languageDistribution = User::select('language', DB::raw('COUNT(*) as count'))
            ->groupBy('language')
            ->get();

        // Recent activity
        $recentUsers = User::latest()->take(5)->get();
        $recentPosts = Post::with('user')->latest()->take(5)->get();

        return view('admin.analytics.index', compact(
            'stats',
            'userGrowth',
            'postGrowth',
            'topUsersByPosts',
            'topPostsByEngagement',
            'platformStats',
            'languageDistribution',
            'recentUsers',
            'recentPosts'
        ));
    }

    public function getAdminStats()
    {
        // Real-time statistics for AJAX requests
        $stats = [
            'users' => [
                'total' => User::count(),
                'today' => User::whereDate('created_at', today())->count(),
                'this_week' => User::where('created_at', '>=', now()->startOfWeek())->count(),
                'this_month' => User::where('created_at', '>=', now()->startOfMonth())->count(),
            ],
            'posts' => [
                'total' => Post::count(),
                'today' => Post::whereDate('created_at', today())->count(),
                'this_week' => Post::where('created_at', '>=', now()->startOfWeek())->count(),
            ],
            'engagement' => [
                'total_likes' => DB::table('likes')->count(),
                'total_comments' => Comment::count(),
                'avg_engagement' => Post::count() > 0 ?
                    round((DB::table('likes')->count() + Comment::count()) / Post::count(), 2) : 0,
            ],
            'platform' => [
                'private_accounts' => User::where('is_private', true)->count(),
                'most_used_language' => User::select('language', DB::raw('COUNT(*) as count'))
                    ->groupBy('language')
                    ->orderBy('count', 'desc')
                    ->first()->language ?? 'en',
            ]
        ];

        return response()->json($stats);
    }
}
