<?php

namespace App\Models;

use Database\Factories\CourseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'title',
    'level',
    'lectures_count',
    'students_count',
    'syllabus_path',
    'cover_image',
])]
#[UseFactory(CourseFactory::class)]
class Course extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'lectures_count' => 'integer',
            'students_count' => 'integer',
        ];
    }

    public function syllabusUrl(): ?string
    {
        return $this->syllabus_path ? Storage::disk('public')->url($this->syllabus_path) : null;
    }

    public function coverImageUrl(): ?string
    {
        return $this->cover_image ? Storage::disk('public')->url($this->cover_image) : null;
    }
}
