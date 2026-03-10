<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        /* ---------- 1. Query dasar + relasi ---------- */
        $query = User::withCount(['posts', 'followers', 'following'])
            ->with(['admin']); // butuh relasi admin untuk cek role

        /* ---------- 2. Pencarian (jika ada) ---------- */
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        /* ---------- 3. Ambil semua data, kita sort di collection ---------- */
        $users = $query->get(); // collection
        $authUser = auth()->user(); // user yang sedang login

        /* ---------- 4. Urutkan ---------- */
        $sorted = $users->sortBy(function ($user) use ($authUser) {
            // super-admin yang login => prioritas 0 (paling atas)
            if ($user->isSuperAdmin() && $user->id === $authUser->id) {
                return [0, ''];
            }

            // super-admin lain => prioritas 1, lalu alfabet
            if ($user->isSuperAdmin()) {
                return [1, strtolower($user->name)];
            }

            // user biasa => prioritas 2, alfabet
            return [2, strtolower($user->name)];
        })->values(); // reset key collection

        /* ---------- 5. Paginasi manual ---------- */
        $perPage = 20;
        $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage('page');
        $pagedUsers = new \Illuminate\Pagination\LengthAwarePaginator(
            $sorted->slice(($currentPage - 1) * $perPage, $perPage),
            $sorted->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        /* ---------- 6. Stats untuk header ---------- */
        $totalUsers   = User::count();
        $activeUsers  = User::where('created_at', '>', now()->subMonth())->count();
        $adminCount   = Admin::count();
        $privateAccounts = User::where('is_private', true)->count();

        return view('admin.users.index', compact(
            'pagedUsers',
            'totalUsers',
            'activeUsers',
            'adminCount',
            'privateAccounts'
        ));
    }

    public function show(User $user)
    {
        $user->loadCount(['posts', 'followers', 'following']);

        // Load posts with likes and comments count
        $posts = $user->posts()
            ->withCount(['likes', 'comments'])
            ->latest()
            ->paginate(10);

        // Calculate additional statistics
        $totalLikes = $user->posts()->withCount('likes')->get()->sum('likes_count');
        $totalComments = $user->posts()->withCount('comments')->get()->sum('comments_count');

        // Calculate average engagement (likes + comments per post)
        $avgEngagement = $user->posts_count > 0 ? ($totalLikes + $totalComments) / $user->posts_count : 0;

        return view('admin.users.show', compact(
            'user',
            'posts',
            'totalLikes',
            'totalComments',
            'avgEngagement'
        ));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users')->ignore($user->id)
            ],
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($user->id)
            ],
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:500',
            'website' => 'nullable|url|max:255',
            'is_private' => 'boolean',
            'dark_mode' => 'boolean'
        ]);

        $user->update($request->only([
            'name',
            'username',
            'email',
            'phone',
            'bio',
            'website',
            'is_private',
            'dark_mode'
        ]));

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'User updated successfully');
    }

    public function destroy(User $user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Cannot delete admin user. Remove admin privileges first.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully');
    }

    public function impersonate(User $user)
    {
        if (!auth()->user()->hasPermission('impersonate_users')) {
            abort(403, 'Unauthorized access. Impersonate users permission required.');
        }

        // Store original admin ID in session
        session()->put('impersonator_id', auth()->id());
        session()->put('impersonator_permissions', auth()->user()->permissions);

        auth()->login($user);

        return redirect()->route('timeline')
            ->with('success', 'Now impersonating ' . $user->name);
    }

    public function stopImpersonate()
    {
        $impersonatorId = session()->pull('impersonator_id');
        $impersonatorPermissions = session()->pull('impersonator_permissions');

        if ($impersonatorId) {
            auth()->loginUsingId($impersonatorId);

            // Restore permissions in session if needed
            if ($impersonatorPermissions) {
                session()->put('impersonator_permissions', $impersonatorPermissions);
            }
        }

        return redirect()->route('admin.dashboard')
            ->with('success', 'Stopped impersonating user');
    }
}
