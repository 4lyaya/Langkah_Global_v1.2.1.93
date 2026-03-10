<?php

declare(strict_types=1);

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $user = auth()->user();
        return [
            'name'          => 'required|string|max:255',
            'username'      => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            'email'         => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone'         => 'nullable|string|max:20',
            'birthdate'     => 'nullable|date|before:today',
            'bio'           => 'nullable|string|max:500',
            'website'       => 'nullable|url|max:255',
            'profile_photo' => 'nullable|image|max:2048',
            'language'      => 'required|in:en,id,zh',
            'is_private'    => 'boolean',
            'dark_mode'     => 'boolean',
        ];
    }
}
