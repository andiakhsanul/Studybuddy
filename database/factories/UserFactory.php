<?php

namespace Database\Factories;

use App\Models\Users;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Users>
 */
class UserFactory extends Factory
{
    protected $model = Users::class;

    public function definition(): array
    {
        return [
            'NAMA' => fake()->name(),
            'NIS' => fake()->unique()->numerify('434######'),
            'ALAMAT' => fake()->address(),
            'EMAIL' => fake()->unique()->safeEmail(),
            'PASSWORD' => Hash::make('password123'),
            'Role' => 0,
        ];
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'Role' => 1,
        ]);
    }
}
