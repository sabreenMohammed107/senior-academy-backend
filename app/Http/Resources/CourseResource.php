<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Course */
class CourseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'level' => $this->level,
            'lectures_count' => $this->lectures_count,
            'students_count' => $this->students_count,
            'syllabus_url' => $this->syllabusUrl(),
            'cover_image_url' => $this->coverImageUrl(),
        ];
    }
}
