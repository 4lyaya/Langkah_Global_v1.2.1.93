<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Domains\Admin\Models\Admin;
use Illuminate\Foundation\Http\FormRequest;

final class UpdateAdminRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'role'          => 'required|in:admin,super_admin',
            'permissions'   => 'sometimes|array',
            'permissions.*' => 'in:' . implode(',', array_keys(Admin::getAvailablePermissions())),
        ];
    }
}
