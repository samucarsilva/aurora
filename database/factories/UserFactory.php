<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{

    /**
     * The current password being used by the factory.
     */

    protected static ?string $password;

    /**
     * Define the model's default state.
     */

    public function definition(): array
    {
        // Generates a name and creates a username based on it or at random.

        $name = fake()->name();
        $email = fake()->unique()->safeEmail();
        
        $username = Str::slug(Str::before($email, '@')) . rand(100, 999);

        return [
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'role' => 'Student',
            'profile_picture_path' => null,
            'banned_at' => null,
        ];
    }

    /**
     * State to easily create admins.
     */

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'Admin',
        ]);
    }

}