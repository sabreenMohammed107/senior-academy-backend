@php
    $initialReviews = old('reviews', collect($reviews)->map(fn ($r) => is_array($r) ? $r : [
        'instructor_name' => $r->instructor_name,
        'instructor_title' => $r->instructor_title,
        'review_text' => $r->review_text,
        'photo_url' => $r->photoUrl(),
    ])->all());

    if (empty($initialReviews)) {
        $initialReviews = [['instructor_name' => '', 'instructor_title' => '', 'review_text' => '', 'photo_url' => null]];
    }
@endphp

<x-admin-layout title="{{ $certificate->exists ? 'Edit Certificate' : 'New Certificate' }}">
    <form method="POST"
          action="{{ $certificate->exists ? route('admin.certificates.update', $certificate) : route('admin.certificates.store') }}"
          enctype="multipart/form-data"
          class="space-y-8"
          x-data="{ reviews: {{ Illuminate\Support\Js::from($initialReviews) }} }">
        @csrf
        @if ($certificate->exists) @method('PUT') @endif

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Certificate Code</label>
                <input type="text" name="certificate_code" value="{{ old('certificate_code', $certificate->certificate_code) }}" placeholder="DERT-12294" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                    @foreach (['pending' => 'Pending', 'verified' => 'Verified'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $certificate->status ?? 'pending') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Student Name</label>
                <input type="text" name="student_name" value="{{ old('student_name', $certificate->student_name) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Course Title</label>
                <input type="text" name="course_title" value="{{ old('course_title', $certificate->course_title) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Academy Name</label>
                <input type="text" name="academy_name" value="{{ old('academy_name', $certificate->academy_name ?? 'Senior Academy - Spmeer & Soft Line') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Interview Video URL</label>
                <input type="url" name="video_url" value="{{ old('video_url', $certificate->video_url) }}" placeholder="https://..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Completion Percentage</label>
                <input type="number" name="completion_percentage" min="0" max="100" value="{{ old('completion_percentage', $certificate->completion_percentage ?? 100) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Duration (Weeks)</label>
                <input type="number" name="duration_weeks" min="1" value="{{ old('duration_weeks', $certificate->duration_weeks ?? 14) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Completion Date</label>
                <input type="date" name="completion_date"
                       value="{{ old('completion_date', optional($certificate->completion_date)->format('Y-m-d')) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Google Drive Link (Certificate PDF)</label>
                <input type="url" name="drive_url" value="{{ old('drive_url', $certificate->drive_url) }}"
                       placeholder="https://drive.google.com/file/d/..." required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                <p class="text-xs mt-1 text-slate-500">
                    Upload the PDF to Google Drive, set sharing to "Anyone with the link", then paste the shareable link here.
                </p>
                @if ($certificate->exists && $certificate->pdfUrl())
                    <a href="{{ $certificate->pdfUrl() }}" target="_blank" class="text-xs text-brand-600 hover:underline mt-1 inline-block">
                        Open current PDF
                    </a>
                @endif
            </div>
        </div>

        {{-- Instructor Reviews Repeater --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-slate-900">Instructor Reviews</h2>
                <button type="button" @click="reviews.push({ instructor_name: '', instructor_title: '', review_text: '', photo_url: null })"
                        class="rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium px-3 py-1.5 transition">
                    + Add review
                </button>
            </div>

            <template x-for="(review, index) in reviews" :key="index">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 border border-slate-200 rounded-xl p-4 mb-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">Instructor Name</label>
                        <input type="text" :name="`reviews[${index}][instructor_name]`" x-model="review.instructor_name" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">Instructor Title</label>
                        <input type="text" :name="`reviews[${index}][instructor_title]`" x-model="review.instructor_title" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-slate-500 mb-1">Review Text</label>
                        <textarea :name="`reviews[${index}][review_text]`" x-model="review.review_text" rows="2" required
                                  class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30"></textarea>
                    </div>
                    <div class="sm:col-span-2 flex items-center gap-3">
                        <img :src="review.photo_url" x-show="review.photo_url" class="h-12 w-12 rounded-full object-cover border border-slate-200">
                        <div class="flex-1">
                            <label class="block text-xs font-medium text-slate-500 mb-1">Instructor Photo</label>
                            <input type="file" :name="`reviews[${index}][photo]`" accept="image/*"
                                   class="w-full text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:text-slate-700 file:px-3 file:py-1.5 file:text-xs file:font-medium">
                            <p class="text-[11px] text-slate-400 mt-1">Auto-resized to 400×400 WebP on save.</p>
                        </div>
                    </div>
                    <div class="sm:col-span-2 text-right">
                        <button type="button" @click="reviews.splice(index, 1)" x-show="reviews.length > 1"
                                class="text-red-600 hover:text-red-800 text-xs font-medium">
                            Remove
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2 transition">
                Save Certificate
            </button>
            <a href="{{ route('admin.certificates.index') }}" class="rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium px-4 py-2 transition">
                Cancel
            </a>
        </div>
    </form>
</x-admin-layout>
