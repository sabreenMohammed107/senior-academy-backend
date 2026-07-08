<?php

namespace App\Models;

use Database\Factories\CertificateFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'certificate_code',
    'student_name',
    'course_title',
    'academy_name',
    'completion_percentage',
    'completion_date',
    'duration_weeks',
    'status',
    'video_url',
    'drive_url',
])]
#[UseFactory(CertificateFactory::class)]
class Certificate extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'completion_percentage' => 'integer',
            'completion_date' => 'date',
            'duration_weeks' => 'integer',
        ];
    }

    public function instructorReviews(): HasMany
    {
        return $this->hasMany(InstructorReview::class);
    }

    /**
     * The admin uploads the certificate PDF to Google Drive themselves and
     * pastes the shareable link here — there is no file upload or Drive
     * API integration on our side.
     */
    public function pdfUrl(): ?string
    {
        return $this->drive_url;
    }

    public function isVerified(): bool
    {
        return $this->status === 'verified';
    }
}
