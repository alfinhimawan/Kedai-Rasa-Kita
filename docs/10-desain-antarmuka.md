# 10 — Desain Antarmuka

Acuan visual: desain Figma oleh Devandra (anggota kelompok). Tangkapan layar ada di `sumber/desain/`. Link Figma: https://www.figma.com/design/60Uv54a0QXPj69fsU9PEiN/Untitled?node-id=0-1&t=hxOrr9bv9tdW0GDW-1

**Tirukan tampilannya sedekat mungkin** dengan Tailwind. Isi dan perilaku tetap mengikuti `04-fitur-dan-halaman.md` dan `02-aturan-bisnis.md`; bila tangkapan layar berbeda dengan dokumen (misalnya tombol "Lupa kata sandi?"), **dokumen yang benar**.

## 1. Peta layar

| File di `sumber/desain/` | Layar | Tahap | Catatan |
|---|---|---|---|
| `UM-00_login.png` | Login | 1 | Hilangkan "Ingat saya" dan "Lupa kata sandi?" |
| `FG-1_form-input-penjualan.png` | Transaksi Baru (kasir) | 1 | Masuk laporan sebagai Gambar 11 |
| `FG-2_daftar-transaksi.png` | Daftar Transaksi | 1 | Gambar 12. Filter Kasir terkunci untuk peran kasir |
| `FG-3_detail-dan-pembaruan-transaksi.png` | Detail + pembaruan + jendela batal | 1 | Gambar 13 |
| `DP-01_order-slip-dapur.png` | Antrean pesanan dapur | 1 (sederhana) | Tanpa "Lihat Resep" di Tahap 1 |
| `GD-01_stok-dan-kartu-mutasi.png` | Stok & kartu mutasi | 1 | Tanpa tombol "Buat Dokumen Pembelian" di Tahap 1 |
| `FG-4_dashboard-manajemen.png` | Dashboard manajer | 2 | Gambar 14 |
| `GD-02_pembelian-dan-penerimaan.png` | Pembelian & penerimaan | 2 | Data contoh di layar ini tidak dijadikan seeder |
| `AD-01_data-master-dan-resep.png` | Data master & resep (admin) | 2 | |

Layar yang belum ada desainnya (misalnya 403, panel ubah bayar): buat mengikuti gaya yang sama.

## 2. Token desain

Tambahkan ke `resources/css/app.css` (Tailwind v4, blok `@theme`) atau sebagai kelas utilitas dengan nilai arbitrer.

| Token | Nilai | Dipakai untuk |
|---|---|---|
| `primer` | `#0071E3` | Tombol utama, tautan, item menu aktif (teks), segmen terpilih |
| `primer-muda` | `#E8F1FC` | Latar item menu aktif, lencana Diproses, tab aktif |
| `latar` | `#F5F5F7` | Latar halaman dan sidebar, latar segmen/tab |
| `kartu` | `#FFFFFF` | Kartu konten, topbar |
| `garis` | `#E5E5EA` | Garis tepi kartu dan pemisah tabel |
| `teks` | `#1D1D1F` | Teks utama, tombol hitam "Terapkan", panel kiri login |
| `teks-redup` | `#86868B` | Label, keterangan, header tabel (huruf kapital kecil) |
| `sukses` | teks `#1E7E34`, latar `#E6F6EC` | Lencana Selesai/Tersedia/Aman, jumlah mutasi positif (`#27AE60`) |
| `peringatan` | teks `#B26A00`, latar `#FFF4E5` | Lencana Menipis (produk), Pembatalan (mutasi) |
| `bahaya` | teks `#C62828`, latar `#FDECEC`, tombol `#FF3B30` | Lencana Dibatalkan/Habis/Menipis (stok), kotak galat, tombol Konfirmasi batal, stok di bawah ambang (`#EB5757`) |
| `aksen-logo` | `#C2610A` | Ikon cangkir di kotak logo bersudut membulat |

## 3. Tipografi

- Font **Inter** (muat dari `https://fonts.bunny.net` — bawaan Laravel — atau Google Fonts), fallback `ui-sans-serif, system-ui`.
- Judul halaman: 24 px, semibold. Judul kartu: 17 px, semibold. Teks isi: 14 px. Label/header tabel: 11–12 px, huruf kapital, `tracking-wide`, warna `teks-redup`. Total besar (form penjualan): 22 px, bold.

## 4. Tata letak dan komponen

| Komponen | Spesifikasi |
|---|---|
| Topbar | Tinggi 60 px, putih, garis bawah `garis`. Logo 32 px kotak oranye `rounded-lg` + "Kedai Rasa Kita" (semibold 17 px) + pemisah vertikal + subjudul abu. Kanan: pil abu berisi avatar bulat kecil + "Kasir: **Kasir 1**", lalu "Keluar" |
| Sidebar | Lebar 240 px, latar `latar`, garis kanan. Item: ikon 16 px + teks 15 px, padding 10×16, `rounded-lg`; aktif = latar `primer-muda`, teks `primer` semibold. Kartu tanggal di bawah: putih, `rounded-xl`, tanggal + 4 lencana kecil abu (TPS OAS KMS MIS) |
| Kartu | Putih, `rounded-2xl` (16 px), garis `garis`, bayangan sangat halus, padding 20–24 px |
| Tombol utama | `primer`, teks putih semibold, `rounded-lg` (10 px), tinggi 40–44 px |
| Tombol sekunder | Putih, garis `garis`, teks `teks` |
| Tombol bahaya garis | Putih, garis dan teks merah |
| Segmen pilihan (layanan/metode) | Wadah `latar` `rounded-lg` p-1; opsi terpilih: putih + bayangan (layanan) atau `primer` + teks putih (metode) |
| Chip kategori | Pil `rounded-full` garis abu; aktif = `primer` teks putih |
| Lencana status | Pil kecil 11–12 px semibold: Diproses (biru), Selesai (hijau), Dibatalkan (merah) |
| Tabel | Header huruf kapital kecil abu; baris tinggi ±50 px; pemisah tipis; angka uang rata kanan dan tebal |
| Input | Tinggi 40 px, `rounded-lg`, garis `garis`, fokus cincin `primer` |
| Kotak galat | Latar `#FDECEC`, garis merah muda, ikon lingkaran merah "!", teks merah 13 px |
| Kotak info kaki | Ikon "i" abu + teks 12 px abu di bawah kartu |

## 5. Responsif (KNF06)

- Lebar ≥ 1280 px: sesuai desain (sidebar tetap, dua kolom di form penjualan dan detail).
- 1024–1279 px (tablet kasir mendatar): sidebar boleh menyempit (ikon + teks kecil), kartu produk 2 kolom, rincian pesanan tetap di kanan.
- < 1024 px: sidebar menjadi menu lipat; kolom-kolom bertumpuk vertikal.

## 6. Teks tetap (salin persis)

| Lokasi | Teks |
|---|---|
| Login, panel kiri | "Kedai Rasa Kita." / "Sistem Informasi Manajemen Terintegrasi untuk operasional kasir, stok, dan laporan dalam satu tempat." / "Simulasi Proyek PMSI • 2026" |
| Login, kartu | "Masuk ke Sistem" / "Silakan masuk menggunakan akun staf terdaftar." |
| Form penjualan, kaki | "Setelah disimpan: status = Diproses, stok bahan berkurang menurut resep, nota dan order slip tersedia." |
| Daftar transaksi, kaki | "Kasir melihat transaksi yang ia buat; Manajer/Pemilik melihat seluruh transaksi." |
| Detail, kotak aturan | "Aturan Sistem (KF16): Pembatalan wajib menyertakan alasan, mengembalikan saldo stok sesuai resep, dan bersifat final." |
| Dapur, kaki | "Catatan Sistem (TR3): Mengubah status ke Selesai mencatat log status otomatis dan bersifat final tanpa mengubah saldo stok." |
