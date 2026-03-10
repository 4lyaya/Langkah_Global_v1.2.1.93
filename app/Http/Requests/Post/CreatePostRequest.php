<?php

declare(strict_types=1);

namespace App\Http\Requests\Post;

use Illuminate\Foundation\Http\FormRequest;

final class CreatePostRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'content'   => 'required_without:image|nullable|string|max:500',
            'image'     => 'required_without:content|nullable|image|max:2048',
            'is_public' => 'boolean',
        ];
    }
}
