<x-admin-layout title="{{ $role->exists ? 'Edit Role' : 'New Role' }}">
    <div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <form method="POST" action="{{ $role->exists ? route('admin.roles.update', $role) : route('admin.roles.store') }}" class="space-y-6">
            @csrf
            @if ($role->exists) @method('PUT') @endif

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Role name</label>
                <input id="name" name="name" type="text" value="{{ old('name', $role->name) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
            </div>

            <div>
                <span class="block text-sm font-medium text-slate-700 mb-2">Permissions</span>
                <div class="grid grid-cols-2 gap-2">
                    @foreach ($permissions as $permission)
                        <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm hover:bg-slate-50">
                            <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                   @checked(in_array($permission->name, $selectedPermissions, true))
                                   class="rounded border border-slate-300 accent-brand-600">
                            {{ $permission->name }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2 transition">
                    Save
                </button>
                <a href="{{ route('admin.roles.index') }}" class="rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium px-4 py-2 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-admin-layout>
