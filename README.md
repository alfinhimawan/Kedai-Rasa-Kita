# Kedai Rasa Kita — Sistem Informasi Manajemen Terintegrasi

Aplikasi web **Sistem Informasi Manajemen Terintegrasi Kedai Rasa Kita** (mencakup modul **TPS, OAS, KMS, dan MIS**) untuk Proyek PBL Praktik Manajemen Sistem Informasi — Kelompok 7, Teknologi Informasi, Universitas Negeri Yogyakarta.

---

## 1. Fitur yang Tersedia (Tahap 1 & Tahap 2)

1. **Autentikasi & Hak Akses 5 Peran (`KF01`, `KF02`):**
   - Login/logout manual (`Pengguna`), penolakan akun nonaktif (`AB-26`), pembatasan rute dengan middleware `peran` (`CekPeran`) dan kepemilikan transaksi dengan `TransaksiPolicy` (`403 Akses Ditolak`).
2. **Manajemen Data Master, Resep Terstruktur, & Pengguna (`KF03`–`KF06`):**
   - Pengelolaan Produk & Resep Terstruktur (`KMS → TPS Aliran F1`), Bahan Baku (`stok_saat_ini` terlindungi dari edit manual), Pemasok, Kategori Menu, serta Pengguna & Peran.
3. **Transaksi Penjualan & Validasi Stok Resep (`KF07`–`KF16`):**
   - Form input penjualan kasir dengan perhitungan ketersediaan porsi produk (`Tersedia`, `Menipis`, `Habis`), agregasi kebutuhan bahan lintas item, penguncian baris `lockForUpdate()` di dalam `DB::transaction()`, dan penomoran `TRX-YYYYMMDD-NNNN`.
   - Daftar & detail transaksi beserta timeline riwayat status (`log_status_transaksi`), fitur Tandai Selesai (oleh Kasir atau Staf Dapur melalui Antrean Order Slip Dapur `/dapur`), Ubah Metode Bayar/Catatan, dan Pembatalan Transaksi dengan pengembalian stok otomatis.
4. **Stok Bahan Baku & Kartu Mutasi (`KF17`):**
   - Pemantauan saldo stok 18 bahan baku, indikator `Aman`/`Menipis`, dan riwayat kartu mutasi (`penjualan`, `pembatalan`, `penerimaan`, `koreksi`) per bahan.
5. **Siklus Pembelian Bahan Baku (`KF18`–`KF20`, `KF26`):**
   - Pengajuan dokumen pembelian `PB-YYYYMMDD-NN` oleh Staf Gudang (termasuk pengisian otomatis dari daftar stok menipis), persetujuan/penolakan dengan catatan oleh Manajer, dan pencatatan penerimaan barang yang menambah saldo stok serta mencatat harga beli aktual.
6. **Nota Pelanggan, Order Slip Dapur, & Lihat Resep KMS (`KF21`, `PN1`):**
   - Struk Nota Pembayaran Pelanggan (`DP1`, dengan cap `DIBATALKAN` untuk transaksi batal), Order Slip Dapur (`DP2`, tanpa harga) siap cetak (`window.print()`), dan halaman Lihat Resep Produk bagi Staf Dapur.
7. **Dashboard Manajemen MIS (`KF25`, `KF27`):**
   - Menampilkan 5 indikator manajerial (`LM1` Penjualan & pendapatan hari ini, `LM2` Grafik SVG tren pendapatan harian, `LM3` Produk terlaris, `LM4` Stok menipis, `LM5` Ringkasan pembelian) dengan filter periode (`Hari ini`, `7 hari terakhir`, `30 hari terakhir`).

---

## 2. Teknologi (Stack)

- **Framework:** Laravel 13.x (PHP ≥ 8.3)
- **Database:** MySQL (InnoDB, `utf8mb4`, dijalankan melalui DBngin dan diperiksa dengan DBeaver)
- **Antarmuka:** Blade + Tailwind CSS v4 (Vite) + Vanilla JavaScript
- **Autentikasi:** Manual menggunakan model `Pengguna` tanpa starter kit

---

## 3. Prasyarat & Instalasi (Mac + DBngin + DBeaver)

1. Pastikan layanan **MySQL** berjalan di **DBngin** (`127.0.0.1:3306`, user `root`, tanpa kata sandi).
2. Buat database `kedai_rasa_kita` (dan `kedai_rasa_kita_test` untuk pengujian otomatis) di **DBeaver** dengan charset `utf8mb4` dan collation `utf8mb4_unicode_ci`.
3. Salin file konfigurasi lingkungan:
   ```bash
   cp .env.example .env
   ```
4. Buka `.env` lalu isi bagian koneksi database (`DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=kedai_rasa_kita`, `DB_USERNAME=root`, `DB_PASSWORD=`) serta `APP_NAME="Kedai Rasa Kita"` dan `APP_URL=http://localhost:8000`.
5. Pasang dependensi backend dan frontend, lalu bangun aset antarmuka:
   ```bash
   composer install
   npm install && npm run build
   ```
6. Buat kunci aplikasi, jalankan migrasi beserta seeder data master, lalu jalankan server aplikasi:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
   Buka `http://localhost:8000` (atau `http://127.0.0.1:8000`).

> **Catatan Tanggal Simulasi:** Nilai `TANGGAL_SIMULASI` dikosongkan secara bawaan agar aplikasi berjalan *real-time* (WIB / `Asia/Jakarta`). Isi `TANGGAL_SIMULASI=2026-11-28` di `.env` hanya bila ingin menjalankan skenario simulasi tanggal pada laporan kelompok.

---

## 4. Daftar Akun Uji (Seeder)

Seluruh akun menggunakan kata sandi yang sama: **`rasakita123`**

| Kode | Nama | Email | Peran | Status | Halaman Awal |
|---|---|---|---|---|---|
| U1 | Budi Santoso | `manajer@kedairasakita.id` | `manajer` | Aktif | Dashboard Manajemen (`/dashboard`) |
| U2 | Siti Rahmawati | `kasir1@kedairasakita.id` | `kasir` | Aktif | Transaksi Baru (`/transaksi/baru`) |
| U3 | Rizky Pratama | `kasir2@kedairasakita.id` | `kasir` | Aktif | Transaksi Baru (`/transaksi/baru`) |
| U4 | Dimas Saputra | `dapur1@kedairasakita.id` | `staf_dapur` | Aktif | Antrean Pesanan (`/dapur`) |
| U5 | Lestari Putri | `dapur2@kedairasakita.id` | `staf_dapur` | Aktif | Antrean Pesanan (`/dapur`) |
| U6 | Hendra Wijaya | `gudang1@kedairasakita.id` | `staf_gudang` | Aktif | Stok & Kartu Mutasi (`/stok`) |
| U7 | Andi Nugroho | `admin@kedairasakita.id` | `admin` | Aktif | Dashboard Manajemen (`/dashboard`) |
| — | Rina Kartika | `nonaktif@kedairasakita.id` | `kasir` | **Nonaktif** | Ditolak saat login (uji AB-26) |

---

## 5. Perintah Bantu & Pengujian

- **Mengatur saldo stok bahan baku untuk simulasi pengujian (`UJ-06`, `UJ-15`):**
  ```bash
  php artisan stok:atur B02 200 --keterangan="Kondisi uji UJ-06"
  ```
- **Menjalankan seluruh Feature Test otomatis (Tahap 1 & Tahap 2):**
  ```bash
  php artisan test
  ```
