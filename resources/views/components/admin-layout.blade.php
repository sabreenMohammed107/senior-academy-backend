@props(['title' => null])
<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Dashboard' }} · Senior Academy Admin</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('imgs/logo/senior academy - final - logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased text-ink-800">
<div class="min-h-full flex">
    {{-- Sidebar --}}
    <aside class="hidden lg:flex lg:flex-col w-64 shrink-0 bg-white border-r border-slate-200">
        <div class="h-20 flex items-center px-6 border-b border-slate-100">
            <img src="{{ asset('imgs/logo/senior academy - final - logo.png') }}" alt="Senior Academy"
                 class="h-10 w-auto object-contain">
        </div>
        <nav class="flex-1 px-3 py-4 space-y-1 text-sm overflow-y-auto">
            @php($navLink = fn (string $route, string $label, string $icon) =>
                ['active' => request()->routeIs($route.'*'), 'label' => $label, 'icon' => $icon, 'route' => $route])

            @foreach ([
                $navLink('admin.dashboard', 'Dashboard', '🏠'),
                $navLink('admin.certificates.', 'Certificates', '🎓'),
                $navLink('admin.courses.', 'Courses', '📚'),
            ] as $link)
                <a href="{{ $link['route'] === 'admin.dashboard' ? route('admin.dashboard') : route($link['route'].'index') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium transition {{ $link['active'] ? 'bg-brand-600 text-white' : 'text-ink-700 hover:bg-slate-100' }}">
                    <span>{{ $link['icon'] }}</span> {{ $link['label'] }}
                </a>
            @endforeach

            <div class="pt-4 mt-4 border-t border-slate-100 text-xs font-semibold uppercase tracking-wider text-slate-400 px-3">
                Content
            </div>
            <a href="{{ route('admin.site-content.edit', 'about') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium transition {{ request()->routeIs('admin.site-content.edit') && request()->route('section') === 'about' ? 'bg-brand-600 text-white' : 'text-ink-700 hover:bg-slate-100' }}">
                <span>ℹ️</span> About Us
            </a>
            <a href="{{ route('admin.site-content.edit', 'contact') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium transition {{ request()->routeIs('admin.site-content.edit') && request()->route('section') === 'contact' ? 'bg-brand-600 text-white' : 'text-ink-700 hover:bg-slate-100' }}">
                <span>✉️</span> Contact Us
            </a>

            @canany(['manage-roles', 'manage-users'])
                <div class="pt-4 mt-4 border-t border-slate-100 text-xs font-semibold uppercase tracking-wider text-slate-400 px-3">
                    Access Control
                </div>
            @endcanany
            @can('manage-roles')
                <a href="{{ route('admin.roles.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium transition {{ request()->routeIs('admin.roles.*') || request()->routeIs('admin.permissions.*') ? 'bg-brand-600 text-white' : 'text-ink-700 hover:bg-slate-100' }}">
                    <span>🛡️</span> Roles & Permissions
                </a>
            @endcan
            @can('manage-users')
                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium transition {{ request()->routeIs('admin.users.*') ? 'bg-brand-600 text-white' : 'text-ink-700 hover:bg-slate-100' }}">
                    <span>👥</span> Staff Users
                </a>
            @endcan
        </nav>
        <div class="p-4 border-t border-slate-100 text-xs text-slate-400">
            &copy; {{ date('Y') }} Senior Academy
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 flex items-center justify-between gap-4 px-4 sm:px-6 bg-white border-b border-slate-200">
            <div class="flex items-center gap-3 min-w-0">
                <img src="{{ asset('imgs/logo/senior academy - final - logo.png') }}" alt="Senior Academy"
                     class="h-7 w-auto object-contain lg:hidden shrink-0">
                <h1 class="text-lg font-semibold text-ink-900 truncate">{{ $title ?? 'Dashboard' }}</h1>
            </div>
            <div class="flex items-center gap-4 shrink-0">
                <span class="text-sm text-slate-500 hidden sm:inline">{{ auth()->user()?->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm font-medium text-slate-500 hover:text-brand-600 transition">
                        Log out
                    </button>
                </form>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-8">
            @if (session('status'))
                <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-lg border border-brand-200 bg-brand-50 px-4 py-3 text-sm text-brand-700">
                    <p class="font-medium mb-1">Please fix the following:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>
