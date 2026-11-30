# AGENTS.md — Kedai Rasa Kita (TPS)

Pegangan untuk agen AI (Antigravity) yang membangun aplikasi **TPS Kedai Rasa Kita**, bagian dari proyek PBL Praktik Manajemen Sistem Informasi Kelompok 7 (Teknologi Informasi, Universitas Negeri Yogyakarta).

Baca file ini sampai habis sebelum menulis kode. Setelah itu baca `docs/00-INDEKS.md`.

---

## 1. Apa yang dibangun

Aplikasi web untuk **Kedai Rasa Kita**, kedai kopi dan makanan fiktif. Sistem besarnya terdiri dari TPS, OAS, KMS, dan MIS, tetapi **yang dibangun sekarang hanya TPS Tahap 1**:

1. Login dengan menu sesuai peran (5 peran)
2. Form input penjualan dengan validasi stok menurut resep
3. Daftar transaksi dan detailnya
4. Pembaruan transaksi: Tandai Selesai, ubah metode bayar/catatan, batalkan dengan alasan
5. Riwayat stok (kartu mutasi) per bahan

Fitur lain (CRUD data master, pembelian, nota, dashboard, laporan harian, KMS) adalah **Tahap 2 atau rancangan**. Jangan dikerjakan kecuali pengguna memintanya secara eksplisit. Lihat `docs/07-rencana-implementasi.md`.

## 2. Stack (wajib, jangan diganti)

| Komponen | Pilihan |
|---|---|
| Framework | **Laravel versi terbaru (Laravel 13.x)**, butuh **PHP 8.3 atau lebih baru** |
| Database | **MySQL** (server lokal lewat **DBngin**, dilihat dengan **DBeaver**) |
| Tampilan | Blade + Tailwind CSS (bawaan Laravel lewat Vite) |
| Autentikasi | Dibuat manual dengan `Auth::attempt` — **tanpa** starter kit (tanpa Breeze, Jetstream, Livewire, Inertia, React, Vue) |
| Bahasa | PHP untuk server, JavaScript biasa (vanilla) secukupnya di browser |
| Pengelolaan kode | Git + GitHub |

Lingkungan pengguna: MacBook (Apple Silicon), DBngin sebagai server MySQL (host `127.0.0.1`, port `3306`, user `root`, tanpa kata sandi kecuali pengguna bilang lain), DBeaver sebagai klien database.

## 3. Aturan kerja agen

1. **Dokumen di `docs/` adalah sumber kebenaran.** Nama tabel, kolom, enum, aturan bisnis, dan teks pesan harus sama dengan dokumen. Kalau ada yang bertentangan, urutan prioritasnya: `02-aturan-bisnis.md` > `03-database.md` > `04-fitur-dan-halaman.md` > `10-desain-antarmuka.md` > laporan di `docs/sumber/laporan/`.
2. **Jangan mengubah skema database** (menambah/menghapus tabel atau kolom) tanpa bertanya dulu. Skema sudah tercantum di laporan kelompok yang dikumpulkan ke dosen.
3. **Kerjakan per langkah** sesuai `docs/07-rencana-implementasi.md`. Selesaikan satu langkah, jalankan, laporkan hasilnya, baru lanjut.
4. **Semua teks antarmuka berbahasa Indonesia** (label, tombol, pesan galat, judul halaman). Nama tabel dan kolom juga berbahasa Indonesia sesuai ERD.
5. **Aturan bisnis ditegakkan di server**, bukan hanya di tampilan. Validasi di browser boleh ada sebagai tambahan.
6. **Operasi stok selalu di dalam `DB::transaction()`** dengan `lockForUpdate()` pada baris bahan yang diubah. Lihat `docs/02-aturan-bisnis.md`.
7. **Jangan menebak.** Kalau dokumen tidak menjawab, tanyakan ke pengguna, atau catat asumsi di `docs/09-glosarium-dan-keputusan.md` bagian "Keputusan baru".
8. **Jangan menjalankan perintah yang menghapus data** (`migrate:fresh`, `db:wipe`, `DROP`) tanpa memberi tahu pengguna, kecuali di langkah yang memang menyiapkan data awal.
9. **Kode harus bisa dijelaskan di video presentasi.** Pakai struktur MVC Laravel yang lazim, nama yang jelas, dan komentar singkat berbahasa Indonesia pada logika penting (validasi stok, penomoran, pembatalan). Hindari pola yang terlalu canggih.
10. Setiap selesai satu langkah, tulis ringkasan: file yang dibuat/diubah, perintah yang perlu dijalankan pengguna, dan cara mengeceknya.

## 4. Definisi selesai (Tahap 1)

- `php artisan migrate:fresh --seed` berjalan tanpa galat dan menghasilkan data master sesuai `docs/03-database.md` bagian Seeder.
- Kasus uji UJ-01, UJ-02, UJ-04 sampai UJ-14 di `docs/06-kasus-uji.md` lulus dengan angka yang sama persis (contoh: TRX-20261128-0001 total Rp83.000; susu cair 4.000 → 3.610 ml).
- Tampilan mengikuti `docs/10-desain-antarmuka.md` dan tangkapan layar di `docs/sumber/desain/`.
- Tidak ada galat di log Laravel saat menjalankan semua kasus uji.

## 5. Peta dokumen

| File | Isi |
|---|---|
| `docs/00-INDEKS.md` | Urutan baca dan ringkasan tiap dokumen |
| `docs/01-brief-proyek.md` | Konteks proyek, tujuan, peran, ruang lingkup |
| `docs/02-aturan-bisnis.md` | Aturan yang wajib ditegakkan (stok, status, nomor, hak akses) |
| `docs/03-database.md` | Skema 15 tabel, relasi, migrasi, seeder |
| `docs/04-fitur-dan-halaman.md` | Rute, halaman, dan perilaku setiap fitur |
| `docs/05-arsitektur-dan-konvensi.md` | Struktur folder, penamaan, pola kode |
| `docs/06-kasus-uji.md` | Kasus uji UJ-01 s.d. UJ-16 beserta angka yang diharapkan |
| `docs/07-rencana-implementasi.md` | Langkah pengerjaan berurutan + prompt per langkah |
| `docs/09-glosarium-dan-keputusan.md` | Istilah dan keputusan teknis |
| `docs/10-desain-antarmuka.md` | Token desain, tata letak, komponen, peta layar |
| `docs/11-tahap-2.md` | Spesifikasi fitur, aturan bisnis, dan kasus uji Tahap 2 |
| `docs/sumber/` | Laporan kelompok, tangkapan layar desain Figma, diagram |
