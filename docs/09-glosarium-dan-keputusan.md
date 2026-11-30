# 09 — Glosarium dan Keputusan

## A. Glosarium

| Istilah | Arti |
|---|---|
| **TPS** (Transaction Processing System) | Modul transaksi rutin: penjualan, status, pembatalan, stok, pembelian |
| **OAS** (Office Automation System) | Modul dokumen: nota, order slip, dokumen pembelian, laporan harian |
| **KMS** (Knowledge Management System) | Modul pengetahuan: resep, SOP, panduan masalah |
| **MIS** (Management Information System) | Dashboard indikator untuk manajer |
| **Transaksi** | Satu pesanan pelanggan yang dibayar di kasir (`transaksi_penjualan`) |
| **Rincian / item** | Baris produk dalam transaksi (`detail_penjualan`) |
| **Resep (terstruktur)** | Daftar bahan dan takaran per 1 porsi produk (`resep_bahan`); dasar pengurangan stok |
| **Takaran** | Banyaknya bahan untuk 1 porsi (`jumlah_takaran`) |
| **Mutasi stok** | Satu catatan perubahan saldo bahan (`mutasi_stok`); kumpulan mutasi satu bahan = **kartu stok** (DP4) |
| **Ambang minimum** | Batas stok; di bawahnya bahan berstatus **Menipis** |
| **Order slip** | Lembar pesanan untuk dapur (DP2), bernomor sama dengan transaksi |
| **Nota** | Bukti pembayaran untuk pelanggan (DP1) |
| **Log status** | Riwayat perubahan status transaksi (`log_status_transaksi`) |
| **Status final** | Selesai atau Dibatalkan; tidak bisa diubah lagi |
| **Tanggal simulasi** | Sabtu, 28 November 2026 — tanggal fiktif yang dipakai di seluruh laporan |
| **F1–F8** | Kode aliran integrasi antarmodul di laporan (contoh F1 = resep KMS dipakai TPS, F3 = perubahan stok) |
| **KF / KNF** | Kebutuhan fungsional / nonfungsional (laporan Tabel 12 dan 13) |
| **TR / DP / PN / LM** | Kode transaksi rutin / dokumen penting / pengetahuan / laporan manajerial di laporan |
| **AB-xx** | Kode aturan bisnis di `02-aturan-bisnis.md` |
| **UJ-xx** | Kode kasus uji di `06-kasus-uji.md` |
| **Tahap 1 / Tahap 2** | Tahap 1 = pengumpulan 30 Nov 2026 (TPS inti); Tahap 2 = 7 Des 2026 (progres ≥ 50%, video, GitHub) |

## B. Keputusan yang sudah diambil

| No | Keputusan | Alasan |
|---|---|---|
| K-01 | Laravel terbaru (13.x), PHP ≥ 8.3, MySQL lewat DBngin, DBeaver | Permintaan pengguna; laporan menyebut Laravel + MySQL InnoDB |
| K-02 | Blade + Tailwind, tanpa starter kit, autentikasi manual | Mudah dijelaskan di video; tidak menambah tabel di luar ERD |
| K-03 | Tabel dan kolom berbahasa Indonesia persis seperti ERD; PK `id_<entitas>`; tanpa `created_at`/`updated_at` | Skema sudah tercantum di laporan yang dinilai dosen |
| K-04 | Tabel `users` bawaan Laravel dihapus; autentikasi memakai `pengguna`; sesi dan cache memakai driver `file` | Menghindari tabel di luar ERD |
| K-05 | "Ingat saya" dan "Lupa kata sandi?" tidak dibuat | Tidak ada di kebutuhan; tabel `pengguna` tidak punya `remember_token` |
| K-06 | Logika bisnis di kelas Service; controller tipis | Struktur MVC jelas untuk penjelasan source code |
| K-07 | Pengembalian stok saat pembatalan memakai angka mutasi penjualan asli, bukan resep saat ini | Tetap benar walau resep diubah setelah penjualan |
| K-08 | Ubah metode bayar/catatan tidak menulis log status | Status tidak berubah (laporan Tabel 46 langkah 3) |
| K-09 | Kasir hanya bisa melihat dan mengubah transaksinya sendiri; manajer boleh membatalkan transaksi siapa pun; admin hanya melihat | Laporan Tabel 25 dan KF12 |
| K-10 | Staf dapur mendapat halaman antrean sederhana di Tahap 1 | KF14 menyebut dapur boleh Tandai Selesai; order slip cetak tetap Tahap 2 |
| K-11 | Data master hanya lewat seeder di Tahap 1; CRUD di Tahap 2 | Cakupan Tahap 1 = input dan update transaksi |
| K-12 | Perintah `stok:atur` mencatat mutasi jenis `koreksi` | Diperlukan untuk UJ-06 tanpa melanggar AB-21 |
| K-13 | `TANGGAL_SIMULASI` di `.env` untuk menetapkan tanggal 28 Nov 2026 | Nomor transaksi dan tangkapan layar cocok dengan laporan |
| K-14 | Item menu Tahap 2 tampil nonaktif berlabel "Tahap 2" | Menu tetap sesuai desain dan jujur soal progres |
| K-15 | Nomor transaksi diurutkan per tanggal dengan kunci baris di dalam transaksi database | Mencegah nomor ganda (AB-13) |
| K-16 | Seluruh 15 tabel ERD dimigrasikan sejak Tahap 1 | Skema langsung sama dengan laporan; Tahap 2 tinggal menambah fitur |

## C. Keputusan baru (diisi agen)

Catat di sini setiap asumsi atau keputusan yang belum tercakup dokumen, beserta alasannya. Tanyakan ke pengguna bila keputusan memengaruhi skema, aturan bisnis, atau tampilan yang terlihat di laporan.

| No | Tanggal | Keputusan | Alasan |
|---|---|---|---|
| K-17 | 2026-11-30 | Database MySQL `kedai_rasa_kita` dijalankan di DBngin (`127.0.0.1:3306`, user `root` tanpa sandi) dan sudah dibuat sebelum Langkah 1 | Lingkungan lokal standar pengembangan |
| K-18 | 2026-11-30 | `GET /stok` dan `GET /stok/{bahan}` merender satu view `stok/index.blade.php`. Tanpa parameter `{bahan}`, panel Kartu Stok otomatis memilih bahan menipis pertama (atau `B01` jika tidak ada yang menipis); dropdown bahan mengarahkan ke `/stok/{bahan}` | Sesuai desain `GD-01_stok-dan-kartu-mutasi.png` yang menggabungkan tabel saldo dan panel kartu stok dalam satu layar |
| K-19 | 2026-11-30 | Tanpa parameter query tanggal, `/transaksi` langsung menyaring transaksi ke hari ini (`now()->toDateString()`, mengikuti `TANGGAL_SIMULASI`) dan mengisi kedua input tanggal. Bila pengguna mengosongkan kedua input tanggal lalu menekan Terapkan, tampilkan semua tanggal | Sesuai kebutuhan filter rentang tanggal dengan default hari ini namun tetap memungkinkan melihat seluruh riwayat |
| K-20 | 2026-11-30 | Semua FK yang belum disebut aksi `onDelete`-nya di `03-database.md` memakai `restrictOnDelete()` (termasuk FK nullable `mutasi_stok.id_transaksi`, `mutasi_stok.id_dokumen`, `id_penyetuju`, `id_penerima`, `id_peninjau`), kecuali `artikel_pengetahuan.id_produk` yang memakai `nullOnDelete()` | Data transaksi dan jejak audit tidak boleh kehilangan rujukan (pengguna/produk cukup dinonaktifkan lewat kolom `aktif`), sedangkan artikel KMS tetap disimpan walau produk dihapus |
| K-21 | 2026-11-30 | `SESSION_EXPIRE_ON_CLOSE=true` diaktifkan di `.env` dan `.env.example` | Ketika `TANGGAL_SIMULASI=2026-11-28` digunakan pada tanggal sistem setelah 28 Nov 2026, `Carbon::setTestNow()` membuat header `Expires` cookie bernilai 28 Nov 2026 sehingga dianggap sudah kadaluwarsa oleh browser. Dengan `SESSION_EXPIRE_ON_CLOSE=true`, cookie sesi tidak menyertakan tanggal `Expires` masa lalu dan sesi berjalan normal di browser |
| K-22 | 2026-11-30 | Halaman awal setelah login (AB-28) untuk peran `manajer` dan `admin` diubah menjadi `/dashboard` pada Tahap 2 | Sesuai `docs/11-tahap-2.md` Bagian D bahwa Dashboard Manajemen menjadi beranda utama bagi Manajer dan Admin Sistem |
| K-23 | 2026-11-30 | Grafik tren pendapatan harian (LM2) pada Dashboard dirender menggunakan SVG murni di Blade tanpa menambah paket Chart.js | Tidak menambah dependensi NPM baru, merender seketika tanpa jeda animasi canvas, dan tetap mengikuti gaya visual desain Figma `FG-4_dashboard-manajemen.png` |
| K-24 | 2026-11-30 | Manajer diberi item menu `Data Master & Resep` di sidebar (mengakses tab Produk & Resep, Bahan Baku, dan Kategori Menu), sedangkan Staf Gudang mengakses tab Bahan Baku dan Pemasok melalui menu `Bahan & Pemasok` | Selaras dengan matriks hak akses di `02-aturan-bisnis.md` bagian E dan spesifikasi rute `11-tahap-2.md` bagian A.1 |
| K-25 | 2026-11-30 | Fitur opsi KF26 (draf pembelian otomatis dari stok menipis lewat tombol `+ Buat Dokumen Pembelian` di halaman Stok) dan KF27 (filter periode Dashboard: Hari ini, 7 hari, 30 hari) ikut diimplementasikan di Tahap 2 | Melengkapi alur integrasi LM4 → TR5 dan memudahkan demonstrasi pada video presentasi |
| K-26 | 2026-11-30 | **Fitur tambahan — Notifikasi Operasional per Peran & Pencarian Cepat Global (`NotifikasiService`)**: (1) Lonceng notifikasi di navbar disusun per peran berdasarkan prinsip *hanya menampilkan hal yang dapat ditindaklanjuti oleh peran tersebut*: Kasir (transaksi miliknya yang Diproses [tindakan] + produk Habis AB-24 [info]); Staf Dapur (antrean pesanan Diproses terlama di atas [tindakan]); Staf Gudang (bahan Menipis AB-23 [tindakan] + dokumen Disetujui siap diterima AB-38 [tindakan] + dokumen miliknya yang Ditolak hari ini [info]); Manajer (dokumen Diajukan menunggu persetujuan AB-37 [tindakan] + bahan Menipis LM4 [info]); Admin (bahan Menipis [info saja]). Lencana angka merah di lonceng hanya menghitung item yang *perlu tindakan* tanpa menambah tabel database baru. (2) Sisi kiri navbar dilengkapi **Pencarian Cepat Global (`Ctrl / ⌘ K`)** untuk mencari dan melompat langsung ke transaksi, produk/resep, bahan baku/kartu stok, atau dokumen pembelian sesuai hak akses peran pengguna | Meningkatkan nilai guna operasional navbar sekaligus menjaga konsistensi hak akses AB-25/AB-37/AB-38 dan aturan larangan mengubah skema 15 tabel ERD |
| K-27 | 2026-11-30 | **Standarisasi UI/UX & Waktu Operasional Real-Time**: (1) Seluruh ikon emoji/simbol dihapus dan diganti dengan SVG **Lucide Icons (`lucide`)** di semua halaman dan peran, termasuk kotak logo yang diselaraskan ke warna `primer` (`#0071E3`). (2) Sidebar dijadikan *full-height* (logo di atas, menu dikelompokkan per kategori fungsi di tengah, kartu profil pengguna di bawah, dilengkapi fitur *collapse* `<<` / `>>`). (3) `TANGGAL_SIMULASI` di `.env` dan `.env.example` dikosongkan secara bawaan agar aplikasi berjalan *real-time* (WIB), sementara `phpunit.xml` tetap memakai `2026-11-28` untuk pengujian otomatis | Menyajikan antarmuka profesional yang konsisten serta memastikan pemakaian langsung mencatat tanggal/jam *real-time* tanpa merusak pengujian otomatis laporan |
| K-28 | 2026-11-30 | Nama akun pengguna di `PenggunaSeeder` diganti dari label generik (`Manajer Kedai`, `Kasir 1`, dst.) menjadi nama staf realistis: Budi Santoso (`manajer`), Siti Rahmawati (`kasir1`), Rizky Pratama (`kasir2`), Dimas Saputra (`dapur1`), Lestari Putri (`dapur2`), Hendra Wijaya (`gudang1`), Andi Nugroho (`admin`), dan Rina Kartika (`nonaktif`), dengan alamat surel login tetap sama | Membuat tampilan kartu profil, daftar transaksi, kartu mutasi stok, dan dokumen pembelian terlihat seperti sistem operasional sungguhan tanpa mengubah kredensial login pengujian |
| K-29 | 2026-11-30 | Pada halaman Pengguna & Peran (`/pengguna`), Admin Sistem tidak dapat menambahkan akun baru dengan peran `admin` maupun mengubah peran pengguna lain menjadi `admin` (pilihan peran hanya menampilkan Kasir, Staf Dapur, Staf Gudang, dan Manajer/Pemilik; sedangkan saat mengedit akun Admin sendiri, peran dan status aktif terkunci sesuai AB-34) | Mencegah duplikasi akun super-admin pada sistem kedai satu outlet |
