# 07 — Rencana Implementasi

Kerjakan langkah demi langkah. Setiap langkah punya **prompt siap pakai** untuk Antigravity dan **cek selesai**. Jangan lompat ke langkah berikutnya sebelum cek selesai terpenuhi.

## Tahap 1 — sekarang (target selesai sebelum laporan dikumpulkan 30 November 2026)

### Langkah 0 — Persiapan (dikerjakan pengguna)
- Pastikan `php -v` ≥ 8.3, `composer -V`, `node -v` ≥ 20.
- DBngin: jalankan MySQL. DBeaver: buat database `kedai_rasa_kita` (utf8mb4_unicode_ci).
- `composer create-project laravel/laravel kedai-rasa-kita`, lalu salin folder paket ini ke dalam proyek (AGENTS.md di akar proyek, `docs/` di akar proyek).

### Langkah 1 — Konfigurasi dan database
> **Prompt:** Baca AGENTS.md, docs/00-INDEKS.md, docs/03-database.md, dan docs/05-arsitektur-dan-konvensi.md. Kerjakan Langkah 1 di docs/07-rencana-implementasi.md: atur .env dan .env.example untuk MySQL DBngin, hapus migrasi dan model users bawaan, buat 15 migrasi sesuai urutan dan kolom di 03-database.md, buat PHP enum di app/Enums, buat 15 model dengan tabel, primary key, casts, dan relasi eksplisit, atur config/auth.php memakai Pengguna, lalu buat 6 seeder data master. Jangan buat controller atau view dulu. Setelah selesai, beri tahu perintah yang harus saya jalankan dan apa yang harus saya cek di DBeaver.

**Cek selesai:** `php artisan migrate:fresh --seed` sukses; di DBeaver ada 15 tabel ERD; `produk` 12 baris, `bahan_baku` 18, `resep_bahan` 35, `pengguna` 8; susu cair stok 4000.

### Langkah 2 — Tata letak, login, menu, hak akses
> **Prompt:** Kerjakan Langkah 2: buat layout app dan tamu sesuai docs/10-desain-antarmuka.md (Tailwind, font Inter, topbar, sidebar, kartu tanggal), halaman login sesuai sumber/desain/UM-00_login.png tanpa "Ingat saya" dan "Lupa kata sandi?", LoginController dengan aturan AB-26 sampai AB-28, middleware CekPeran dengan alias 'peran', menu per peran (item Tahap 2 tampil nonaktif berlabel "Tahap 2"), halaman errors/403, helper Format, dan pengaturan TANGGAL_SIMULASI. Buat rute sesuai docs/04-fitur-dan-halaman.md dengan halaman sementara "Segera dibuat" untuk halaman yang belum dikerjakan.

**Cek selesai:** UJ-01 lulus; setiap peran melihat menu yang benar; UJ-02 baris pertama sampai keempat menghasilkan 403.

### Langkah 3 — Form input penjualan (inti)
> **Prompt:** Kerjakan Langkah 3: halaman Transaksi Baru (FG-1) sesuai docs/04-fitur-dan-halaman.md 3.3 dan sumber/desain/FG-1_form-input-penjualan.png, JavaScript keranjang di resources/js/transaksi-baru.js, SimpanTransaksiRequest, StokService, PenomoranTransaksi, PenjualanService, StokTidakCukupException, dan perintah artisan stok:atur. Patuhi AB-01 sampai AB-14 dan AB-21 sampai AB-24 di docs/02-aturan-bisnis.md. Setelah selesai, jelaskan bagaimana saya menguji UJ-04 sampai UJ-07.

**Cek selesai:** UJ-04, UJ-05, UJ-06, UJ-07 lulus dengan angka persis.

### Langkah 4 — Daftar dan detail transaksi
> **Prompt:** Kerjakan Langkah 4: halaman Daftar Transaksi (FG-2) dan Detail Transaksi (FG-3) sesuai docs/04-fitur-dan-halaman.md 3.4 dan 3.5 serta tangkapan layar di sumber/desain/, dengan TransaksiPolicy untuk kepemilikan kasir (AB-25). Panel pembaruan sudah ditampilkan tetapi tombolnya boleh belum berfungsi.

**Cek selesai:** UJ-08 (bagian daftar dan filter) dan UJ-09 lulus; kasir membuka transaksi kasir lain → 403.

### Langkah 5 — Pembaruan transaksi dan antrean dapur
> **Prompt:** Kerjakan Langkah 5: PembaruanTransaksiService dan PembaruanTransaksiController untuk Tandai Selesai, Ubah bayar/catatan, dan Batalkan (AB-15 sampai AB-20), jendela konfirmasi pembatalan dan panel ubah bayar di halaman detail, serta halaman Antrean Pesanan Dapur sesuai docs/04-fitur-dan-halaman.md 3.6.

**Cek selesai:** UJ-10, UJ-10b, UJ-11, UJ-12, UJ-13 lulus; stok setelah pembatalan sama persis dengan tabel UJ-12.

### Langkah 6 — Stok dan kartu mutasi
> **Prompt:** Kerjakan Langkah 6: halaman Stok & Kartu Mutasi sesuai docs/04-fitur-dan-halaman.md 3.7 dan sumber/desain/GD-01_stok-dan-kartu-mutasi.png, tanpa tombol Buat Dokumen Pembelian.

**Cek selesai:** UJ-14 lulus.

### Langkah 7 — Uji menyeluruh dan tangkapan layar
> **Prompt:** Kerjakan Langkah 7: buat Feature Test untuk UJ-04, UJ-06, UJ-10, UJ-12, UJ-13 seperti di docs/06-kasus-uji.md, jalankan semuanya, perbaiki yang gagal, lalu buat README.md berisi cara instalasi dan daftar akun uji.

Pengguna lalu menjalankan semua kasus uji secara manual dari data bersih (`migrate:fresh --seed`, `TANGGAL_SIMULASI=2026-11-28`) dan mengambil tangkapan layar:

| Gambar laporan | Isi | Kasus uji |
|---|---|---|
| Gambar 16 | Halaman masuk dan menu sesuai peran | UJ-01, UJ-02 |
| Gambar 17 | Form input penjualan terisi (total Rp83.000) | UJ-04, UJ-05 |
| Gambar 18 | Pesan galat stok tidak cukup | UJ-06 |
| Gambar 19 | Daftar transaksi dengan filter | UJ-08 |
| Gambar 20 | Detail transaksi dan riwayat status | UJ-09, UJ-10, UJ-11 |
| Gambar 21 | Pembatalan transaksi dengan alasan | UJ-12, UJ-13 |
| Gambar 22 | Riwayat stok bahan | UJ-14 |
| Gambar 23 | Dokumen pembelian dan penerimaan | Tahap 2 |

Ukuran tangkapan layar: jendela browser 1440 × 900, zoom 100%.

**Cek selesai:** semua kasus uji Tahap 1 lulus; lembar hasil di `06-kasus-uji.md` terisi; kode di-commit dan di-push ke GitHub.

## Tahap 2 — tenggat 7 Desember 2026 (video presentasi + GitHub)

Kerjakan hanya bila pengguna meminta. Urutan yang disarankan:

| Langkah | Fitur | Kebutuhan | Uji |
|---|---|---|---|
| 8 | CRUD kategori, produk + resep, bahan, pemasok, pengguna (admin/manajer/gudang sesuai hak akses) | KF03–KF06 | UJ-03, UJ-02 (data master) |
| 9 | Pembelian: ajukan (staf gudang), setujui/tolak (manajer), terima (staf gudang) dengan mutasi `penerimaan` | KF18–KF20 | UJ-15, UJ-16 |
| 10 | Nota dan order slip versi cetak (`window.print()`, CSS cetak) | KF21 | — |
| 11 | Dashboard MIS: LM1–LM5 sesuai sumber/desain/FG-4_dashboard-manajemen.png, dihitung langsung dari tabel | KF25 | — |
| 12 | Opsi: draf pembelian dari stok menipis (KF26), filter periode dashboard (KF27) | KF26, KF27 | — |

Definisi indikator dashboard (dari laporan):
- **LM1** Penjualan & pendapatan hari ini: jumlah transaksi tanggal hari ini dengan status ≠ dibatalkan; pendapatan = Σ(jumlah × harga_satuan) transaksi tersebut.
- **LM2** Tren pendapatan harian: LM1 per tanggal selama periode (bawaan 30 hari).
- **LM3** Produk terlaris: Σ jumlah per produk (status ≠ dibatalkan), urut terbesar.
- **LM4** Stok menipis: bahan dengan `stok_saat_ini < ambang_minimum`.
- **LM5** Ringkasan pembelian: jumlah dokumen per status (Diajukan, Disetujui, Diterima) pada periode; nilai diterima = Σ(jumlah_diterima × harga_aktual).

## Rancangan (setelah Tahap 2)

Laporan harian dan kendala (KF22), artikel KMS (KF23), tautan kendala ke panduan (KF24).

## Bahan video Tahap 2 (catatan untuk pengguna)

Panduan dosen meminta: pembukaan, arsitektur (diagram/ERD yang direvisi), penjelasan source code di IDE (struktur MVC, fungsi penting, integrasi database), demo, refleksi. Bagian kode yang paling layak dijelaskan:
1. `routes/web.php` + middleware `peran` (hak akses).
2. `PenjualanService::simpan()` — transaksi database, kunci baris, validasi stok per bahan, penomoran.
3. `PembaruanTransaksiService::batalkan()` — pengembalian stok dari mutasi.
4. Migrasi `transaksi_penjualan` dan `mutasi_stok` — relasi ke ERD.
5. Seeder — data simulasi dari lampiran laporan.
