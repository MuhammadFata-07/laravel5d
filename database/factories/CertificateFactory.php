<?php

namespace Database\Factories;

use App\Models\Enrollment;
use Illuminate\Database\Eloquent\Factories\Factory;

class CertificateFactory extends Factory
{
    public function definition(): array
    {
        return [
            'enrollment_id' => Enrollment::factory(),
            'certificate_code' => 'RK-' . strtoupper(fake()->unique()->bothify('????####')),
            'issued_at' => now(),
        ];
    }
}
