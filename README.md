# Kedai Rasa Kita — Sistem Informasi Manajemen Terintegrasi (TPS)

Aplikasi web **Transaction Processing System (TPS)** untuk studi kasus **Kedai Rasa Kita** (Proyek PBL Praktik Manajemen Sistem Informasi — Kelompok 7, Teknologi Informasi, Universitas Negeri Yogyakarta).

---

## 1. Teknologi (Stack)

- **Framework:** Laravel 13.x (PHP ≥ 8.3)
- **Database:** MySQL (InnoDB, `utf8mb4`, dijalankan melalui DBngin dan diperiksa dengan DBeaver)
- **Antarmuka:** Blade + Tailwind CSS v4 (Vite) + Vanilla JavaScript
- **Autentikasi:** Manual menggunakan model `Pengguna` (`Auth::attempt` / `Hash::check`) tanpa starter kit

---

## 2. Prasyarat & Instalasi (Mac + DBngin + DBeaver)

1. Pastikan layanan **MySQL** berjalan di **DBngin** (`127.0.0.1:3306`, user `root`, tanpa kata sandi).
2. Buat database `kedai_rasa_kita` (dan `kedai_rasa_kita_test` untuk pengujian otomatis) di **DBeaver** dengan charset `utf8mb4` dan collation `utf8mb4_unicode_ci`.
3. Salin konfigurasi lingkungan dan pasang dependensi:
   ```bash
   cp .env.example .env
   composer install
   npm install
   php artisan key:generate
   ```
4. Jalankan migrasi 15 tabel ERD beserta seeder data master simulasi:
   ```bash
   php artisan migrate:fresh --seed
   ```
5. Bangun aset antarmuka dan jalankan server aplikasi:
   ```bash
   npm run build
   php artisan serve
   ```
   Atau jalankan pengembangan sekaligus dengan `composer run dev`. Buka `http://127.0.0.1:8000`.

> **Catatan Tanggal Simulasi:** File `.env` menyertakan `TANGGAL_SIMULASI=2026-11-28` agar penomoran transaksi (`TRX-20261128-NNNN`) dan tampilan tanggal di layar sesuai dengan skenario simulasi pada laporan kelompok. Kosongkan nilai `TANGGAL_SIMULASI` bila ingin memakai tanggal sistem sesungguhnya.

---

## 3. Daftar Akun Uji (Seeder)

Seluruh akun menggunakan kata sandi yang sama: **`rasakita123`**

| Kode | Nama | Email | Peran | Status | Halaman Awal |
|---|---|---|---|---|---|
| U1 | Manajer Kedai | `manajer@kedairasakita.id` | `manajer` | Aktif | Daftar Transaksi (`/transaksi`) |
| U2 | Kasir 1 | `kasir1@kedairasakita.id` | `kasir` | Aktif | Transaksi Baru (`/transaksi/baru`) |
| U3 | Kasir 2 | `kasir2@kedairasakita.id` | `kasir` | Aktif | Transaksi Baru (`/transaksi/baru`) |
| U4 | Staf Dapur 1 | `dapur1@kedairasakita.id` | `staf_dapur` | Aktif | Antrean Pesanan (`/dapur`) |
| U5 | Staf Dapur 2 | `dapur2@kedairasakita.id` | `staf_dapur` | Aktif | Antrean Pesanan (`/dapur`) |
| U6 | Staf Gudang 1 | `gudang1@kedairasakita.id` | `staf_gudang` | Aktif | Stok & Kartu Mutasi (`/stok`) |
| U7 | Admin Sistem | `admin@kedairasakita.id` | `admin` | Aktif | Daftar Transaksi (`/transaksi`) |
| — | Kasir Nonaktif | `nonaktif@kedairasakita.id` | `kasir` | **Nonaktif** | Ditolak saat login (uji AB-26) |

---

## 4. Perintah Bantu & Pengujian

- **Mengatur saldo stok bahan baku untuk simulasi pengujian (UJ-06):**
  ```bash
  php artisan stok:atur B02 200 --keterangan="Kondisi uji UJ-06"
  ```
- **Menjalankan Feature Test otomatis:**
  ```bash
  php artisan test
  ```
