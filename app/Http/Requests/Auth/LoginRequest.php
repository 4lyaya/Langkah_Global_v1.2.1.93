<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

final class LoginRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'login'    => 'required|string|min:3|max:255',
            'password' => 'required|string|min:8',
            'remember' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'login.required'    => 'Email, username, or phone is required.',
            'password.required' => 'Password is required.',
            'password.min'      => 'Password must be at least 8 characters.',
        ];
    }
}
