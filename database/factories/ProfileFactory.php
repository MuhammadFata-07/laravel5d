<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProfileFactory extends Factory
{
    public function definition(): array
    {
        return ['user_id' => User::factory(), 'bio' => fake()->sentence(), 'total_points' => fake()->numberBetween(0, 120)];
    }
}
