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
| `primer` | `#0071E3` | Tombol utama, kotak logo (`coffee`), tautan, latar item menu sidebar aktif, segmen terpilih |
| `primer-muda` | `#E8F1FC` | Latar avatar profil sidebar, lencana Diproses, tab aktif |
| `latar` | `#F5F5F7` | Latar halaman, latar input pencarian, latar segmen/tab |
| `kartu` | `#FFFFFF` | Kartu konten, sidebar, navbar |
| `garis` | `#E5E5EA` | Garis tepi kartu, sidebar, navbar, dan pemisah tabel |
| `teks` | `#1D1D1F` | Teks utama, tombol hitam "Terapkan", panel kiri login |
| `teks-redup` | `#86868B` | Label, keterangan, subjudul kategori sidebar, header tabel (huruf kapital kecil) |
| `sukses` | teks `#1E7E34`, latar `#E6F6EC` | Lencana Selesai/Tersedia/Aman, titik status aktif profil, jumlah mutasi positif (`#27AE60`) |
| `peringatan` | teks `#B26A00`, latar `#FFF4E5` | Lencana Menipis (produk), Pembatalan (mutasi), notifikasi pesanan diproses |
| `bahaya` | teks `#C62828`, latar `#FDECEC`, tombol `#FF3B30` | Lencana Dibatalkan/Habis/Menipis (stok), lencana angka merah lonceng notifikasi, kotak galat, tombol Konfirmasi batal, stok di bawah ambang (`#EB5757`) |
| `aksen-logo` | `#C2610A` | Token cadangan di CSS; kotak logo di halaman login dan sidebar kini memakai `primer` (`#0071E3`) dengan ikon garis putih Lucide `coffee` agar selaras dengan palet warna utama |

## 3. Tipografi & Ikonografi

- Font **Inter** (muat dari `https://fonts.bunny.net` — bawaan Laravel — atau Google Fonts), fallback `ui-sans-serif, system-ui`.
- Judul halaman: 24 px, semibold. Judul kartu: 17 px, semibold. Teks isi: 14 px. Label/header tabel: 11–12 px, huruf kapital, `tracking-wide`, warna `teks-redup`. Total besar (form penjualan): 22 px, bold.
- **Ikonografi**: seluruh ikon di aplikasi menggunakan pustaka **Lucide Icons (`lucide`)** melalui atribut `data-lucide="..."` yang dirender menjadi SVG garis tipis (`stroke-width="2"`). **Jangan menggunakan ikon emoji atau karakter simbol Unicode**.

## 4. Tata letak dan komponen

| Komponen | Spesifikasi |
|---|---|
| Sidebar Full-Height | Lebar `w-64` (256 px), putih, garis kanan `garis`, membentang penuh dari atas ke bawah (`sticky top-0 h-screen`), dapat diperkecil menjadi mode ikon `w-18` (72 px) lewat tombol bulat `chevrons-left` / `chevrons-right` (`<<` / `>>`) dengan status disimpan di `localStorage`. **Atas**: kotak logo `primer` (`rounded-xl`) + `"Kedai Rasa Kita"` + subjudul `"Sistem Operasional"`. **Tengah**: menu yang dikelompokkan per kategori fungsi (subjudul huruf kapital kecil `10.5px`); item aktif berlatar `primer` dengan teks & ikon putih (`rounded-xl`), serta *floating tooltip* di sebelah kanan saat mode diperkecil. **Bawah**: kartu profil pengguna (`rounded-xl`) berisi avatar inisial bulat (`primer-muda` dengan titik hijau `sukses`), nama lengkap, dan alamat surel |
| Navbar Konten | Tinggi 64 px (`h-16`), putih semi-transparan (`bg-white/90 backdrop-blur-md`), garis bawah `garis`, hanya di atas area konten kanan. **Kiri**: komponen Pencarian Cepat Global (`Ctrl / ⌘ K`). **Kanan**: tombol Lonceng Notifikasi Operasional dan tombol `"Keluar"` berikon `log-out` |
| Pencarian cepat global | Input di sisi kiri navbar (`max-w-md`, tinggi 36 px, `rounded-xl`, latar `latar/70`), ikon `search` di kiri, lencana `<kbd>Ctrl / ⌘ K</kbd>` di kanan. Saat difokuskan atau diketik (maupun lewat pintasan `Ctrl+K` di Windows/Linux atau `⌘K` di Mac), membuka panel *dropdown* (`rounded-2xl`, `shadow-xl`) berisi hasil pencarian instan lintas Transaksi, Produk/Resep, Bahan Baku/Kartu Stok, dan Dokumen Pembelian sesuai hak akses peran pengguna |
| Notifikasi operasional | Tombol lonceng (`bell`, `w-9 h-9 rounded-xl`) di kanan navbar. Lencana angka merah (`bg-bahaya-tombol`) di sudut kanan atas lonceng **hanya menghitung item yang Perlu Tindakan** (tidak menghitung item *Informasi*). Saat diklik, membuka panel *dropdown* (`w-90 rounded-2xl shadow-xl`) yang mengelompokkan daftar notifikasi ke dalam seksi **Perlu Tindakan** dan **Informasi** sesuai peran pengguna (`NotifikasiService`, lihat keputusan `K-26`) |
| Kartu | Putih, `rounded-2xl` (16 px), garis `garis`, bayangan sangat halus, padding 20–24 px |
| Tombol utama | `primer`, teks putih semibold, `rounded-xl` (12 px), tinggi 40–44 px, dilengkapi ikon Lucide yang relevan |
| Tombol sekunder | Putih atau `latar`, garis `garis`, teks `teks`, dilengkapi ikon Lucide |
| Tombol bahaya garis | Putih, garis dan teks merah, dilengkapi ikon Lucide |
| Segmen pilihan (layanan/metode) | Wadah `latar` `rounded-xl` p-1; tiap opsi dilengkapi ikon Lucide (`utensils`, `shopping-bag` untuk layanan; `banknote`, `qr-code`, `landmark` untuk metode bayar); opsi terpilih: putih + bayangan (layanan) atau `primer` + teks putih (metode) |
| Chip kategori & tab filter | Pil `rounded-full` atau `rounded-lg` dengan ikon Lucide pada setiap tab status/master; aktif = `primer` teks putih atau putih berbayangan |
| Lencana status | Pil kecil 11–12 px semibold: Diproses (biru), Selesai (hijau), Dibatalkan (merah) |
| Tabel | Header huruf kapital kecil abu; baris tinggi ±50 px; pemisah tipis; angka uang rata kanan dan tebal |
| Input | Tinggi 40 px, `rounded-xl`, garis `garis`, fokus cincin `primer` |
| Kotak galat | Latar `#FDECEC`, garis merah muda, ikon Lucide `alert-circle` merah, teks merah 13 px |
| Kotak info kaki | Ikon Lucide `info` abu + teks 12 px abu di bawah kartu |

## 5. Responsif (KNF06)

- Lebar ≥ 1280 px: sesuai desain (sidebar tetap atau dapat diperkecil pengguna, dua kolom di form penjualan dan detail, baris filter Daftar Transaksi satu baris proporsional).
- 1024–1279 px (tablet kasir mendatar): sidebar dapat diperkecil ke mode ikon (`72 px`), kartu produk 2 kolom, rincian pesanan tetap di kanan.
- < 1024 px: baris filter dan kolom-kolom konten membungkus (*flex-wrap* / bertumpuk vertikal) tanpa memotong teks tombol.

## 6. Teks tetap (salin persis)

| Lokasi | Teks |
|---|---|
| Login, panel kiri | `"Kedai Rasa Kita."` / `"Sistem Informasi Manajemen Terintegrasi untuk operasional kasir, stok, dan laporan dalam satu tempat."` / `"© 2026 Kedai Rasa Kita • Sistem Informasi Operasional"` |
| Login, kartu | `"Masuk ke Sistem"` / `"Silakan masuk menggunakan akun staf terdaftar."` |
| Form penjualan, kaki | `"Setelah disimpan: status = Diproses, stok bahan berkurang menurut resep, nota dan order slip tersedia."` |
| Daftar transaksi, kaki | `"Kasir melihat transaksi yang ia buat; Manajer/Pemilik melihat seluruh transaksi."` |
| Detail, kotak aturan | `"Aturan Sistem (KF16): Pembatalan wajib menyertakan alasan, mengembalikan saldo stok sesuai resep, dan bersifat final."` |
| Dapur, kaki | `"Catatan Sistem (TR3): Mengubah status ke Selesai mencatat log status otomatis dan bersifat final tanpa mengubah saldo stok."` |
