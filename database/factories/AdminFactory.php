<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Admin;

class AdminFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Admin::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'role' => 'admin',
            'permissions' => json_encode([
                'manage_posts',
                'manage_comments',
                'view_analytics'
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    /**
     * Indicate that the admin is a super admin.
     */
    public function superAdmin()
    {
        return $this->state(function (array $attributes) {
            return [
                'role' => 'super_admin',
                'permissions' => json_encode([
                    'manage_posts',
                    'manage_comments',
                    'manage_users',
                    'manage_admins',
                    'manage_settings',
                    'view_analytics',
                    'impersonate_users'
                ]),
            ];
        });
    }

    /**
     * Indicate that the admin has specific permissions.
     */
    public function withPermissions(array $permissions)
    {
        return $this->state(function (array $attributes) use ($permissions) {
            return [
                'permissions' => json_encode($permissions),
            ];
        });
    }

    /**
     * Indicate that the admin has specific role.
     */
    public function withRole(string $role)
    {
        return $this->state(function (array $attributes) use ($role) {
            return [
                'role' => $role,
            ];
        });
    }

    /**
     * Create admin for specific user.
     */
    public function forUser(User $user)
    {
        return $this->state(function (array $attributes) use ($user) {
            return [
                'user_id' => $user->id,
            ];
        });
    }
}
