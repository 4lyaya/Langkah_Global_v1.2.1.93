<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = \App\Models\User::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        $firstName = $this->faker->firstName();
        $lastName = $this->faker->lastName();
        $username = strtolower($firstName . $this->faker->randomNumber(3));

        return [
            'name' => $firstName . ' ' . $lastName,
            'username' => $username,
            'email' => $username . '@gmail.com',
            'phone' => $this->faker->phoneNumber(),
            'password' => Hash::make('password'), // Default password
            'birthdate' => $this->faker->dateTimeBetween('-30 years', '-18 years')->format('Y-m-d'),
            'profile_photo' => null,
            'bio' => $this->faker->boolean(70) ? $this->faker->sentence(10) : null, // 70% chance to have bio
            'website' => $this->faker->boolean(30) ? $this->faker->url() : null, // 30% chance to have website
            'language' => $this->faker->randomElement(['en', 'id', 'zh']),
            'is_private' => $this->faker->boolean(20), // 20% chance to be private account
            'dark_mode' => $this->faker->boolean(50), // 50% chance to use dark mode
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
            'created_at' => $this->faker->dateTimeBetween('-2 years', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-2 years', 'now'),
        ];
    }

    /**
     * Set specific email for the user.
     */
    public function withEmail(string $email)
    {
        return $this->state(function (array $attributes) use ($email) {
            return [
                'email' => $email,
            ];
        });
    }

    /**
     * Set specific phone for the user.
     */
    public function withPhone(string $phone)
    {
        return $this->state(function (array $attributes) use ($phone) {
            return [
                'phone' => $phone,
            ];
        });
    }

    /**
     * Set specific name for the user.
     */
    public function withName(string $name)
    {
        return $this->state(function (array $attributes) use ($name) {
            return [
                'name' => $name,
            ];
        });
    }

    /**
     * Set specific username for the user.
     */
    public function withUsername(string $username)
    {
        return $this->state(function (array $attributes) use ($username) {
            return [
                'username' => $username,
                'email' => $username . '@example.com', // Auto-generate email from username
            ];
        });
    }

    /**
     * Set specific birthdate for the user.
     */
    public function birthdate($date)
    {
        return $this->state(function (array $attributes) use ($date) {
            return [
                'birthdate' => $date,
            ];
        });
    }

    /**
     * Set specific bio for the user.
     */
    public function withBio(string $bio)
    {
        return $this->state(function (array $attributes) use ($bio) {
            return [
                'bio' => $bio,
            ];
        });
    }

    /**
     * Set specific website for the user.
     */
    public function withWebsite(string $website)
    {
        return $this->state(function (array $attributes) use ($website) {
            return [
                'website' => $website,
            ];
        });
    }

    /**
     * Set specific language for the user.
     */
    public function language(string $language)
    {
        return $this->state(function (array $attributes) use ($language) {
            return [
                'language' => $language,
            ];
        });
    }

    /**
     * Indicate that the user has a private account.
     */
    public function private()
    {
        return $this->state(function (array $attributes) {
            return [
                'is_private' => true,
            ];
        });
    }

    /**
     * Indicate that the user has a public account.
     */
    public function public()
    {
        return $this->state(function (array $attributes) {
            return [
                'is_private' => false,
            ];
        });
    }

    /**
     * Indicate that the user uses dark mode.
     */
    public function darkMode()
    {
        return $this->state(function (array $attributes) {
            return [
                'dark_mode' => true,
            ];
        });
    }

    /**
     * Indicate that the user uses light mode.
     */
    public function lightMode()
    {
        return $this->state(function (array $attributes) {
            return [
                'dark_mode' => false,
            ];
        });
    }

    /**
     * Indicate that the user is an admin.
     */
    public function admin()
    {
        return $this->afterCreating(function (\App\Models\User $user) {
            \App\Models\Admin::factory()->create([
                'user_id' => $user->id,
            ]);
        });
    }

    /**
     * Indicate that the user is a super admin.
     */
    public function superAdmin()
    {
        return $this->afterCreating(function (\App\Models\User $user) {
            \App\Models\Admin::factory()->superAdmin()->create([
                'user_id' => $user->id,
            ]);
        });
    }

    /**
     * Indicate that the user's email is unverified.
     */
    public function unverified()
    {
        return $this->state(function (array $attributes) {
            return [
                'email_verified_at' => null,
            ];
        });
    }
}
