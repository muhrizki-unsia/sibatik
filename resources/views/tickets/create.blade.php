<x-layouts.public title="Form Pengaduan IT — SIBATIK">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 sm:p-7">
        <div class="mb-6">
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900">
                Form Pengaduan Gangguan IT
            </h1>
            <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">
                Khusus guru dan tenaga kependidikan sekolah. Isi formulir di bawah ini tanpa perlu login untuk mendapatkan nomor tiket penanganan.
            </p>
            <div class="mt-3 rounded-lg bg-amber-50 border border-amber-200 px-3.5 py-2.5 text-xs text-amber-800">
                Catatan: Gangguan non-IT seperti listrik, AC, dan lampu tidak termasuk layanan ini dan dapat dilaporkan ke bagian sarana-prasarana.
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700" role="alert">
                <p class="font-semibold">Periksa kembali isian formulir:</p>
                <ul class="mt-1.5 list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('tickets.store') }}" class="space-y-4" novalidate>
            @csrf

            <div>
                <label for="reporter_name" class="block text-sm font-medium text-slate-700 mb-1">
                    Nama Pelapor <span class="text-red-600">*</span>
                </label>
                <input
                    id="reporter_name"
                    name="reporter_name"
                    type="text"
                    required
                    maxlength="100"
                    value="{{ old('reporter_name') }}"
                    placeholder="Contoh: Ibu Sari Wulandari"
                    class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('reporter_name') ? 'border-red-400 bg-red-50/30' : 'border-slate-300 bg-white' }}"
                >
                @error('reporter_name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="room" class="block text-sm font-medium text-slate-700 mb-1">
                    Ruangan / Lokasi <span class="text-red-600">*</span>
                </label>
                <input
                    id="room"
                    name="room"
                    type="text"
                    required
                    maxlength="100"
                    value="{{ old('room') }}"
                    placeholder="Contoh: Lab Komputer 1 atau Kelas XI IPA 2"
                    class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('room') ? 'border-red-400 bg-red-50/30' : 'border-slate-300 bg-white' }}"
                >
                @error('room')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="category_id" class="block text-sm font-medium text-slate-700 mb-1">
                    Kategori Gangguan <span class="text-red-600">*</span>
                </label>
                <select
                    id="category_id"
                    name="category_id"
                    required
                    class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('category_id') ? 'border-red-400 bg-red-50/30' : 'border-slate-300 bg-white' }}"
                >
                    <option value="">-- Pilih kategori gangguan --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1">
                    Deskripsi Gangguan <span class="text-red-600">*</span>
                </label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    required
                    maxlength="2000"
                    placeholder="Jelaskan kendala yang dialami secara singkat dan jelas, misalnya PC nomor 5 tidak menyala."
                    class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('description') ? 'border-red-400 bg-red-50/30' : 'border-slate-300 bg-white' }}"
                >{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="reporter_contact" class="block text-sm font-medium text-slate-700 mb-1">
                    Kontak <span class="text-slate-400 font-normal">(opsional)</span>
                </label>
                <input
                    id="reporter_contact"
                    name="reporter_contact"
                    type="text"
                    maxlength="100"
                    value="{{ old('reporter_contact') }}"
                    placeholder="Nomor WhatsApp atau ekstensi ruangan"
                    class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('reporter_contact') ? 'border-red-400 bg-red-50/30' : 'border-slate-300 bg-white' }}"
                >
                <p class="mt-1 text-xs text-slate-500">Hanya digunakan petugas IT bila perlu konfirmasi tambahan dan tidak ditampilkan di halaman pelacakan.</p>
                @error('reporter_contact')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2">
                <button
                    type="submit"
                    class="w-full rounded-lg bg-blue-600 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition cursor-pointer"
                >
                    Kirim Pengaduan
                </button>
            </div>
        </form>
    </div>
</x-layouts.public>
