<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Spatium Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen">
    @php($currentAdmin = auth('admin')->user())
    <div class="min-h-screen flex">
        <aside id="admin-sidebar" class="w-64 bg-slate-900 text-slate-200 flex-shrink-0 hidden md:flex flex-col">
            <div class="h-16 px-6 flex items-center border-b border-slate-800">
                <a href="{{ route('admin.dashboard') }}" class="font-bold text-white tracking-tight">Spatium Admin</a>
            </div>
            <nav class="flex-1 p-4 space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/60' }}">
                    <x-icon name="home" /> Dashboard
                </a>
                <a href="{{ route('admin.rooms.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.rooms.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/60' }}">
                    <x-icon name="room" /> Manajemen Ruangan
                </a>
                <a href="{{ route('admin.patrons.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.patrons.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/60' }}">
                    <x-icon name="people" /> Manajemen Patron
                </a>
                <a href="{{ route('admin.borrowings.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.borrowings.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/60' }}">
                    <x-icon name="calendar" /> Peminjaman
                </a>
                @if($currentAdmin?->isSuperAdmin())
                    <div class="pt-4 pb-1 px-3 text-xs uppercase tracking-wider text-slate-500 font-semibold">Super Admin</div>
                    <a href="{{ route('admin.buildings.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.buildings.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/60' }}">
                        <x-icon name="building" /> Manajemen Gedung
                    </a>
                    <a href="{{ route('admin.admins.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.admins.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/60' }}">
                        <x-icon name="shield" /> Manajemen Admin
                    </a>
                @endif
            </nav>
            <div class="p-4 border-t border-slate-800 text-xs text-slate-400">
                <div class="font-semibold text-slate-200">{{ $currentAdmin?->nama }}</div>
                <div>{{ $currentAdmin?->peran->label() }}</div>
                @if($currentAdmin?->building)
                    <div class="mt-0.5 text-slate-400">{{ $currentAdmin->building->nama }}</div>
                @endif
                <form method="POST" action="{{ route('admin.logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-1.5 rounded bg-slate-800 hover:bg-rose-700 text-slate-200 transition">
                        <x-icon name="logout" /> Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-slate-200 px-3 sm:px-6 gap-2 flex items-center justify-between">
                <button type="button" class="md:hidden p-2" aria-label="Menu admin" aria-expanded="false" aria-controls="admin-sidebar"><x-icon name="menu" /></button>
                <h1 class="text-lg font-semibold text-slate-900">@yield('header', 'Dashboard')</h1>
                <div class="flex items-center gap-3 text-sm">
                    <a href="{{ route('public.rooms.index') }}" target="_blank" class="text-slate-600 hover:text-slate-900" aria-label="Lihat Katalog Publik"><x-icon name="external" /><span class="hidden sm:inline">Lihat Katalog Publik</span></a>
                </div>
            </header>

            <main class="flex-1 p-6 space-y-6">
                <x-alert />
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>