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
        <aside id="admin-sidebar" aria-label="Navigasi admin" class="bg-slate-900 text-slate-200 flex-shrink-0 flex-col">
            <div class="h-16 shrink-0 px-4 flex items-center justify-between border-b border-slate-800">
                <div class="sidebar-brand flex items-center gap-3 font-bold text-white tracking-tight">
                    <span aria-hidden="true" class="grid size-8 place-items-center rounded-lg bg-white text-sm text-slate-900">S</span>
                    <span class="sidebar-label">Spatium Admin</span>
                </div>
                <button type="button" id="sidebar-compact" class="hidden md:grid size-11 shrink-0 place-items-center rounded-lg hover:bg-slate-800 text-white"
                        aria-label="Perkecil sidebar" aria-expanded="true" aria-controls="admin-sidebar">
                    <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 6l-6 6 6 6"/>
                    </svg>
                    <span><x-icon name="menu" /></span>
                </button>
                <button type="button" id="sidebar-close" class="md:hidden size-10 text-2xl" aria-label="Tutup menu">&times;</button>
            </div>
            <nav aria-label="Menu utama" class="flex-1 p-4 space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/60' }}">
                    <x-icon name="home" /> <span class="sidebar-label">Dashboard</span>
                </a>
                <a href="{{ route('admin.rooms.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.rooms.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/60' }}">
                    <x-icon name="room" /> <span class="sidebar-label">Manajemen Ruangan</span>
                </a>
                <a href="{{ route('admin.patrons.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.patrons.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/60' }}">
                    <x-icon name="people" /> <span class="sidebar-label">Manajemen Peminjam</span>
                </a>
                <a href="{{ route('admin.borrowings.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.borrowings.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/60' }}">
                    <x-icon name="calendar" /> <span class="sidebar-label">Peminjaman</span>
                </a>
                @if($currentAdmin?->isSuperAdmin())
                    <div class="sidebar-group pt-4 pb-1 px-3 text-xs uppercase tracking-wider text-slate-400 font-semibold">Super Admin</div>
                    <a href="{{ route('admin.buildings.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.buildings.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/60' }}">
                        <x-icon name="building" /> <span class="sidebar-label">Manajemen Gedung</span>
                    </a>
                    <a href="{{ route('admin.admins.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.admins.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/60' }}">
                        <x-icon name="shield" /> <span class="sidebar-label">Manajemen Admin</span>
                    </a>
                @endif
            </nav>
            <div class="p-4 border-t border-slate-800 text-xs text-slate-400">
                <div class="sidebar-label block font-semibold text-slate-200 break-words">{{ $currentAdmin?->nama }}</div>
                <div class="sidebar-label">{{ $currentAdmin?->peran->label() }}</div>
                @if($currentAdmin?->building)
                    <div class="sidebar-label mt-0.5 text-slate-400">{{ $currentAdmin->building->nama }}</div>
                @endif
                <form method="POST" action="{{ route('admin.logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 w-full min-h-11 text-left px-3 py-1.5 rounded bg-slate-800 hover:bg-rose-700 text-slate-200 transition">
                        <x-icon name="logout" /> <span class="sidebar-label">Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div id="sidebar-overlay" hidden aria-hidden="true" class="fixed inset-0 z-30 bg-slate-950/50"></div>
        <div id="sidebar-tip" hidden aria-hidden="true" class="fixed z-50 rounded-lg bg-slate-900 px-3 py-2 text-sm text-white shadow-lg"></div>
        <div id="admin-content" class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-slate-200 px-3 sm:px-6 gap-2 flex items-center justify-between">
                <button type="button" id="sidebar-toggle" class="grid md:hidden size-11 shrink-0 place-items-center rounded-lg hover:bg-slate-100" aria-label="Menu admin" aria-expanded="false" aria-controls="admin-sidebar"><x-icon name="menu" /></button>
                <h1 class="flex-1 text-base sm:text-lg font-semibold text-slate-900">@yield('header', 'Dashboard')</h1>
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
