<x-admin-layout title="Courses">
    <div class="flex items-center justify-between mb-6">
        <p class="text-sm text-slate-500">{{ $courses->total() }} course(s)</p>
        <a href="{{ route('admin.courses.create') }}" class="rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2 transition">
            + New Course
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-left">
                <tr>
                    <th class="px-6 py-3 font-medium">Title</th>
                    <th class="px-6 py-3 font-medium">Level</th>
                    <th class="px-6 py-3 font-medium">Lectures</th>
                    <th class="px-6 py-3 font-medium">Students</th>
                    <th class="px-6 py-3 font-medium text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($courses as $course)
                    <tr>
                        <td class="px-6 py-4 font-medium text-slate-900">{{ $course->title }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ $course->level }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ $course->lectures_count }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ $course->students_count }}</td>
                        <td class="px-6 py-4 text-right space-x-3">
                            <a href="{{ route('admin.courses.edit', $course) }}" class="text-brand-600 hover:text-brand-800 font-medium">Edit</a>
                            <form action="{{ route('admin.courses.destroy', $course) }}" method="POST" class="inline" onsubmit="return confirm('Delete this course?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-8 text-center text-slate-400">No courses yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $courses->links() }}</div>
</x-admin-layout>
