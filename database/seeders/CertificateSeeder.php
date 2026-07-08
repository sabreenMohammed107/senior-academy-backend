<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\InstructorReview;
use Illuminate\Database\Seeder;

class CertificateSeeder extends Seeder
{
    /** @var list<array{name: string, title: string, text: string}> */
    private const REVIEW_POOL = [
        ['name' => 'Dr. Sarah Chen', 'title' => 'Senior Laravel Instructor', 'text' => 'Demonstrated exceptional command of Laravel internals and consistently delivered production-ready code throughout the program.'],
        ['name' => 'Ahmed El-Masry', 'title' => 'Lead Software Architect', 'text' => 'One of the strongest system design thinkers in the cohort — trade-off analysis was consistently sharp and well-reasoned.'],
        ['name' => 'Michael Rodriguez', 'title' => 'DevOps Program Director', 'text' => 'Picked up Kubernetes orchestration and CI/CD pipelines faster than most engineers with years of experience.'],
        ['name' => 'Priya Nair', 'title' => 'Principal Backend Engineer', 'text' => 'Outstanding problem-solving skills and a genuine passion for clean architecture; a pleasure to mentor.'],
        ['name' => "James O'Connor", 'title' => 'Cloud Infrastructure Lead', 'text' => 'Consistently went beyond the syllabus, shipping side projects that reflected real production standards.'],
        ['name' => 'Laura Bianchi', 'title' => 'Full-Stack Curriculum Lead', 'text' => 'Sharp attention to detail and a natural ability to translate complex requirements into elegant, maintainable code.'],
    ];

    public function run(): void
    {
        $certificates = [
            [
                'certificate_code' => 'DERT-12294',
                'student_name' => 'Alex Jehaven',
                'course_title' => 'Advanced Full-Stack Laravel Development',
                'duration_weeks' => 14,
                'completion_percentage' => 100,
            ],
            [
                'certificate_code' => 'DERT-12295',
                'student_name' => 'Farah Nasser',
                'course_title' => 'Mastering System Design & Architecture',
                'duration_weeks' => 10,
                'completion_percentage' => 100,
            ],
            [
                'certificate_code' => 'DERT-12296',
                'student_name' => 'Daniel Osei',
                'course_title' => 'DevOps Engineering with AWS & Kubernetes',
                'duration_weeks' => 12,
                'completion_percentage' => 95,
            ],
            [
                'certificate_code' => 'DERT-12297',
                'student_name' => 'Mei Ling Tan',
                'course_title' => 'Advanced Full-Stack Laravel Development',
                'duration_weeks' => 14,
                'completion_percentage' => 100,
            ],
            [
                'certificate_code' => 'DERT-12298',
                'student_name' => 'Youssef Haddad',
                'course_title' => 'Mastering System Design & Architecture',
                'duration_weeks' => 10,
                'completion_percentage' => 98,
            ],
        ];

        foreach ($certificates as $index => $attributes) {
            if (Certificate::query()->where('certificate_code', $attributes['certificate_code'])->exists()) {
                continue;
            }

            $certificate = Certificate::factory()->create([
                ...$attributes,
                'academy_name' => 'Senior Academy',
                'status' => 'verified',
                'completion_date' => now()->subWeeks($attributes['duration_weeks'])->subDays($index * 3),
                'video_url' => 'https://example.com/interviews/'.strtolower($attributes['certificate_code']).'.mp4',
                'drive_url' => 'https://drive.google.com/file/d/'.strtolower($attributes['certificate_code']).'-demo/view',
            ]);

            $reviewerKeys = (array) array_rand(self::REVIEW_POOL, fake()->numberBetween(1, 2));

            foreach ($reviewerKeys as $key) {
                $reviewer = self::REVIEW_POOL[$key];

                InstructorReview::factory()->create([
                    'certificate_id' => $certificate->id,
                    'instructor_name' => $reviewer['name'],
                    'instructor_title' => $reviewer['title'],
                    'review_text' => $reviewer['text'],
                ]);
            }
        }
    }
}
