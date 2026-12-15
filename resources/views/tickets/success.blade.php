<x-layouts.public title="Laporan Berhasil Dikirim — SIBATIK">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 sm:p-8 text-center">
        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
            </svg>
        </div>

        <h1 class="mt-4 text-xl sm:text-2xl font-bold text-slate-900">
            Laporan Berhasil Dikirim
        </h1>
        <p class="mt-1.5 text-sm text-slate-600">
            Pengaduan Anda sudah tercatat di sistem. Simpan nomor tiket berikut untuk memantau status penanganan.
        </p>

        <div class="mt-6 rounded-xl bg-blue-50 border border-blue-200 p-4 sm:p-5">
            <div class="text-xs font-medium uppercase tracking-wider text-blue-700">
                Nomor Tiket Anda
            </div>
            <div id="ticket-number" class="mt-1.5 font-mono text-2xl sm:text-3xl font-bold tracking-wide text-blue-950 select-all">
                {{ $ticket->ticket_number }}
            </div>
            <button
                type="button"
                id="copy-ticket-btn"
                onclick="copyTicketNumber()"
                class="mt-3 inline-flex items-center justify-center rounded-lg bg-white border border-blue-300 px-3.5 py-1.5 text-xs font-medium text-blue-700 hover:bg-blue-100 transition cursor-pointer"
            >
                Salin Nomor Tiket
            </button>
        </div>

        <dl class="mt-6 divide-y divide-slate-200 rounded-xl border border-slate-200 text-left text-sm">
            <div class="flex justify-between gap-4 px-4 py-3">
                <dt class="text-slate-500">Kategori</dt>
                <dd class="font-medium text-slate-900 text-right">{{ $ticket->category->name }}</dd>
            </div>
            <div class="flex justify-between gap-4 px-4 py-3">
                <dt class="text-slate-500">Ruangan / Lokasi</dt>
                <dd class="font-medium text-slate-900 text-right">{{ $ticket->room }}</dd>
            </div>
            <div class="flex justify-between gap-4 px-4 py-3">
                <dt class="text-slate-500">Status Saat Ini</dt>
                <dd>
                    <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">
                        {{ ucfirst($ticket->status) }}
                    </span>
                </dd>
            </div>
            <div class="flex justify-between gap-4 px-4 py-3">
                <dt class="text-slate-500">Waktu Lapor</dt>
                <dd class="font-medium text-slate-900 text-right">{{ $ticket->created_at->format('d/m/Y H:i') }} WIB</dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-col sm:flex-row gap-3 justify-center">
            <a
                href="{{ route('tickets.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 transition"
            >
                Buat Laporan Baru
            </a>
        </div>
    </div>

    <script>
        function copyTicketNumber() {
            const text = document.getElementById('ticket-number').textContent.trim();
            const btn = document.getElementById('copy-ticket-btn');
            if (navigator.clipboard) {
                navigator.clipboard.writeText(text).then(() => {
                    btn.textContent = 'Nomor Tiket Tersalin';
                    setTimeout(() => { btn.textContent = 'Salin Nomor Tiket'; }, 2000);
                });
            }
        }
    </script>
</x-layouts.public>
