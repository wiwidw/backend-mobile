<?php

namespace Database\Factories;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Factory untuk generate data dummy User.
 * Digunakan oleh seeder dan unit test.
 */
class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'           => fake()->name(),
            'email'          => fake()->unique()->safeEmail(),
            'username'       => fake()->unique()->userName(),
            'phone'          => fake()->phoneNumber(),
            'password_hash'  => Hash::make('password123'),
            'role'           => UserRole::USER->value,
            'email_verified_at' => now(),
        ];
    }

    /**
     * State untuk membuat user dengan role merchant.
     */
    public function merchant(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::MERCHANT->value,
        ]);
    }

    /**
     * State untuk membuat user dengan role admin.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::ADMIN->value,
        ]);
    }
}
