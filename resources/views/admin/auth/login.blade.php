<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin - Spatium</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-100 text-slate-900 antialiased p-4">
    <main class="m-auto w-full max-w-md overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <header class="relative overflow-hidden bg-slate-900 px-6 py-6 sm:px-8 text-white">
            <svg aria-hidden="true" class="absolute bottom-0 right-0 h-full" viewBox="0 0 160 124" fill="none" stroke="#526986">
                <path fill="#172943" d="M8 124V78l64-24 66 26v44Z"/>
                <path d="M8 92l64-24v56M8 107l64-24M24 72v52m16-58v58m16-64v64"/>
                <path fill="#243e62" d="M64 124V40l62-24 46 18v90Z"/>
                <path fill="#142641" d="M126 16v108h46V34Z"/>
                <path d="M64 58l62-24 46 18M64 76l62-24 46 18M64 94l62-24 46 18M64 112l62-24 46 18M80 34v90m15-96v96m15-102v102m32-102v102"/>
            </svg>
            <div class="relative flex items-center gap-2 font-semibold">
                <span aria-hidden="true" class="grid size-8 place-items-center rounded-lg bg-white text-sm font-bold text-slate-900">S</span>
                Spatium
            </div>
            <h1 class="relative mt-4 text-2xl font-bold tracking-tight">Masuk admin</h1>
        </header>

        <div class="space-y-6 p-6 sm:p-8">
            @if ($errors->any())
                <div id="login-error" role="alert" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900">
                    <strong>Gagal masuk</strong>
                    @foreach ($errors->all() as $message)
                        <p>{{ $message }}</p>
                    @endforeach
                </div>
            @else
                <x-alert />
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-5"
                  @if ($errors->any()) aria-describedby="login-error" @endif>
                @csrf
                <div>
                    <label for="login-email" class="mb-2 block text-sm font-medium">Alamat email</label>
                    <div class="relative">
                        <svg aria-hidden="true" class="pointer-events-none absolute left-3 top-1/2 size-5 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m4 7 8 6 8-6"/>
                        </svg>
                        <input id="login-email" type="email" name="email" value="{{ old('email') }}"
                               autocomplete="username" autocapitalize="none" required autofocus
                               class="h-12 w-full rounded-lg pl-11! text-base">
                    </div>
                </div>
                <div>
                    <label for="login-password" class="mb-2 block text-sm font-medium">Kata sandi</label>
                    <div class="relative">
                        <svg aria-hidden="true" class="pointer-events-none absolute left-3 top-1/2 size-5 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                            <rect x="4" y="10" width="16" height="11" rx="2"/>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3m-4 4v3"/>
                        </svg>
                        <input id="login-password" type="password" name="password" required autocomplete="current-password"
                               class="h-12 w-full rounded-lg pl-11! pr-12! text-base">
                        <button hidden type="button" data-password-toggle aria-controls="login-password"
                                aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi"
                                class="absolute inset-y-0 right-0 w-12 rounded-lg text-slate-600 hover:text-slate-950">
                            <svg aria-hidden="true" class="mx-auto size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                                <path d="M2 12Q12-3 22 12Q12 27 2 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                                <path data-eye-slash d="M3 3l18 18" visibility="hidden"/>
                            </svg>
                        </button>
                    </div>
                </div>
                <label class="inline-flex cursor-pointer items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="remember" class="size-4 accent-slate-900">
                    Ingat saya
                </label>
                <button type="submit" class="h-12 w-full rounded-lg bg-slate-900 text-sm font-semibold text-white hover:bg-slate-800">
                    Masuk
                </button>
            </form>
            <div class="border-t border-slate-200 pt-5 text-center">
                <a href="{{ route('public.rooms.index') }}" class="text-sm text-slate-600 hover:text-slate-900 hover:underline">&larr; Kembali ke katalog publik</a>
            </div>
        </div>
    </main>
</body>
</html>
