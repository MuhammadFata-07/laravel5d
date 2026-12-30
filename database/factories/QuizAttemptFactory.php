<?php

namespace Database\Factories;

use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuizAttemptFactory extends Factory
{
    public function definition(): array
    {
        $score = fake()->numberBetween(20, 100);

        return [
            'user_id' => User::factory(),
            'quiz_id' => Quiz::factory(),
            'score' => $score,
            'is_passed' => $score >= 70,
            'taken_at' => now(),
        ];
    }
}
