<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Domains\Admin\Models\Admin;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class CreateAdminRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'user_id'       => ['required', 'exists:users,id', Rule::unique('admins', 'user_id')->whereNull('deleted_at')],
            'role'          => 'required|in:admin,super_admin',
            'permissions'   => 'sometimes|array',
            'permissions.*' => 'in:' . implode(',', array_keys(Admin::getAvailablePermissions())),
        ];
    }
}
