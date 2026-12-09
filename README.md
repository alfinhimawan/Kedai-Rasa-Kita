# Kedai Rasa Kita — Sistem Informasi Manajemen Terintegrasi

Aplikasi web **Sistem Informasi Manajemen Terintegrasi Kedai Rasa Kita** mencakup empat subsistem lengkap (**TPS, OAS, KMS, dan MIS** — 27/27 kebutuhan fungsional / 100%) untuk Proyek PBL Praktik Manajemen Sistem Informasi — Kelompok 7, Teknologi Informasi, Universitas Negeri Yogyakarta.

---

## 1. Fitur Berdasarkan Subsistem

### Umum (Autentikasi & Hak Akses — `KF01`, `KF02`)
- Login/logout manual menggunakan model `Pengguna` (tanpa starter kit), penolakan akun nonaktif (`AB-26`), pembatasan menu & rute 5 peran lewat middleware `peran` (`CekPeran`), serta kebijakan kepemilikan berbasis Policy (`TransaksiPolicy`, `ArtikelPengetahuanPolicy`, `LaporanHarianPolicy`) dengan halaman `403 Akses Ditolak`.
- Navigasi sidebar berkategori tanpa fitur nonaktif, pencarian cepat global (`Ctrl/⌘ + K`), dan panel notifikasi operasional per peran.

### TPS — Transaction Processing System (`KF03`–`KF20`, `KF26`)
- **Data Master & Resep Terstruktur (`KF03`–`KF06`):** Manajemen Kategori Menu, Produk & Resep (`resep_bahan`), Bahan Baku (saldo stok terlindungi dari edit manual), Pemasok, serta Pengguna & Peran.
- **Transaksi Penjualan (`KF07`–`KF16`):** Input pesanan kasir dengan perhitungan subtotal/total otomatis, status ketersediaan porsi (`Tersedia`, `Menipis`, `Habis`), validasi agregat stok menurut resep, transaksi basis data dengan `lockForUpdate()`, penomoran `TRX-YYYYMMDD-NNNN`, daftar & detail transaksi dengan riwayat status (`log_status_transaksi`), Tandai Selesai (Kasir & Antrean Dapur `/dapur`), ubah metode bayar/catatan, serta pembatalan dengan alasan wajib yang mengembalikan stok otomatis.
- **Stok & Kartu Mutasi (`KF17`):** Pemantauan saldo 18 bahan baku (`Aman`/`Menipis`) dan kartu mutasi lengkap (`penjualan`, `pembatalan`, `penerimaan`, `koreksi`).
- **Pembelian Bahan Baku (`KF18`–`KF20`, `KF26`):** Pengajuan dokumen `PB-YYYYMMDD-NN` (termasuk pengisian cepat dari daftar stok menipis), persetujuan/penolakan Manajer dengan catatan, serta pencatatan penerimaan barang yang menambah saldo stok dan menyimpan harga beli aktual.

### OAS — Office Automation System (`KF18`, `KF19`, `KF21`, `KF22`)
- **Dokumen Cetak Operasional (`KF21`):** Struk Nota Pembayaran Pelanggan (`DP1`, dengan cap `DIBATALKAN` untuk transaksi batal) dan Order Slip Dapur (`DP2`, tanpa harga) siap cetak (`window.print()`).
- **Laporan Harian (`KF22`):** Pembuatan draf otomatis harian oleh Kasir (`/laporan-harian/hari-ini`), ringkasan transaksi & pendapatan otomatis yang sinkron 100% dengan LM1 Dashboard, catatan kendala operasional (dapat ditautkan ke panduan masalah KMS), pengiriman laporan (`Draf` → `Dikirim`), peninjauan & catatan tindak lanjut final oleh Manajer (`Dikirim` → `Ditinjau`), serta mode cetak laporan (`@media print`).

### KMS — Knowledge Management System (`KF06`, `KF23`, `KF24`)
- **Basis Pengetahuan / Panduan (`KF23`):** Pengelolaan dan pembacaan artikel pengetahuan untuk seluruh 5 peran mencakup 4 jenis: **Resep**, **SOP Pelayanan**, **SOP Pengolahan**, dan **Panduan Masalah** (tersedia 11 artikel bawaan dari seeder). Dilengkapi pencarian teks, filter jenis, rendering Markdown aman (HTML di-escape), serta tampilan takaran resep langsung dari `resep_bahan` untuk artikel berjenis Resep.
- **Tautan Panduan pada Layar Kerja (`KF24`):**
  - Tautan langsung ke panduan *Stok bahan tidak cukup saat input pesanan* pada galat stok Transaksi Baru (`AB-48`).
  - Tautan ke panduan *Bahan menipis dan perlu diajukan pembelian* di halaman Stok (`AB-49`).
  - Tautan ke panduan *Barang datang tidak sesuai dokumen pembelian* pada form penerimaan barang Staf Gudang (`AB-50`).
  - Tombol *Lihat Resep* di Antrean Dapur, Order Slip, dan halaman baca-saja **Data Bahan & Resep** (`/dapur/bahan-resep`) yang mengarah ke artikel Resep KMS atau fallback tabel resep (`AB-51`).
  - Tautan panduan masalah pada setiap catatan kendala Laporan Harian (`AB-52`).

### MIS — Management Information System (`KF25`–`KF27`)
- **Dashboard Manajemen (`/dashboard`):** Menampilkan 6 indikator langsung dari data operasional — **LM1** (Penjualan & pendapatan hari ini), **LM2** (Grafik SVG tren pendapatan harian), **LM3** (Produk terlaris), **LM4** (Stok menipis), **LM5** (Ringkasan pembelian), dan **LM6** (Jumlah laporan harian menunggu tinjauan) — dilengkapi filter periode (`Hari ini`, `7 hari terakhir`, `30 hari terakhir`).

---

## 2. Teknologi (Stack)

- **Framework:** Laravel 13.x (PHP ≥ 8.3)
- **Database:** MySQL (InnoDB, `utf8mb4`, dijalankan melalui DBngin dan diperiksa dengan DBeaver)
- **Antarmuka:** Blade + Tailwind CSS v4 (Vite) + Lucide Icons + Vanilla JavaScript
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
6. Buat kunci aplikasi, jalankan migrasi beserta seeder data master, panduan KMS, dan laporan harian lampau, lalu jalankan server aplikasi:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
   Buka `http://localhost:8000` (atau `http://127.0.0.1:8000`).

> **Catatan Tanggal Simulasi:** Nilai `TANGGAL_SIMULASI` dikosongkan secara bawaan agar aplikasi berjalan *real-time* (WIB / `Asia/Jakarta`). Isi `TANGGAL_SIMULASI=2026-11-28` di `.env` hanya bila ingin menjalankan skenario simulasi tanggal pada laporan kelompok.

---

## 4. Daftar Akun Demo per Peran (Seeder)

Seluruh akun demo menggunakan kata sandi yang sama: **`rasakita123`**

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

- **Mengatur saldo stok bahan baku untuk simulasi pengujian (`UJ-06`, `UJ-15`, `UJ-22`):**
  ```bash
  php artisan stok:atur B02 200 --keterangan="Kondisi uji UJ-22"
  ```
- **Menjalankan seluruh Feature Test otomatis (Tahap 1, Tahap 2, dan Tahap Final):**
  ```bash
  php artisan test
  ```
