<?php

declare(strict_types=1);

namespace App\Http\Requests\Setting;

use Illuminate\Foundation\Http\FormRequest;

final class BulkUpdateSettingRequest extends FormRequest
{
    public function authorize(): bool { return auth()->check() && auth()->user()->isSuperAdmin(); }

    public function rules(): array
    {
        return [
            'settings'   => 'required|array',
            'settings.*' => 'required',
        ];
    }
}
