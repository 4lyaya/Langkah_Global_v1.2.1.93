<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Domains\Auth\DTOs\LoginDTO;
use App\Domains\Auth\Services\AuthService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;

final class LoginController extends Controller
{
    public function __construct(
        private readonly AuthService $auth,
    ) {}

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        $dto = LoginDTO::fromRequest($request->validated());
        $this->auth->login($dto);

        return redirect()->intended(route('timeline'))
            ->with('success', __('messages.login_success'));
    }

    public function logout(Request $request)
    {
        $this->auth->logout($request);
        return redirect()->route('login')->with('success', 'You have been logged out.');
    }
}
