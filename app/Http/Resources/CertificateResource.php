<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Certificate */
class CertificateResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'certificate_code' => $this->certificate_code,
            'student_name' => $this->student_name,
            'course_title' => $this->course_title,
            'academy_name' => $this->academy_name,
            'completion_percentage' => $this->completion_percentage,
            'completion_date' => $this->completion_date?->toDateString(),
            'duration_weeks' => $this->duration_weeks,
            'status' => $this->status,
            'is_verified' => $this->isVerified(),
            'video_url' => $this->video_url,
            // The admin-provided Google Drive shareable link.
            'pdf_url' => $this->pdfUrl(),
            'instructor_reviews' => InstructorReviewResource::collection($this->whenLoaded('instructorReviews')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
