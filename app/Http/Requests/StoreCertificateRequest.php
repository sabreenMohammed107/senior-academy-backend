<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCertificateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-certificates') ?? false;
    }

    public function rules(): array
    {
        return [
            'certificate_code' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:certificates,certificate_code'],
            'student_name' => ['required', 'string', 'max:255'],
            'course_title' => ['required', 'string', 'max:255'],
            'academy_name' => ['required', 'string', 'max:255'],
            'completion_percentage' => ['required', 'integer', 'min:0', 'max:100'],
            'completion_date' => ['required', 'date'],
            'duration_weeks' => ['required', 'integer', 'min:1', 'max:520'],
            'status' => ['required', 'in:verified,pending'],
            'video_url' => ['nullable', 'url', 'max:2048'],
            // The admin uploads the PDF to Google Drive themselves and
            // pastes the shareable link here — no file upload.
            'drive_url' => ['required', 'url', 'max:2048'],
            'reviews' => ['nullable', 'array'],
            'reviews.*.instructor_name' => ['required_with:reviews', 'string', 'max:255'],
            'reviews.*.instructor_title' => ['required_with:reviews', 'string', 'max:255'],
            'reviews.*.review_text' => ['required_with:reviews', 'string', 'max:5000'],
            'reviews.*.photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }
}
