<x-admin-layout title="Dashboard">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach ([
            ['label' => 'Total Certificates', 'value' => $certificatesCount, 'color' => 'bg-brand-600'],
            ['label' => 'Verified', 'value' => $verifiedCount, 'color' => 'bg-emerald-600'],
            ['label' => 'Pending', 'value' => $pendingCount, 'color' => 'bg-amber-500'],
            ['label' => 'Courses', 'value' => $coursesCount, 'color' => 'bg-sky-600'],
        ] as $stat)
            <div class="rounded-2xl bg-white shadow-sm border border-slate-200 p-6">
                <div class="w-10 h-10 rounded-lg {{ $stat['color'] }} mb-4"></div>
                <p class="text-3xl font-bold text-slate-900">{{ $stat['value'] }}</p>
                <p class="text-sm text-slate-500 mt-1">{{ $stat['label'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-8 rounded-2xl bg-white shadow-sm border border-slate-200 p-6">
        <h2 class="font-semibold text-slate-900 mb-2">Quick actions</h2>
        <div class="flex flex-wrap gap-3 mt-4">
            <a href="{{ route('admin.certificates.create') }}" class="rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2 transition">
                + New Certificate
            </a>
            <a href="{{ route('admin.courses.create') }}" class="rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium px-4 py-2 transition">
                + New Course
            </a>
        </div>
    </div>
</x-admin-layout>
