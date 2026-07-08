<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            [
                'title' => 'Advanced Full-Stack Laravel Development',
                'level' => 'Advanced',
                'lectures_count' => 60,
                'students_count' => 2500,
            ],
            [
                'title' => 'Mastering System Design & Architecture',
                'level' => 'Advanced',
                'lectures_count' => 45,
                'students_count' => 1800,
            ],
            [
                'title' => 'DevOps Engineering with AWS & Kubernetes',
                'level' => 'Intermediate',
                'lectures_count' => 52,
                'students_count' => 1200,
            ],
        ];

        foreach ($courses as $attributes) {
            Course::query()->firstOrCreate(
                ['title' => $attributes['title']],
                $attributes
            );
        }
    }
}
