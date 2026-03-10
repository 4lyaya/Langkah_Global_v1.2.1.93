<?php

declare(strict_types=1);

namespace App\Http\Requests\Comment;

use Illuminate\Foundation\Http\FormRequest;

final class CreateCommentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'content'   => 'required_without:image|nullable|string|max:500',
            'image'     => 'nullable|image|max:2048',
            'parent_id' => 'nullable|exists:comments,id',
        ];
    }
}
