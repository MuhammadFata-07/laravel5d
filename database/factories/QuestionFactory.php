<?php

namespace Database\Factories;

use App\Models\Quiz;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuestionFactory extends Factory
{
    public function definition(): array
    {
        $options = ['A', 'B', 'C', 'D'];

        return [
            'quiz_id' => Quiz::factory(),
            'question_text' => fake()->sentence() . '?',
            'options' => $options,
            'correct_answer' => fake()->randomElement($options),
            'weight' => 1,
        ];
    }
}
