<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BadgeFactory extends Factory
{
    public function definition(): array
    {
        return ['name' => fake()->unique()->word(), 'description' => fake()->sentence(), 'points_required' => fake()->numberBetween(10, 200)];
    }
}
