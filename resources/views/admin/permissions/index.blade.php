<x-admin-layout title="Roles & Permissions">
    <div class="flex items-center justify-between mb-6">
        <div class="flex gap-2 text-sm">
            <a href="{{ route('admin.roles.index') }}" class="text-slate-400 pb-2 hover:text-slate-700">Roles</a>
            <span class="font-semibold text-slate-900 border-b-2 border-brand-600 pb-2">Permissions</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 text-left">
                    <tr>
                        <th class="px-6 py-3 font-medium">Permission</th>
                        <th class="px-6 py-3 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($permissions as $permission)
                        <tr>
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $permission->name }}</td>
                            <td class="px-6 py-4 text-right">
                                <form action="{{ route('admin.permissions.destroy', $permission) }}" method="POST" onsubmit="return confirm('Delete this permission?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="px-6 py-8 text-center text-slate-400">No permissions yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="p-4">{{ $permissions->links() }}</div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 h-fit">
            <h2 class="font-semibold text-slate-900 mb-4">New permission</h2>
            <form method="POST" action="{{ route('admin.permissions.store') }}" class="space-y-4">
                @csrf
                <input type="text" name="name" placeholder="e.g. manage-certificates" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                <button type="submit" class="w-full rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2 transition">
                    Create
                </button>
            </form>
        </div>
    </div>
</x-admin-layout>
