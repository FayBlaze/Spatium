<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Katalog Ruangan') - Spatium</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body id="top" class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('public.rooms.index') }}" class="flex items-center gap-2 font-semibold text-slate-900">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-900 text-white text-sm font-bold">S</span>
                <span>Spatium</span>
            </a>
            <nav class="flex items-center gap-4 text-sm">
                <a href="{{ asset('storage/Template-Peminjaman.pdf') }}" download class="text-slate-600 hover:text-slate-900 font-medium">Download Template Peminjaman</a>
            </nav>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <x-alert />
        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-wrap items-center justify-between gap-3 text-sm text-slate-600">
            <p>&copy; {{ now()->year }} <strong class="text-slate-900">Spatium</strong>. All rights reserved.</p>
            <a href="#top" class="font-medium hover:underline">Kembali ke atas &uarr;</a>
        </div>
    </footer>
</body>
</html>
