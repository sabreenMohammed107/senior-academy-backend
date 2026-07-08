<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'level' => ['required', 'string', 'max:100'],
            'lectures_count' => ['required', 'integer', 'min:0'],
            'students_count' => ['required', 'integer', 'min:0'],
            'syllabus' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }
}
