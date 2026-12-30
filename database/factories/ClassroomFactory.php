<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClassroomFactory extends Factory
{
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'teacher_id' => User::factory()->state(['role' => 'instructor']),
            'name' => 'Kelas ' . fake()->word(),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}
