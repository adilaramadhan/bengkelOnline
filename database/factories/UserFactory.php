<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => fake()->optional(0.7)->name(),
            'username' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'password' => 'password',
            'role' => 'User',
            'remember_token' => Str::random(10),
        ];
    }

    public function pusat(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'ADM_PUSAT',
        ]);
    }

    public function cabang(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'ADM_CAB',
        ]);
    }
}

