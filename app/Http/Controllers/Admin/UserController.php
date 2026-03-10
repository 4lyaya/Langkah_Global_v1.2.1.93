<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Domains\User\Models\User;
use App\Domains\User\Services\UserService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserRequest;

final class UserController extends Controller
{
    public function __construct(
        private readonly UserService $users,
    ) {}

    public function index()
    {
        $pagedUsers = $this->users->paginateUsers(request()->all());
        return view('admin.users.index', compact('pagedUsers'));
    }

    public function show(User $user)
    {
        $user->loadCount(['posts', 'followers', 'following']);
        $posts = $user->posts()->withCount(['likes', 'comments'])->latest()->paginate(10);
        return view('admin.users.show', compact('user', 'posts'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $user->update($request->validated());
        return redirect()->route('admin.users.show', $user)->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Remove admin privileges first before deleting.');
        }
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}
