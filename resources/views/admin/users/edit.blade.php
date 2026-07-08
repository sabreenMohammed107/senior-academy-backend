<x-admin-layout title="Manage Roles — {{ $user->name }}">
    <div class="max-w-xl bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <p class="text-sm text-slate-500 mb-6">{{ $user->email }}</p>

        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <span class="block text-sm font-medium text-slate-700 mb-2">Roles</span>
                <div class="space-y-2">
                    @foreach ($roles as $role)
                        <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm hover:bg-slate-50">
                            <input type="checkbox" name="roles[]" value="{{ $role->name }}"
                                   @checked(in_array($role->name, $selectedRoles, true))
                                   class="rounded border border-slate-300 accent-brand-600">
                            {{ $role->name }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2 transition">
                    Save
                </button>
                <a href="{{ route('admin.users.index') }}" class="rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium px-4 py-2 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-admin-layout>
