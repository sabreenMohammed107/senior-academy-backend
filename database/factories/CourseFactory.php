<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Course> */
class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        return [
            'title' => ucfirst(fake()->words(4, true)),
            'level' => fake()->randomElement(['Beginner', 'Intermediate', 'Advanced']),
            'lectures_count' => fake()->numberBetween(20, 80),
            'students_count' => fake()->numberBetween(100, 3000),
            'syllabus_path' => null,
            'cover_image' => null,
        ];
    }
}
