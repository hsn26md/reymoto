# Reymoto — Showroom & Katalog Motor Bekas

Aplikasi web showroom dan manajemen penjualan motor bekas **Reymoto** berbasis **Laravel 12** (PHP 8.2+). Mencakup etalase katalog publik, alur booking & pemilihan metode pembayaran, tiket hubungi admin, serta panel back-office dengan Role-Based Access Control (RBAC).

---

## Fitur Utama

### Katalog & Pemesanan Publik
- **Katalog Motor** (`/`): Filter berdasarkan merek (`Honda`, `Yamaha`, `Kawasaki`, `Suzuki`), pencarian kata kunci, dan pengurutan (terbaru, harga terendah/tertinggi, tahun terbaru, kilometer terendah).
- **Detail Unit** (`/motor/{slug}`): Informasi spesifikasi lengkap (odometer, transmisi, kapasitas mesin, status pajak, kelengkapan surat STNK/BPKB/Faktur, galeri foto, serta rekomendasi unit serupa).
- **Alur Booking & Pembayaran** (`/booking/{slug}`): Formulir pemesanan jadwal kunjungan/pembelian dengan validasi nomor WhatsApp, pembuatan kode booking & invoice otomatis (`RM-XXXX`), pemilihan metode pembayaran (`QRIS`, `Transfer BCA`, `Transfer Mandiri`), dan halaman konfirmasi selesai.
- **Hubungi Admin** (`/hubungi-admin`): Pembuatan tiket pertanyaan pelanggan (`RYM-XXXXX`) yang terhubung ke unit terkait.

### Panel Admin (`/admin`)
Dilengkapi middleware `EnsureAdminActive` (`admin.active`) dengan pembagian hak akses:
- **Unit & Stok** (`/admin/unit`): Tambah, ubah, hapus unit motor, unggah foto unit, serta pembaruan otomatis status & harga ke katalog publik.
- **Transaksi & Pemesanan** (`/admin/transaksi`): Monitoring status booking (`Menunggu Pembayaran`, `Dikonfirmasi`, `Dibatalkan`), konfirmasi pembayaran (otomatis menandai unit sebagai `Terjual`), pembatalan pesanan, dan ekspor CSV (`rekap-transaksi-reymoto.csv`).
- **Laporan & Keuangan** (`/admin/laporan`): Ringkasan omzet, modal, profit, margin, valuasi stok aktif, tren penjualan, dan ekspor CSV (`laporan-keuangan-reymoto.csv`) — khusus Pemilik atau staf dengan izin `can_view_finance`.
- **Manajemen Pengguna** (`/admin/pengguna`): Kelola akun admin/staf, status aktif/non-aktif, serta hak akses granular (`can_manage_units`, `can_manage_transactions`, `can_view_finance`) — khusus Pemilik (`pemilik`).

---

## Teknologi

- **Backend**: PHP ^8.2, Laravel ^12.0
- **Frontend**: Blade Templates, CSS (`public/css/reymoto.css`), Vite ^7.0, Tailwind CSS ^4.0
- **Database**: MySQL / SQLite (konfigurasi via `.env`)

---

## Cara Menjalankan Lokal

1. **Clone repository**
   ```bash
   git clone https://github.com/hsn26md/reymoto.git
   cd reymoto
   ```

2. **Install dependensi**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database pada file `.env` (default `.env.example` menggunakan SQLite, atau ubah ke MySQL sesuai kebutuhan).

4. **Migrasi & Seeder database**
   ```bash
   php artisan migrate --seed
   ```

5. **Jalankan server pengembangan**
   ```bash
   php artisan serve
   ```
   Akses aplikasi di `http://127.0.0.1:8000` dan panel admin di `http://127.0.0.1:8000/admin/login`.

---

## Akun Demo (Hasil Seeder)

| Role | Email | Password | Keterangan |
| :--- | :--- | :--- | :--- |
| Pemilik (`pemilik`) | `owner@reymoto.id` | `password123` | Akses penuh seluruh modul |
| Admin (`admin`) | `dimas.admin@reymoto.id` | `password123` | Akses Unit & Transaksi |
| Admin (`admin`) | `siti.kasir@reymoto.id` | `password123` | Status non-aktif (contoh akun suspended) |

> **Catatan:** Untuk penggunaan production, pastikan mengganti password default seeder, menonaktifkan `APP_DEBUG=false` di `.env`, dan menghapus informasi akun demo pada halaman login admin.

---

## Lisensi

Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
