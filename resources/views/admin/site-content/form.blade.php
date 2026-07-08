@php
    $labels = [
        'about_heading' => ['label' => 'Heading', 'type' => 'text'],
        'about_sub_logo' => ['label' => 'Sub Logo', 'type' => 'text'],
        'about_body' => ['label' => 'Body', 'type' => 'textarea'],
        'about_mission' => ['label' => 'Mission Statement', 'type' => 'textarea'],
        'contact_sub_title' => ['label' => 'Sub Title', 'type' => 'text'],
        'contact_email' => ['label' => 'Contact Email', 'type' => 'text'],
        'contact_phone' => ['label' => 'Contact Phone', 'type' => 'text'],
        'contact_address' => ['label' => 'Address', 'type' => 'textarea'],
        'social_facebook' => ['label' => 'Facebook URL', 'type' => 'text'],
        'social_twitter' => ['label' => 'Twitter / X URL', 'type' => 'text'],
        'social_linkedin' => ['label' => 'LinkedIn URL', 'type' => 'text'],
    ];
@endphp

<x-admin-layout title="{{ ucfirst($section) }} Us">
    <div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <form method="POST" action="{{ route('admin.site-content.update', $section) }}" class="space-y-6">
            @csrf
            @method('PUT')

            @foreach ($keys as $key)
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">{{ $labels[$key]['label'] ?? $key }}</label>
                    @if (($labels[$key]['type'] ?? 'text') === 'textarea')
                        <textarea name="{{ $key }}" rows="4"
                                  class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">{{ old($key, $values[$key] ?? '') }}</textarea>
                    @else
                        <input type="text" name="{{ $key }}" value="{{ old($key, $values[$key] ?? '') }}"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                    @endif
                </div>
            @endforeach

            <button type="submit" class="rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2 transition">
                Save Changes
            </button>
        </form>
    </div>
</x-admin-layout>
