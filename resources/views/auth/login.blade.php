<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login · Senior Academy</title>
    <link rel="icon" href="{{ asset('imgs/logo/senior academy - final - logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-ink-950 flex items-center justify-center px-4">
    <div class="w-full max-w-sm">
        <div class="text-center mb-8">
            <img src="{{ asset('imgs/logo/senior academy - final - logo.png') }}" alt="Senior Academy"
                 class="h-14 w-auto object-contain mx-auto mb-4 rounded-lg bg-white p-2">
            <p class="text-slate-400 text-sm">Administration Panel</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-8">
            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-brand-200 bg-brand-50 px-4 py-3 text-sm text-brand-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-ink-700 mb-1">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-ink-700 mb-1">Password</label>
                    <input id="password" name="password" type="password" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                </div>
                <label class="flex items-center gap-2 text-sm text-ink-700">
                    <input type="checkbox" name="remember" class="rounded border border-slate-300 accent-brand-600">
                    Remember me
                </label>
                <button type="submit"
                        class="w-full rounded-lg bg-brand-600 hover:bg-brand-700 text-white font-medium py-2.5 transition">
                    Sign in
                </button>
            </form>
        </div>
    </div>
</body>
</html>
