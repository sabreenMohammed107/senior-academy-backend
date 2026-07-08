<x-admin-layout title="Certificates">
    <div class="flex items-center justify-between mb-6">
        <p class="text-sm text-slate-500">{{ $certificates->total() }} certificate(s)</p>
        <a href="{{ route('admin.certificates.create') }}" class="rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2 transition">
            + New Certificate
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-left">
                <tr>
                    <th class="px-6 py-3 font-medium">Code</th>
                    <th class="px-6 py-3 font-medium">Student</th>
                    <th class="px-6 py-3 font-medium">Course</th>
                    <th class="px-6 py-3 font-medium">Progress</th>
                    <th class="px-6 py-3 font-medium">Reviews</th>
                    <th class="px-6 py-3 font-medium">Status</th>
                    <th class="px-6 py-3 font-medium text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($certificates as $certificate)
                    <tr>
                        <td class="px-6 py-4 font-mono text-xs text-slate-900">{{ $certificate->certificate_code }}</td>
                        <td class="px-6 py-4 font-medium text-slate-900">{{ $certificate->student_name }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ $certificate->course_title }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ $certificate->completion_percentage }}%</td>
                        <td class="px-6 py-4 text-slate-500">{{ $certificate->instructor_reviews_count }}</td>
                        <td class="px-6 py-4">
                            <span class="rounded-full text-xs px-2.5 py-1 {{ $certificate->status === 'verified' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                                {{ ucfirst($certificate->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-3">
                            <a href="{{ route('admin.certificates.edit', $certificate) }}" class="text-brand-600 hover:text-brand-800 font-medium">Edit</a>
                            <form action="{{ route('admin.certificates.destroy', $certificate) }}" method="POST" class="inline" onsubmit="return confirm('Delete this certificate?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-8 text-center text-slate-400">No certificates yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $certificates->links() }}</div>
</x-admin-layout>
