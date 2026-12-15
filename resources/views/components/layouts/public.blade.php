@props(['title' => 'SIBATIK — Sistem Bantuan TIK Sekolah'])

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
        <div class="max-w-2xl mx-auto px-4 py-4 flex items-center justify-between gap-4">
            <a href="{{ route('tickets.create') }}" class="flex items-center gap-3">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-blue-600 text-white font-bold text-lg">
                    S
                </span>
                <div>
                    <div class="font-bold text-base leading-tight text-slate-900">SIBATIK</div>
                    <div class="text-xs text-slate-500">Lapor Mudah, Tangani Cepat</div>
                </div>
            </a>

            <nav class="flex items-center gap-3 text-sm">
                @if (Route::has('tickets.track'))
                    <a href="{{ route('tickets.track') }}" class="text-slate-600 hover:text-blue-600 font-medium">
                        Lacak Tiket
                    </a>
                @endif
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-slate-700 hover:bg-slate-100 font-medium">
                        Petugas IT
                    </a>
                @endif
            </nav>
        </div>
    </header>

    <main class="flex-1 w-full max-w-2xl mx-auto px-4 py-6 sm:py-8">
        {{ $slot }}
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="max-w-2xl mx-auto px-4 py-4 text-center text-xs text-slate-500">
            SIBATIK &middot; Sistem Pengaduan dan Manajemen Layanan IT Sekolah
        </div>
    </footer>
</body>
</html>
