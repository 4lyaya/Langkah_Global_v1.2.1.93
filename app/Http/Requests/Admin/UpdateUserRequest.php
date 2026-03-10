<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $userId = $this->route('user')?->id;
        return [
            'name'       => 'required|string|max:255',
            'username'   => ['required', 'string', 'max:255', Rule::unique('users')->ignore($userId)],
            'email'      => ['required', 'email', Rule::unique('users')->ignore($userId)],
            'phone'      => 'nullable|string|max:20',
            'bio'        => 'nullable|string|max:500',
            'website'    => 'nullable|url|max:255',
            'is_private' => 'boolean',
            'dark_mode'  => 'boolean',
        ];
    }
}
