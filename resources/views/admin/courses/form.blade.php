<x-admin-layout title="{{ $course->exists ? 'Edit Course' : 'New Course' }}">
    <div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <form method="POST"
              action="{{ $course->exists ? route('admin.courses.update', $course) : route('admin.courses.store') }}"
              enctype="multipart/form-data" class="space-y-6">
            @csrf
            @if ($course->exists) @method('PUT') @endif

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Course Title</label>
                <input type="text" name="title" value="{{ old('title', $course->title) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Level</label>
                    <input type="text" name="level" value="{{ old('level', $course->level) }}" placeholder="Beginner" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Lectures</label>
                    <input type="number" name="lectures_count" min="0" value="{{ old('lectures_count', $course->lectures_count ?? 0) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Enrolled Students</label>
                    <input type="number" name="students_count" min="0" value="{{ old('students_count', $course->students_count ?? 0) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Syllabus (PDF)</label>
                    <input type="file" name="syllabus" accept="application/pdf"
                           class="w-full text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:text-brand-700 file:px-4 file:py-2 file:text-sm file:font-medium">
                    @if ($course->exists && $course->syllabus_path)
                        <a href="{{ $course->syllabusUrl() }}" target="_blank" class="text-xs text-brand-600 hover:underline mt-1 inline-block">View current syllabus</a>
                    @endif
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Cover Image</label>
                    <input type="file" name="cover" accept="image/*"
                           class="w-full text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:text-brand-700 file:px-4 file:py-2 file:text-sm file:font-medium">
                    @if ($course->exists && $course->cover_image)
                        <img src="{{ $course->coverImageUrl() }}" class="mt-2 h-16 rounded-lg object-cover">
                    @endif
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2 transition">
                    Save
                </button>
                <a href="{{ route('admin.courses.index') }}" class="rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium px-4 py-2 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-admin-layout>
