<x-layouts.public title="Login Petugas IT — SIBATIK">
    <div class="max-w-md mx-auto bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
        <div class="mb-6">
            <h1 class="text-xl font-bold text-slate-900">Login Petugas IT</h1>
            <p class="mt-1 text-sm text-slate-600">
                Masuk untuk melihat ringkasan dan mengelola laporan gangguan IT sekolah.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4" novalidate>
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">
                    Email
                </label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    required
                    autofocus
                    autocomplete="email"
                    value="{{ old('email') }}"
                    placeholder="petugas@sibatik.test"
                    class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('email') ? 'border-red-400 bg-red-50/30' : 'border-slate-300 bg-white' }}"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">
                    Password
                </label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                    class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('password') ? 'border-red-400 bg-red-50/30' : 'border-slate-300 bg-white' }}"
                >
            </div>

            <div class="pt-1">
                <button
                    type="submit"
                    class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition cursor-pointer"
                >
                    Masuk
                </button>
            </div>
        </form>

        <div class="mt-5 pt-4 border-t border-slate-100 text-center">
            <a href="{{ route('tickets.create') }}" class="text-xs font-medium text-slate-500 hover:text-blue-600">
                &larr; Kembali ke Form Pengaduan
            </a>
        </div>
    </div>
</x-layouts.public>
