<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

class ModuleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'title' => fake()->sentence(3),
            'content_type' => 'text',
            'content' => fake()->paragraph(),
            'sort_order' => fake()->numberBetween(1, 20),
        ];
    }
}
