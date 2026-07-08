<x-admin-layout title="Roles & Permissions">
    <div class="flex items-center justify-between mb-6">
        <div class="flex gap-2 text-sm">
            <span class="font-semibold text-slate-900 border-b-2 border-brand-600 pb-2">Roles</span>
            <a href="{{ route('admin.permissions.index') }}" class="text-slate-400 pb-2 hover:text-slate-700">Permissions</a>
        </div>
        <a href="{{ route('admin.roles.create') }}" class="rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2 transition">
            + New Role
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-left">
                <tr>
                    <th class="px-6 py-3 font-medium">Role</th>
                    <th class="px-6 py-3 font-medium">Permissions</th>
                    <th class="px-6 py-3 font-medium text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($roles as $role)
                    <tr>
                        <td class="px-6 py-4 font-medium text-slate-900">{{ $role->name }}</td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1">
                                @forelse ($role->permissions as $permission)
                                    <span class="rounded-full bg-slate-100 text-slate-600 text-xs px-2.5 py-1">{{ $permission->name }}</span>
                                @empty
                                    <span class="text-slate-400 text-xs">No permissions</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right space-x-3">
                            <a href="{{ route('admin.roles.edit', $role) }}" class="text-brand-600 hover:text-brand-800 font-medium">Edit</a>
                            <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="inline" onsubmit="return confirm('Delete this role?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-6 py-8 text-center text-slate-400">No roles yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $roles->links() }}</div>
</x-admin-layout>
