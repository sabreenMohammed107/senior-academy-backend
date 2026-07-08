<?php

namespace Database\Factories;

use App\Models\Certificate;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Certificate> */
class CertificateFactory extends Factory
{
    protected $model = Certificate::class;

    public function definition(): array
    {
        return [
            'certificate_code' => 'DERT-'.fake()->unique()->numberBetween(10000, 99999),
            'student_name' => fake()->name(),
            'course_title' => fake()->randomElement([
                'Advanced Full-Stack Laravel Development',
                'Mastering System Design & Architecture',
                'DevOps Engineering with AWS & Kubernetes',
            ]),
            'academy_name' => 'Senior Academy',
            'completion_percentage' => fake()->numberBetween(85, 100),
            'completion_date' => fake()->dateTimeBetween('-1 year', 'now'),
            'duration_weeks' => fake()->numberBetween(8, 16),
            'status' => fake()->randomElement(['verified', 'pending']),
            'video_url' => fake()->boolean(60)
                ? 'https://www.youtube.com/watch?v='.fake()->regexify('[A-Za-z0-9_-]{11}')
                : null,
            'drive_url' => 'https://drive.google.com/file/d/'.fake()->regexify('[A-Za-z0-9_-]{28}').'/view',
        ];
    }

    public function verified(): static
    {
        return $this->state(fn () => [
            'status' => 'verified',
            'completion_percentage' => 100,
        ]);
    }
}
