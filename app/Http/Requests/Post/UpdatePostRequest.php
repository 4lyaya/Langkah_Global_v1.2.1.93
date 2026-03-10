<?php

declare(strict_types=1);

namespace App\Http\Requests\Post;

use Illuminate\Foundation\Http\FormRequest;

final class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'content'      => 'nullable|string|max:500',
            'image'        => 'nullable|image|max:2048',
            'is_public'    => 'boolean',
            'remove_image' => 'boolean',
        ];
    }
}
