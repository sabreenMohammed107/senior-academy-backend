<?php

namespace Database\Factories;

use App\Models\Certificate;
use App\Models\InstructorReview;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<InstructorReview> */
class InstructorReviewFactory extends Factory
{
    protected $model = InstructorReview::class;

    public function definition(): array
    {
        return [
            'certificate_id' => Certificate::factory(),
            'instructor_name' => fake()->randomElement([
                'Dr. Sarah Chen',
                'Ahmed El-Masry',
                'Michael Rodriguez',
                'Priya Nair',
                "James O'Connor",
                'Laura Bianchi',
            ]),
            'instructor_title' => fake()->randomElement([
                'Senior Laravel Instructor',
                'Lead Software Architect',
                'DevOps Program Director',
                'Principal Backend Engineer',
                'Cloud Infrastructure Lead',
                'Full-Stack Curriculum Lead',
            ]),
            'review_text' => fake()->randomElement([
                'Demonstrated exceptional command of Laravel internals and consistently delivered production-ready code throughout the program.',
                'One of the strongest system design thinkers in the cohort — trade-off analysis was consistently sharp and well-reasoned.',
                'Picked up Kubernetes orchestration and CI/CD pipelines faster than most engineers with years of experience.',
                'Outstanding problem-solving skills and a genuine passion for clean architecture; a pleasure to mentor.',
                'Consistently went beyond the syllabus, shipping side projects that reflected real production standards.',
                'Sharp attention to detail and a natural ability to translate complex requirements into elegant, maintainable code.',
            ]),
        ];
    }
}
