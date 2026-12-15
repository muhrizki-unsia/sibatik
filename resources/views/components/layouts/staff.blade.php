@props(['title' => 'Panel Petugas — SIBATIK'])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @fonts
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased flex flex-col">
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3.5 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="{{ route('staff.dashboard') }}" class="flex items-center gap-2.5">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-blue-600 text-white font-bold text-base">
                        S
                    </span>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-base leading-tight text-slate-900">SIBATIK</span>
                            <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[11px] font-medium text-slate-600">Petugas IT</span>
                        </div>
                        <div class="text-xs text-slate-500">Lapor Mudah, Tangani Cepat</div>
                    </div>
                </a>

                <nav class="flex items-center gap-1 text-sm">
                    <a
                        href="{{ route('staff.dashboard') }}"
                        class="rounded-lg px-3 py-1.5 font-medium {{ request()->routeIs('staff.dashboard') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100' }}"
                    >
                        Dashboard
                    </a>
                    <a
                        href="{{ route('tickets.create') }}"
                        class="rounded-lg px-3 py-1.5 font-medium text-slate-600 hover:bg-slate-100"
                    >
                        Form Publik
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-3 text-sm">
                <span class="text-slate-600 hidden sm:inline">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100 transition cursor-pointer"
                    >
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-8">
        {{ $slot }}
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 text-center text-xs text-slate-500">
            SIBATIK &middot; Panel Petugas IT Sekolah
        </div>
    </footer>
</body>
</html>
