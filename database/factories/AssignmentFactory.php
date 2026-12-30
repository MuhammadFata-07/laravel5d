<?php

namespace Database\Factories;

use App\Models\Classroom;
use Illuminate\Database\Eloquent\Factories\Factory;

class AssignmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'classroom_id' => Classroom::factory(),
            'title' => 'Tugas ' . fake()->word(),
            'instructions' => fake()->paragraph(),
            'due_at' => now()->addDays(fake()->numberBetween(1, 10)),
            'max_points' => 100,
        ];
    }
}
