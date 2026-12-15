<x-layouts.staff title="Dashboard Petugas IT — SIBATIK">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Dashboard Petugas IT</h1>
        <p class="mt-1 text-sm text-slate-600">
            Ringkasan jumlah tiket pengaduan gangguan IT berdasarkan status dan kategori.
        </p>
    </div>

    {{-- Ringkasan Angka per Status --}}
    <section aria-label="Ringkasan tiket per status" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
            <div class="text-xs font-medium text-slate-500">Total Tiket</div>
            <div class="mt-2 text-3xl font-bold text-slate-900">{{ $totalTickets }}</div>
        </div>

        <div class="bg-white rounded-xl border border-amber-200 p-4 shadow-xs">
            <div class="text-xs font-medium text-amber-700">Menunggu</div>
            <div class="mt-2 text-3xl font-bold text-amber-900">{{ $statusCounts['menunggu'] }}</div>
        </div>

        <div class="bg-white rounded-xl border border-blue-200 p-4 shadow-xs">
            <div class="text-xs font-medium text-blue-700">Diproses</div>
            <div class="mt-2 text-3xl font-bold text-blue-900">{{ $statusCounts['diproses'] }}</div>
        </div>

        <div class="bg-white rounded-xl border border-emerald-200 p-4 shadow-xs">
            <div class="text-xs font-medium text-emerald-700">Selesai</div>
            <div class="mt-2 text-3xl font-bold text-emerald-900">{{ $statusCounts['selesai'] }}</div>
        </div>

        <div class="bg-white rounded-xl border border-red-200 p-4 shadow-xs col-span-2 sm:col-span-1">
            <div class="text-xs font-medium text-red-700">Ditolak</div>
            <div class="mt-2 text-3xl font-bold text-red-900">{{ $statusCounts['ditolak'] }}</div>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Rekap per Kategori --}}
        <section aria-label="Rekapitulasi per kategori" class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <h2 class="text-base font-semibold text-slate-900">Tiket per Kategori</h2>
            <p class="mt-0.5 text-xs text-slate-500">Distribusi laporan pada 6 kategori tetap.</p>

            <div class="mt-4 space-y-3.5">
                @foreach ($categories as $category)
                    @php
                        $pct = $totalTickets > 0 ? round(($category->tickets_count / $totalTickets) * 100) : 0;
                    @endphp
                    <div>
                        <div class="flex items-center justify-between text-sm mb-1 gap-2">
                            <span class="text-slate-700 truncate">{{ $category->name }}</span>
                            <span class="font-semibold text-slate-900 shrink-0">{{ $category->tickets_count }}</span>
                        </div>
                        <div class="h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full bg-blue-600" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Tiket Terbaru --}}
        <section aria-label="Tiket terbaru" class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between gap-4 mb-4">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Tiket Terbaru</h2>
                    <p class="mt-0.5 text-xs text-slate-500">10 laporan terakhir yang masuk ke sistem.</p>
                </div>
            </div>

            @if ($recentTickets->isEmpty())
                <p class="text-sm text-slate-500 py-8 text-center">Belum ada tiket pengaduan.</p>
            @else
                <div class="overflow-x-auto -mx-5 px-5">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead>
                            <tr class="text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                <th class="pb-3 pr-4">Nomor Tiket</th>
                                <th class="pb-3 pr-4">Pelapor &amp; Lokasi</th>
                                <th class="pb-3 pr-4">Kategori</th>
                                <th class="pb-3 pr-4">Status</th>
                                <th class="pb-3 text-right">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($recentTickets as $ticket)
                                <tr class="hover:bg-slate-50/80">
                                    <td class="py-3 pr-4 font-mono text-xs font-semibold text-slate-900 whitespace-nowrap">
                                        {{ $ticket->ticket_number }}
                                    </td>
                                    <td class="py-3 pr-4">
                                        <div class="font-medium text-slate-900">{{ $ticket->reporter_name }}</div>
                                        <div class="text-xs text-slate-500">{{ $ticket->room }}</div>
                                    </td>
                                    <td class="py-3 pr-4 text-slate-700 text-xs">
                                        {{ $ticket->category->name }}
                                    </td>
                                    <td class="py-3 pr-4 whitespace-nowrap">
                                        <x-status-badge :status="$ticket->status" />
                                    </td>
                                    <td class="py-3 text-right text-xs text-slate-500 whitespace-nowrap">
                                        {{ $ticket->created_at->format('d/m/Y H:i') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
</x-layouts.staff>
