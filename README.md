# SIBATIK

SIBATIK (Sistem Bantuan TIK) adalah aplikasi web sederhana untuk pengaduan dan manajemen layanan IT di lingkungan sekolah. Proyek ini dikerjakan oleh Kelompok 2 kelas IF 704 untuk mata kuliah PPPTIK Universitas Siber Asia.

## Fitur

Tahap awal (prototipe):
- Form pengaduan gangguan IT tanpa login untuk guru dan tenaga kependidikan, lengkap dengan validasi input dan 6 kategori gangguan.
- Pembuatan nomor tiket unik secara otomatis dengan format `TKT-YYYYMMDD-XXXX` dan halaman konfirmasi.
- Login dan logout khusus petugas IT tanpa registrasi publik.
- Dashboard petugas IT berisi ringkasan jumlah tiket per status, per kategori, dan daftar tiket terbaru.

Rencana tahap lanjutan:
- Halaman pelacakan tiket publik berdasarkan nomor tiket tanpa menampilkan data pribadi pelapor.
- Pengelolaan detail tiket, perubahan 4 status (Menunggu, Diproses, Selesai, Ditolak), serta pencatatan solusi atau alasan penolakan.
- Grafik statistik dashboard dan pembatasan pengiriman formulir (rate limit).

## Teknologi

- PHP 8.4+ dan Laravel 13
- Blade dan Tailwind CSS (Vite)
- MySQL / MariaDB

## Cara Menjalankan di Lokal

1. Salin file konfigurasi environment dan sesuaikan kredensial database MySQL:
   ```bash
   cp .env.example .env
   ```
2. Pasang dependensi PHP dan frontend:
   ```bash
   composer install
   npm install
   npm run build
   ```
3. Generate application key, jalankan migrasi, dan isi data simulasi awal:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```
4. Jalankan server pengembangan:
   ```bash
   php artisan serve
   ```

Akun petugas IT simulasi hasil seeder:
- Email: `petugas@sibatik.test`
- Password: `petugas123`

## Pengujian

Jalankan seluruh pengujian otomatis dengan perintah berikut:

```bash
php artisan test
```
