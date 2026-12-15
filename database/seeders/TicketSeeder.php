<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'name');
        $petugas = User::where('email', 'petugas@sibatik.test')->first();

        $samples = [
            // Menunggu (4 tiket)
            [
                'days_ago' => 0,
                'reporter_name' => 'Ibu Sari Wulandari',
                'room' => 'Lab Komputer 1',
                'reporter_contact' => '081200000101',
                'category' => 'Komputer dan Laptop',
                'description' => 'PC nomor 5 tidak menyala meskipun kabel daya sudah terpasang dengan benar.',
                'status' => Ticket::STATUS_MENUNGGU,
                'resolution_note' => null,
            ],
            [
                'days_ago' => 0,
                'reporter_name' => 'Pak Hendra Wijaya',
                'room' => 'Kelas XI IPA 2',
                'reporter_contact' => null,
                'category' => 'Proyektor dan Perangkat Presentasi',
                'description' => 'Proyektor tidak menampilkan gambar saat dihubungkan ke kabel HDMI laptop.',
                'status' => Ticket::STATUS_MENUNGGU,
                'resolution_note' => null,
            ],
            [
                'days_ago' => 1,
                'reporter_name' => 'Ibu Ratna Dewi',
                'room' => 'Ruang Tata Usaha',
                'reporter_contact' => '081200000103',
                'category' => 'Printer dan Scanner',
                'description' => 'Printer Epson di meja administrasi menarik kertas miring dan sering macet.',
                'status' => Ticket::STATUS_MENUNGGU,
                'resolution_note' => null,
            ],
            [
                'days_ago' => 1,
                'reporter_name' => 'Pak Agus Prasetyo',
                'room' => 'Ruang Guru Lantai 2',
                'reporter_contact' => null,
                'category' => 'Jaringan dan Internet',
                'description' => 'Sinyal Wi-Fi guru di lantai 2 sering terputus sejak pagi.',
                'status' => Ticket::STATUS_MENUNGGU,
                'resolution_note' => null,
            ],

            // Diproses (3 tiket)
            [
                'days_ago' => 2,
                'reporter_name' => 'Ibu Lina Kartika',
                'room' => 'Perpustakaan',
                'reporter_contact' => '081200000105',
                'category' => 'Aplikasi dan Akun',
                'description' => 'Tidak bisa login ke aplikasi katalog perpustakaan, muncul pesan sesi kadaluarsa.',
                'status' => Ticket::STATUS_DIPROSES,
                'resolution_note' => null,
            ],
            [
                'days_ago' => 2,
                'reporter_name' => 'Pak Dedi Kurniawan',
                'room' => 'Lab Komputer 2',
                'reporter_contact' => '081200000106',
                'category' => 'Jaringan dan Internet',
                'description' => 'Tiga komputer di baris belakang tidak mendapatkan koneksi jaringan LAN.',
                'status' => Ticket::STATUS_DIPROSES,
                'resolution_note' => null,
            ],
            [
                'days_ago' => 3,
                'reporter_name' => 'Ibu Maya Puspita',
                'room' => 'Ruang BK',
                'reporter_contact' => null,
                'category' => 'Komputer dan Laptop',
                'description' => 'Laptop dinas berjalan sangat lambat saat membuka aplikasi pengolahan nilai.',
                'status' => Ticket::STATUS_DIPROSES,
                'resolution_note' => null,
            ],

            // Selesai (3 tiket)
            [
                'days_ago' => 4,
                'reporter_name' => 'Pak Bambang Sutrisno',
                'room' => 'Ruang Tata Usaha',
                'reporter_contact' => '081200000108',
                'category' => 'Printer dan Scanner',
                'description' => 'Hasil cetak surat keterangan bergaris dan tinta hitam sangat pudar.',
                'status' => Ticket::STATUS_SELESAI,
                'resolution_note' => 'Dilakukan head cleaning dan pengisian ulang tinta hitam; hasil cetak kembali normal.',
            ],
            [
                'days_ago' => 5,
                'reporter_name' => 'Ibu Nurul Hidayah',
                'room' => 'Kelas X IPS 1',
                'reporter_contact' => null,
                'category' => 'Proyektor dan Perangkat Presentasi',
                'description' => 'Layar proyektor tampak buram dan posisi tampilan terbalik.',
                'status' => Ticket::STATUS_SELESAI,
                'resolution_note' => 'Pengaturan proyeksi dikembalikan ke mode ceiling dan fokus lensa disesuaikan.',
            ],
            [
                'days_ago' => 6,
                'reporter_name' => 'Pak Rudi Hartono',
                'room' => 'Aula Sekolah',
                'reporter_contact' => '081200000110',
                'category' => 'Lainnya',
                'description' => 'Kabel audio dari laptop ke speaker aula tidak mengeluarkan suara saat rapat.',
                'status' => Ticket::STATUS_SELESAI,
                'resolution_note' => 'Kabel AUX rusak diganti dengan kabel baru dan diuji bersama mikrofon aula.',
            ],

            // Ditolak (2 tiket)
            [
                'days_ago' => 3,
                'reporter_name' => 'Ibu Tuti Handayani',
                'room' => 'Kelas XII IPA 1',
                'reporter_contact' => null,
                'category' => 'Lainnya',
                'description' => 'AC di ruang kelas tidak dingin dan meneteskan air ke lantai.',
                'status' => Ticket::STATUS_DITOLAK,
                'resolution_note' => 'Gangguan AC termasuk urusan sarana-prasarana, bukan layanan IT. Silakan laporkan ke bagian sarpras.',
            ],
            [
                'days_ago' => 5,
                'reporter_name' => 'Tes Sistem',
                'room' => 'Ruang Uji',
                'reporter_contact' => null,
                'category' => 'Aplikasi dan Akun',
                'description' => 'Coba kirim laporan tes saja.',
                'status' => Ticket::STATUS_DITOLAK,
                'resolution_note' => 'Laporan tidak valid (percobaan pengiriman tanpa kendala IT nyata).',
            ],
        ];

        foreach ($samples as $sample) {
            $createdAt = Carbon::now()->subDays($sample['days_ago'])->setTime(9, 30);
            $isHandled = $sample['status'] !== Ticket::STATUS_MENUNGGU;
            $isResolved = in_array($sample['status'], [Ticket::STATUS_SELESAI, Ticket::STATUS_DITOLAK], true);

            Ticket::create([
                'ticket_number' => Ticket::generateTicketNumber($createdAt),
                'category_id' => $categories[$sample['category']],
                'handled_by' => $isHandled ? $petugas?->id : null,
                'reporter_name' => $sample['reporter_name'],
                'room' => $sample['room'],
                'reporter_contact' => $sample['reporter_contact'],
                'description' => $sample['description'],
                'status' => $sample['status'],
                'resolution_note' => $sample['resolution_note'],
                'resolved_at' => $isResolved ? $createdAt->copy()->addHours(3) : null,
                'created_at' => $createdAt,
                'updated_at' => $isResolved ? $createdAt->copy()->addHours(3) : $createdAt,
            ]);
        }
    }
}
