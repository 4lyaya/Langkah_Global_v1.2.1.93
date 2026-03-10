<?php

declare(strict_types=1);

namespace App\Http\Requests\Setting;

use Illuminate\Foundation\Http\FormRequest;

final class UpdateSettingRequest extends FormRequest
{
    public function authorize(): bool { return auth()->check() && auth()->user()->isSuperAdmin(); }

    public function rules(): array
    {
        return [
            'key'   => 'required|string|max:100',
            'value' => 'required',
        ];
    }
}
