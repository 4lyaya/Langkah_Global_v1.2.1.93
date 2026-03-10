<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domains\Notification\Services\NotificationService;
use App\Domains\User\Actions\ChangePasswordAction;
use App\Domains\User\Actions\DeleteAccountAction;
use App\Domains\User\DTOs\UpdateProfileDTO;
use App\Domains\User\Models\User;
use App\Domains\User\Resources\UserProfileResource;
use App\Domains\User\Services\UserService;
use App\Http\Requests\User\ChangePasswordRequest;
use App\Http\Requests\User\UpdateProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

final class ProfileController extends Controller
{
    public function __construct(
        private readonly UserService          $users,
        private readonly NotificationService  $notifications,
        private readonly ChangePasswordAction $changePassword,
        private readonly DeleteAccountAction  $deleteAccount,
    ) {}

    public function show(User $user)
    {
        if (!$user->canViewProfile(auth()->user())) {
            abort(403, 'This profile is private.');
        }

        $user->loadCount(['posts', 'followers', 'following']);
        $posts       = $user->posts()->withCount(['likes', 'comments'])->latest()->paginate(12);
        $isFollowing = auth()->check() && auth()->user()->isFollowing($user);

        return view('profile.show', compact('user', 'posts', 'isFollowing'));
    }

    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    public function update(UpdateProfileRequest $request)
    {
        $user = auth()->user();

        $photoPath = null;
        if ($request->hasFile('profile_photo')) {
            $photoPath = $this->users->storeProfilePhoto($request->file('profile_photo'));
        }

        $dto = UpdateProfileDTO::fromRequest(
            array_merge($request->validated(), ['profile_photo' => $photoPath])
        );

        $this->users->updateProfile($user, $dto);

        return redirect()->route('profile.show', $user)->with('success', 'Profile updated successfully.');
    }

    public function changePasswordForm()
    {
        return view('profile.change-password');
    }

    public function updatePassword(ChangePasswordRequest $request)
    {
        $this->changePassword->execute(
            auth()->user(),
            $request->current_password,
            $request->password
        );
        return back()->with('success', 'Password changed successfully.');
    }

    public function follow(User $user)
    {
        if (auth()->user()->is($user)) {
            return back()->with('error', 'You cannot follow yourself.');
        }

        $this->users->follow(auth()->user(), $user);
        $this->notifications->notifyNewFollower($user, auth()->user());

        return back()->with('success', "You are now following @{$user->username}.");
    }

    public function unfollow(User $user)
    {
        $this->users->unfollow(auth()->user(), $user);
        return back()->with('success', "You unfollowed @{$user->username}.");
    }

    public function followers(User $user)
    {
        $user->loadCount(['posts', 'followers', 'following']);
        $followers = $user->followers()->withCount(['posts', 'followers'])->paginate(20);
        return view('profile.followers', compact('user', 'followers'));
    }

    public function following(User $user)
    {
        $user->loadCount(['posts', 'followers', 'following']);
        $following = $user->following()->withCount(['posts', 'followers'])->paginate(20);
        return view('profile.following', compact('user', 'following'));
    }

    public function deleteAccount(Request $request)
    {
        $request->validate(['password' => 'required|string|current_password']);
        $user = auth()->user();
        $this->deleteAccount->execute($user, $user);
        Auth::logout();
        $request->session()->invalidate();
        return redirect()->route('login')->with('success', 'Your account has been deleted.');
    }
}
