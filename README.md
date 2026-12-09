# ☕ Kedai Rasa Kita — Sistem Informasi Manajemen Terintegrasi

[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com/)
[![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-InnoDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4.0-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com/)
[![Vite](https://img.shields.io/badge/Vite-8.0-646CFF?style=for-the-badge&logo=vite&logoColor=white)](https://vite.dev/)
[![PHPUnit](https://img.shields.io/badge/PHPUnit-12.5-36648B?style=for-the-badge&logo=php&logoColor=white)](https://phpunit.de/)

> **Proyek PBL Kelompok 7 (Kelas K):** _Pengembangan Sistem Informasi Manajemen Terintegrasi (TPS, OAS, KMS, dan MIS) pada Usaha Kedai Makanan dan Minuman — Studi Kasus Simulasi: Kedai Rasa Kita_  
> Mata Kuliah **Praktik Manajemen Sistem Informasi** · Program Studi **Teknologi Informasi**, Fakultas Teknik, **Universitas Negeri Yogyakarta** (2026)

---

## 📑 Daftar Isi

- [Tentang Proyek](#-tentang-proyek)
- [Fitur Utama](#-fitur-utama)
- [Arsitektur Sistem](#-arsitektur-sistem)
- [Peta Struktur Proyek](#-peta-struktur-proyek)
- [Teknologi yang Digunakan](#-teknologi-yang-digunakan)
- [Panduan Instalasi & Menjalankan Lokal](#-panduan-instalasi--menjalankan-lokal)
- [Akun Demo & Pengujian](#-akun-demo--pengujian)
- [Keamanan & Integritas Data](#-keamanan--integritas-data)
- [Tim Developer](#-tim-developer)

---

## 📖 Tentang Proyek

**Kedai Rasa Kita** adalah aplikasi web sistem informasi manajemen terintegrasi berbasis **monolit modular** yang dirancang untuk studi kasus simulasi kedai kopi dan makanan (12 produk dalam 4 kategori, 18 bahan baku dengan satuan terkecil `g`/`ml`/`pcs`, 5 pemasok, dan 5 peran pengguna).

Aplikasi ini menyelesaikan seluruh **27 kebutuhan fungsional (`KF01`–`KF27` / 100%)** dengan menyatukan empat subsistem dalam satu aplikasi Laravel dan satu basis data MySQL (15 tabel ERD):

- **TPS (_Transaction Processing System_):** pencatatan penjualan dengan pemotongan stok otomatis menurut resep, pembaruan & pembatalan transaksi, kartu mutasi stok, pengelolaan data master, dan siklus pembelian bahan baku.
- **OAS (_Office Automation System_):** pembuatan nota pembayaran pelanggan, order slip dapur siap cetak, dokumen pembelian (`DP3`), serta laporan harian kasir hingga peninjauan manajer.
- **KMS (_Knowledge Management System_):** basis pengetahuan artikel **Resep**, **SOP Pelayanan**, **SOP Pengolahan**, dan **Panduan Masalah** yang terhubung langsung ke layar kerja operasional dan kendala harian.
- **MIS (_Management Information System_):** dashboard manajemen 6 indikator (`LM1`–`LM6`) dengan filter periode yang dihitung langsung dari data transaksi, stok, pembelian, dan laporan harian.

---

## ✨ Fitur Utama

### Autentikasi, Navigasi, & Hak Akses (`KF01`, `KF02`)
- **Login Manual 5 Peran:** autentikasi berbasis model `Pengguna` tanpa starter kit, penolakan akun nonaktif (`AB-26`), pembatasan rute via middleware `peran` (`CekPeran`), serta otorisasi kepemilikan lewat Policy (`403 Akses Ditolak`).
- **Navigasi & Pencarian Cepat:** sidebar berkategori per peran (tanpa menu nonaktif), pencarian global (`Ctrl+K` / `⌘K`), dan notifikasi operasional yang disesuaikan dengan tugas tiap peran.

### TPS — Operasional Penjualan, Stok, Master, & Pembelian (`KF03`–`KF20`, `KF26`)
- **Form Penjualan & Validasi Stok Resep:** hitung subtotal/total otomatis, lencana ketersediaan porsi (`Tersedia`, `Menipis`, `Habis`), validasi agregat bahan lintas item di dalam `DB::transaction()` + `lockForUpdate()`, dan penomoran unik `TRX-YYYYMMDD-NNNN`.
- **Riwayat & Pembaruan Transaksi:** daftar transaksi berfilter, detail beserta *timeline* `log_status_transaksi`, Antrean Pesanan Dapur (`/dapur`), ubah metode bayar/catatan, serta pembatalan dengan alasan wajib yang mengembalikan stok sesuai mutasi aslinya.
- **Stok & Kartu Mutasi:** pemantauan saldo 18 bahan baku (`Aman`/`Menipis`) dan riwayat mutasi lengkap (`penjualan`, `pembatalan`, `penerimaan`, `koreksi`).
- **Data Master & Resep Terstruktur:** pengelolaan Kategori, Produk & Resep (`resep_bahan`), Bahan Baku (saldo stok terlindungi dari edit manual), Pemasok, serta Pengguna & Peran.
- **Pembelian Bahan Baku Cerdas:** pengajuan `PB-YYYYMMDD-NN` (mendukung isi otomatis dari stok menipis), pengisian otomatis perkiraan harga dari riwayat `harga_aktual` terakhir per pemasok, pengelompokan bahan berdasarkan pemasok utama, kejelasan satuan terkecil (`ml`/`g`/`pcs`), persetujuan/penolakan Manajer dengan catatan, serta pencatatan penerimaan barang yang langsung menambah stok.

### OAS — Dokumen Cetak & Laporan Harian (`KF21`, `KF22`)
- **Nota & Order Slip Siap Cetak:** struk pembayaran pelanggan (`DP1`, lengkap dengan cap `DIBATALKAN` untuk transaksi batal) dan order slip dapur (`DP2`, tanpa harga) dengan tata letak cetak (`@media print`).
- **Laporan Harian Operasional:** draf harian otomatis kasir (`/laporan-harian/hari-ini`), ringkasan transaksi & pendapatan otomatis yang sinkron 100% dengan `LM1` Dashboard, catatan kendala bertaut panduan KMS, pengiriman (`Draf` → `Dikirim`), tinjauan & tindak lanjut final Manajer (`Dikirim` → `Ditinjau`), serta mode cetak laporan.

### KMS — Basis Pengetahuan & Tautan Layar Kerja (`KF06`, `KF23`, `KF24`)
- **Panduan Operasional:** 11 artikel bawaan (Resep, SOP Pelayanan, SOP Pengolahan, Panduan Masalah) dengan pencarian, filter jenis, rendering Markdown aman (HTML di-escape), serta takaran langsung dari tabel `resep_bahan` pada artikel Resep.
- **Tautan Kontekstual pada Layar Kerja:** tautan panduan langsung muncul saat galat stok kurang di kasir, peringatan bahan menipis di halaman Stok, form penerimaan barang gudang, tombol *Lihat Resep* di dapur (beserta halaman baca-saja `/dapur/bahan-resep`), dan catatan kendala Laporan Harian.

### MIS — Dashboard Manajemen (`KF25`, `KF27`)
- **6 Indikator Manajerial Langsung dari Database:**
  - `LM1` Penjualan & pendapatan hari ini (tidak termasuk dibatalkan)
  - `LM2` Grafik SVG tren pendapatan harian
  - `LM3` Produk terlaris
  - `LM4` Daftar bahan baku berstatus Menipis
  - `LM5` Ringkasan status & total belanja pembelian diterima
  - `LM6` Jumlah laporan harian menunggu tinjauan manajer
- Dilengkapi filter periode **Hari ini**, **7 hari terakhir**, dan **30 hari terakhir**.

---

## 🏛️ Arsitektur Sistem

```text
[ Kasir · Staf Dapur · Staf Gudang · Manajer · Admin ]
                        │  HTTP / Browser (Blade + Tailwind CSS + Lucide + Vanilla JS)
                        ▼
┌──────────────────────────────────────────────────────────────────────┐
│                      Laravel 13 (Monolit Modular)                    │
│  ┌──────────────────────────┐    ┌────────────────────────────────┐  │
│  │  Routes + Middleware     │───▶│  Controllers + Form Requests   │  │
│  │  (auth, peran:...)       │    │  + Policies (403 Akses Ditolak)│  │
│  └──────────────────────────┘    └───────────────┬────────────────┘  │
│                                                  ▼                   │
│  ┌────────────────────────────────────────────────────────────────┐  │
│  │  Service Layer (Aturan Bisnis AB-01 s.d. AB-59)                │  │
│  │  Penjualan · Stok · Pembelian · Panduan · LaporanHarian · MIS  │  │
│  │  (DB::transaction + lockForUpdate untuk konsistensi stok)      │  │
│  └───────────────────────────────────────────────┬────────────────┘  │
└──────────────────────────────────────────────────┼───────────────────┘
                                                   │  Eloquent ORM & Query Builder
                                                   ▼
┌──────────────────────────────────────────────────────────────────────┐
│                       MySQL (InnoDB · utf8mb4)                       │
│   15 Tabel ERD: Master & Resep · Penjualan & Log · Stok & Pembelian  │
│                 Basis Pengetahuan (KMS) · Laporan & Kendala Harian   │
└──────────────────────────────────────────────────────────────────────┘
```

---

## 📂 Peta Struktur Proyek

```text
kedai-rasa-kita/
├── app/
│   ├── Console/Commands/         # Perintah artisan bantu (stok:atur)
│   ├── Enums/                    # PHP backed enums (Peran, StatusTransaksi, StatusPembelian, StatusLaporan, dll.)
│   ├── Exceptions/               # Domain exception (StokTidakCukupException)
│   ├── Http/
│   │   ├── Controllers/          # Controller tipis per modul (Auth, Master/, Transaksi, Dapur, Stok, Pembelian, Panduan, LaporanHarian, Dashboard)
│   │   ├── Middleware/           # CekPeran (alias 'peran')
│   │   └── Requests/             # Form Request validasi server
│   ├── Models/                   # 15 Model Eloquent sesuai ERD
│   ├── Policies/                 # TransaksiPolicy, ArtikelPengetahuanPolicy, LaporanHarianPolicy
│   ├── Providers/                # AppServiceProvider (policy, scoped service, TANGGAL_SIMULASI)
│   ├── Services/                 # Logika bisnis TPS, OAS, KMS, MIS, penomoran, dan notifikasi
│   └── Support/                  # Helper format Rupiah, satuan, tanggal Indonesia, beranda peran
├── config/
│   ├── auth.php                  # Autentikasi menggunakan model Pengguna
│   └── panduan.php               # Peta kunci judul artikel untuk tautan layar kerja (KF24)
├── database/
│   ├── migrations/               # 15 migrasi tabel ERD Kedai Rasa Kita + tabel sistem
│   └── seeders/                  # Seeder master, resep, riwayat pembelian lampau, panduan KMS, laporan lampau
├── resources/
│   ├── css/app.css               # Token tema Tailwind CSS v4 & gaya Markdown KMS
│   ├── js/                       # Entry Vite, Lucide Icons, keranjang penjualan, pencarian ⌘K
│   └── views/                    # Template Blade per modul + layout app/tamu + error 403
├── routes/web.php                # Definisi rute berbasis middleware peran
├── tests/Feature/                # Suite Feature Test (TpsTahapSatu, TahapDua, TahapFinal, RiwayatHargaPembelian)
├── .env.example                  # Template variabel lingkungan (tanpa kredensial)
├── composer.json
├── package.json
└── README.md
```

---

## 💻 Teknologi yang Digunakan

- **Backend:** PHP `^8.3`, Laravel `^13.17` (MVC, Eloquent ORM, Policies, Form Requests, Service Layer, `Str::markdown`)
- **Frontend:** Blade Templates, Tailwind CSS `^4.0` (`@tailwindcss/vite`), Vite `^8.0`, Lucide Icons `^1.84`, Vanilla JavaScript
- **Database:** MySQL (InnoDB, `utf8mb4`, dijalankan lokal lewat **DBngin** dan dikelola lewat **DBeaver**)
- **Pengujian & Kualitas Kode:** PHPUnit `^12.5` (Feature Test dengan `RefreshDatabase`), Laravel Pint `^1.27`

---

## 🛠️ Panduan Instalasi & Menjalankan Lokal

### 1. Prasyarat
- **PHP ≥ 8.3** dan **Composer**
- **Node.js ≥ 20** dan **npm**
- **MySQL** aktif (mis. melalui **DBngin** di `127.0.0.1:3306`)

### 2. Clone Repositori & Siapkan Database

```bash
git clone https://github.com/alfinhimawan/Kedai-Rasa-Kita.git
cd Kedai-Rasa-Kita
```

Buat dua database MySQL (via **DBeaver** atau MySQL CLI) dengan charset `utf8mb4` dan collation `utf8mb4_unicode_ci`:
- `kedai_rasa_kita` (aplikasi utama)
- `kedai_rasa_kita_test` (pengujian otomatis `php artisan test`)

### 3. Konfigurasi Lingkungan (`.env`)

```bash
cp .env.example .env
```

Buka `.env` dan sesuaikan koneksi database lokal Anda:

```dotenv
APP_NAME="Kedai Rasa Kita"
APP_URL=http://localhost:8000

DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kedai_rasa_kita
DB_USERNAME=root
DB_PASSWORD=
```

> **Catatan Tanggal Simulasi:** `TANGGAL_SIMULASI` dikosongkan secara bawaan agar aplikasi berjalan *real-time* (WIB / `Asia/Jakarta`). Isi `TANGGAL_SIMULASI=2026-11-28` di `.env` hanya bila ingin memutar ulang skenario tanggal simulasi laporan kelompok.

### 4. Pasang Dependensi, Bangun Aset, & Jalankan Migrasi

```bash
composer install
npm install && npm run build
php artisan key:generate
php artisan migrate --seed
```

### 5. Jalankan Server Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui browser di `http://127.0.0.1:8000` (atau `http://localhost:8000`).

---

## 🧪 Akun Demo & Pengujian

### Daftar Akun Demo (Seeder)

Seluruh akun demo menggunakan kata sandi yang sama: **`rasakita123`**

| Kode | Nama | Email | Peran | Status | Halaman Awal |
| :-: | :--- | :--- | :--- | :-: | :--- |
| `U1` | Budi Santoso | `manajer@kedairasakita.id` | `manajer` | Aktif | Dashboard Manajemen (`/dashboard`) |
| `U2` | Siti Rahmawati | `kasir1@kedairasakita.id` | `kasir` | Aktif | Transaksi Baru (`/transaksi/baru`) |
| `U3` | Rizky Pratama | `kasir2@kedairasakita.id` | `kasir` | Aktif | Transaksi Baru (`/transaksi/baru`) |
| `U4` | Dimas Saputra | `dapur1@kedairasakita.id` | `staf_dapur` | Aktif | Antrean Pesanan (`/dapur`) |
| `U5` | Lestari Putri | `dapur2@kedairasakita.id` | `staf_dapur` | Aktif | Antrean Pesanan (`/dapur`) |
| `U6` | Hendra Wijaya | `gudang1@kedairasakita.id` | `staf_gudang` | Aktif | Stok & Kartu Mutasi (`/stok`) |
| `U7` | Andi Nugroho | `admin@kedairasakita.id` | `admin` | Aktif | Dashboard Manajemen (`/dashboard`) |
| `—` | Rina Kartika | `nonaktif@kedairasakita.id` | `kasir` | **Nonaktif** | Ditolak saat login (uji `AB-26`) |

### Perintah Bantu & Pengujian Otomatis

- **Jalankan seluruh Feature Test (13 test, 304 assertions — mencakup `UJ-01` s.d. `UJ-23` & riwayat harga pembelian):**
  ```bash
  php artisan test
  ```
- **Atur saldo stok bahan baku untuk simulasi uji (`UJ-06`, `UJ-15`, `UJ-22`):**
  ```bash
  php artisan stok:atur B02 200 --keterangan="Kondisi uji stok kurang"
  ```

---

## 🔒 Keamanan & Integritas Data

- **Kredensial & File Sensitif Terisolasi:** `.gitignore` mengecualikan `.env`, `vendor/`, `node_modules/`, `public/build/`, log, dump database, dan dokumen internal sehingga tidak pernah ter-commit ke repositori publik.
- **Otentikasi & Otorisasi Berlapis:** kata sandi di-hash dengan bcrypt, setiap rute dilindungi middleware peran (`peran:...`), dan akses lintas kepemilikan transaksi/laporan ditolak di server melalui Policy (`403`).
- **Konsistensi Transaksi & Anti-Stok Negatif:** seluruh operasi pengurangan stok, pengembalian stok pembatalan, penerimaan pembelian, dan penomoran otomatis dibungkus dalam `DB::transaction()` dengan `lockForUpdate()` agar bebas *race condition*.
- **Jejak Audit *Append-Only*:** setiap perubahan status transaksi tercatat di `log_status_transaksi`, setiap perubahan saldo stok tercatat di `mutasi_stok`, dan konten Markdown artikel KMS di-escape (`html_input => 'escape'`, `allow_unsafe_links => false`) untuk mencegah XSS.

---

## 👨‍💻 Tim Developer

Proyek ini dikembangkan oleh **Kelompok 7 — Kelas K**, Program Studi **Teknologi Informasi**, Fakultas Teknik, **Universitas Negeri Yogyakarta** (Mata Kuliah *Praktik Manajemen Sistem Informasi*, 2026):

| # | Nama | NIM | Peran |
| :-: | :--- | :--- | :--- |
| 1 | **Alfin Himawan Santosa** | `24051130081` | Arsitek Data & Logika TPS |
| 2 | **Naufal Akramziyad Putra Heryadi** | `24051130085` | Analis Sistem & Integrasi |
| 3 | **Fajri Rahmanto** | `24051130099` | Fitur TPS & Pengujian |
| 4 | **Devandra Putra Ramadhan** | `24051130105` | UI/UX & Frontend |
