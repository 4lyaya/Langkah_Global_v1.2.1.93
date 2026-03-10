<?php

declare(strict_types=1);

namespace App\Http\Requests\Notification;

use Illuminate\Foundation\Http\FormRequest;

final class MarkReadRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'notification_ids'   => 'sometimes|array',
            'notification_ids.*' => 'integer|exists:notifications,id',
        ];
    }
}
