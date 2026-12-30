<?php

namespace Database\Factories;

use App\Models\Module;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuizFactory extends Factory
{
    public function definition(): array
    {
        return ['module_id' => Module::factory(), 'title' => 'Kuis ' . fake()->word(), 'passing_score' => 70];
    }
}
