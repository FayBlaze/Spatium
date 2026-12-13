<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Katalog Ruangan') - BRMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('public.rooms.index') }}" class="flex items-center gap-2 font-semibold text-slate-900">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-900 text-white text-sm font-bold">BR</span>
                <span>BRMS Katalog Ruangan</span>
            </a>
            <nav class="flex items-center gap-4 text-sm">
                <a href="{{ route('public.rooms.index') }}" class="text-slate-600 hover:text-slate-900 font-medium">Katalog</a>
                @auth('admin')
                    <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 rounded-lg bg-slate-900 text-white font-medium hover:bg-slate-800">Dashboard Admin</a>
                @else
                    <a href="{{ route('admin.login') }}" class="px-3.5 py-2 rounded-lg border border-slate-300 text-slate-700 font-medium hover:bg-slate-100">Login Admin</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 py-6 text-center text-xs text-slate-500">
        Building &amp; Room Management System (BRMS) &mdash; Informasi Ketersediaan Ruangan
    </footer>
</body>
</html>