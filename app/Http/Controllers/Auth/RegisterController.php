<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Domains\User\Actions\RegisterUserAction;
use App\Domains\User\DTOs\RegisterUserDTO;
use App\Domains\User\Services\UserService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Support\Facades\Auth;

final class RegisterController extends Controller
{
    public function __construct(
        private readonly RegisterUserAction $register,
        private readonly UserService        $userService,
    ) {}

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        $photoPath = null;
        if ($request->hasFile('profile_photo')) {
            $photoPath = $this->userService->storeProfilePhoto($request->file('profile_photo'));
        }

        $dto  = RegisterUserDTO::fromRequest(
            array_merge($request->validated(), ['profile_photo' => $photoPath])
        );
        $user = $this->register->execute($dto);

        Auth::login($user);

        return redirect()->route('timeline')->with('success', __('messages.register_success'));
    }
}
