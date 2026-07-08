<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\InstructorReview */
class InstructorReviewResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'instructor_name' => $this->instructor_name,
            'instructor_title' => $this->instructor_title,
            'review_text' => $this->review_text,
            'photo_url' => $this->photoUrl(),
        ];
    }
}
