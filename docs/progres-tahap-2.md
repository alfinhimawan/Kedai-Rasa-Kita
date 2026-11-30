# Laporan Progres Implementasi Tahap 2 — Kedai Rasa Kita

Dokumen ini merangkum capaian implementasi **Sistem Informasi Manajemen Terintegrasi Kedai Rasa Kita** hingga selesainya **Tahap 2**, daftar kendala teknis beserta solusinya, serta rencana lanjutan. Dokumen ini disusun sebagai bahan bagian **"Refleksi & Rencana Lanjutan"** pada video presentasi kelompok.

---

## 1. Ringkasan Capaian Kebutuhan Fungsional (`KF01`–`KF27`)

- **Total Kebutuhan Fungsional:** 27 (`KF01` s.d. `KF27`)
- **Kebutuhan Fungsional Selesai:** **24 dari 27 KF (88,89%)**
  - *Catatan:* Mencakup seluruh 13 KF Tahap 1 + 9 KF utama Tahap 2 (`KF03`–`KF06`, `KF18`–`KF21`, `KF25`) = **22/27 (81,48%)**, ditambah 2 KF opsi (`KF26`, `KF27`) yang juga telah diimplementasikan sehingga total menjadi **24/27 (88,89%)** (melampaui batas minimal $\ge 50\%$ untuk video presentasi).
- **Kebutuhan Fungsional Belum (Rancangan Lanjutan):** 3 dari 27 KF (`KF22`, `KF23`, `KF24` — modul Laporan Harian & Artikel SOP/Panduan KMS; tabel basis datanya sudah dimigrasikan sejak Tahap 1).

| Kode | Kebutuhan Fungsional | Subsistem | Tahap | Status |
|---|---|---|---|---|
| **KF01** | Pengguna masuk dan keluar dari sistem dengan surel dan kata sandi | Umum | Tahap 1 | **Selesai** |
| **KF02** | Sistem membatasi menu dan aksi menurut peran pengguna | Umum | Tahap 1 | **Selesai** |
| **KF03** | Mengelola kategori, produk, dan harga jual | TPS | Tahap 2 | **Selesai** |
| **KF04** | Mengelola bahan baku, satuan, dan ambang stok minimum | TPS | Tahap 2 | **Selesai** |
| **KF05** | Mengelola pemasok | TPS | Tahap 2 | **Selesai** |
| **KF06** | Mengelola resep (bahan dan takaran per produk) | KMS / TPS | Tahap 2 | **Selesai** |
| **KF07** | Kasir memilih produk, jumlah, jenis layanan, dan metode bayar pada satu form penjualan | TPS | Tahap 1 | **Selesai** |
| **KF08** | Sistem menghitung subtotal dan total secara otomatis | TPS | Tahap 1 | **Selesai** |
| **KF09** | Sistem menolak transaksi bila stok bahan menurut resep tidak cukup, disertai pesan yang menyebut bahan dan jumlahnya | TPS | Tahap 1 | **Selesai** |
| **KF10** | Sistem menyimpan transaksi, rincian, pengurangan stok, dan mutasi stok dalam satu transaksi basis data | TPS | Tahap 1 | **Selesai** |
| **KF11** | Sistem memberi nomor transaksi unik berformat `TRX-tanggal-urutan` | TPS | Tahap 1 | **Selesai** |
| **KF12** | Menampilkan daftar transaksi dengan filter tanggal, status, dan kasir | TPS | Tahap 1 | **Selesai** |
| **KF13** | Menampilkan detail transaksi beserta rincian item dan riwayat status | TPS | Tahap 1 | **Selesai** |
| **KF14** | Mengubah status pesanan dari Diproses ke Selesai dan mencatatnya pada log status | TPS | Tahap 1 | **Selesai** |
| **KF15** | Mengubah metode bayar dan catatan pada transaksi berstatus Diproses | TPS | Tahap 1 | **Selesai** |
| **KF16** | Membatalkan transaksi berstatus Diproses dengan alasan wajib; stok dikembalikan; status Dibatalkan final | TPS | Tahap 1 | **Selesai** |
| **KF17** | Menampilkan riwayat perubahan stok per bahan beserta transaksi atau dokumen asalnya | TPS | Tahap 1 | **Selesai** |
| **KF18** | Membuat dan mengajukan dokumen pembelian | TPS / OAS | Tahap 2 | **Selesai** |
| **KF19** | Menyetujui atau menolak dokumen pembelian dengan catatan | TPS / OAS | Tahap 2 | **Selesai** |
| **KF20** | Mencatat penerimaan barang; stok bertambah dan harga beli aktual tersimpan | TPS / KMS | Tahap 2 | **Selesai** |
| **KF21** | Menghasilkan nota dan order slip yang dapat dicetak, bernomor sama dengan transaksi | OAS | Tahap 2 | **Selesai** |
| **KF22** | Laporan harian: ringkasan otomatis, catatan kendala, tinjauan manajer | OAS | Rancangan | Belum |
| **KF23** | Menyimpan dan membaca artikel pengetahuan (resep, SOP, panduan masalah) | KMS | Rancangan | Belum *(resep terstruktur PN1 sudah tersedia)* |
| **KF24** | Menautkan kendala pada laporan harian ke panduan dan menampilkan tautan KMS pada layar kerja | OAS / KMS | Rancangan | Belum |
| **KF25** | Dashboard menampilkan lima indikator: penjualan hari ini, tren pendapatan, produk terlaris, stok menipis, ringkasan pembelian | MIS | Tahap 2 | **Selesai** |
| **KF26** | Membuat draf dokumen pembelian dari daftar stok menipis | MIS / TPS | Tahap 2 (Opsi) | **Selesai** |
| **KF27** | Filter periode dashboard (hari ini, 7 hari, 30 hari) | MIS | Tahap 2 (Opsi) | **Selesai** |

---

## 2. Kendala Teknis yang Dialami & Solusinya (Tahap 1 & Tahap 2)

1. **Kedaluwarsa Cookie Sesi Browser Akibat `TANGGAL_SIMULASI` (`K-21`):**
   - *Kendala:* Saat `TANGGAL_SIMULASI=2026-11-28` diaktifkan melalui `Carbon::setTestNow()` sedangkan waktu sistem operasi sudah melewati tanggal tersebut (30 November 2026), middleware sesi Laravel menghitung atribut `Expires` pada cookie sesi sebesar `2026-11-28 + 120 menit`. Akibatnya, browser Chrome menganggap cookie sesi sudah kedaluwarsa 2 hari lalu dan langsung membuangnya, sementara pada pengujian PHPUnit masalah ini tidak terlihat karena HTTP client pengujian tidak membandingkan atribut `Expires` dengan jam OS.
   - *Solusi:* Mengaktifkan `SESSION_EXPIRE_ON_CLOSE=true` di `.env` dan `.env.example`, sehingga cookie sesi dikirim sebagai *browser-session cookie* tanpa atribut `Expires` masa lalu dan bekerja stabil di semua browser.
2. **Konsistensi Pengembalian Stok saat Resep Produk Berubah (`K-07`, `AB-18`):**
   - *Kendala:* Dengan adanya fitur pengubahan resep di Tahap 2 (`KF06`), jika stok dikembalikan saat pembatalan transaksi dengan menghitung ulang dari `resep_bahan` terkini, jumlah bahan yang dikembalikan bisa berbeda apabila resep diubah di antara waktu penjualan dan pembatalan.
   - *Solusi:* `StokService::kembalikanUntukPembatalan()` mengambil angka pengurangan asli langsung dari baris `mutasi_stok` berjenis `penjualan` milik transaksi yang dibatalkan, sehingga saldo stok selalu kembali secara akurat.
3. **Pencegahan Kondisi Balapan (*Race Condition*) pada Stok dan Penomoran (`AB-11`, `AB-13`, `AB-35`, `AB-39`):**
   - *Kendala:* Dua kasir atau staf gudang yang menyimpan transaksi/penerimaan secara bersamaan berpotensi menghasilkan nomor ganda atau saldo stok negatif.
   - *Solusi:* Seluruh operasi tulis dibungkus dalam `DB::transaction()` dan mengunci baris bahan baku (`BahanBaku::whereIn(...)->orderBy('id_bahan')->lockForUpdate()`) serta baris transaksi/dokumen terakhir dengan urutan kunci yang konsisten untuk mencegah *deadlock*.

---

## 3. Rencana Pengembangan Lanjutan

1. **Implementasi Laporan Harian & Catatan Kendala (`KF22`):**
   - Membangun halaman pembuatan laporan harian kasir dan tinjauan manajer menggunakan tabel `laporan_harian` dan `kendala_harian` yang sudah tersedia di database.
2. **Implementasi Basis Pengetahuan SOP & Panduan Masalah (`KF23`, `KF24`):**
   - Membangun CRUD artikel pengetahuan pada tabel `artikel_pengetahuan` (`sop_pelayanan`, `sop_pengolahan`, `panduan_masalah`) serta menautkan kendala harian langsung ke artikel panduan terkait.
3. **Penyempurnaan Antarmuka Tablet Kasir (`KNF06`):**
   - Mengoptimalkan navigasi sidebar lipat dan tata letak tombol cepat pada layar sentuh berukuran 1024 px.
