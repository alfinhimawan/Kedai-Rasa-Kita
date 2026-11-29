# 01 — Brief Proyek

## Konteks

**Kedai Rasa Kita** adalah kedai kopi dan makanan **fiktif** (satu lokasi) yang dipakai sebagai studi kasus PBL mata kuliah Praktik Manajemen Sistem Informasi. Seluruh data adalah simulasi, bukan data usaha nyata.

Masalah yang ingin diselesaikan:

| Kode | Masalah | Jawaban sistem |
|---|---|---|
| M1 | Penjualan dicatat manual, rawan salah hitung | Form penjualan dengan total otomatis |
| M2 | Stok bahan tidak diketahui sampai habis | Stok berkurang otomatis menurut resep, riwayat stok |
| M3 | Resep dan SOP tersebar | Resep terstruktur (dipakai TPS), KMS |
| M4 | Kendala harian tidak didokumentasikan | Laporan harian (rancangan) |
| M5 | Manajer tidak punya ringkasan terkini | Dashboard MIS (Tahap 2) |

## Sistem besar (empat modul dalam satu aplikasi)

| Modul | Fungsi | Status pembangunan |
|---|---|---|
| **TPS** | Penjualan, perubahan status, pembatalan, stok, pembelian bahan | **Tahap 1 sekarang** (sebagian), sisanya Tahap 2 |
| **OAS** | Nota, order slip, dokumen pembelian, laporan harian | Tahap 2 / rancangan |
| **KMS** | Resep, SOP, panduan masalah | Resep terstruktur dipakai TPS; sisanya rancangan |
| **MIS** | Dashboard 5 indikator | Tahap 2 |

Arsitektur: **monolit modular** — satu aplikasi Laravel, satu database MySQL, satu login.

## Peran pengguna

| Peran (nilai enum) | Nama tampil | Tugas di Tahap 1 |
|---|---|---|
| `kasir` | Kasir | Input penjualan, lihat daftar/detail transaksi miliknya, Tandai Selesai, ubah bayar/catatan, batalkan; lihat stok |
| `staf_dapur` | Staf Dapur | Lihat antrean pesanan berstatus Diproses, Tandai Selesai |
| `staf_gudang` | Staf Gudang | Lihat stok dan riwayat stok |
| `manajer` | Manajer/Pemilik | Lihat semua transaksi dan detail, batalkan transaksi; lihat stok |
| `admin` | Admin Sistem | Lihat semua transaksi dan detail; lihat stok |

Hak akses lengkap ada di `02-aturan-bisnis.md` bagian Hak Akses.

## Ruang lingkup

### Tahap 1 — dikerjakan sekarang (untuk pengumpulan 30 November 2026)

| Fitur | Kebutuhan | Kasus uji |
|---|---|---|
| Login, logout, menu per peran, halaman 403 | KF01, KF02 | UJ-01, UJ-02 |
| Form input penjualan + validasi stok + penomoran | KF07–KF11 | UJ-04 – UJ-07 |
| Daftar transaksi dengan filter | KF12 | UJ-08 |
| Detail transaksi + riwayat status | KF13 | UJ-09 |
| Tandai Selesai, ubah bayar/catatan, batalkan | KF14–KF16 | UJ-10 – UJ-13 |
| Riwayat stok (kartu mutasi) per bahan | KF17 | UJ-14 |
| Antrean pesanan untuk staf dapur (sederhana) | KF14 | bagian dari UJ-10 |

Data master (produk, kategori, bahan, pemasok, resep, pengguna) **diisi lewat seeder**, belum ada halaman kelolanya.

### Tahap 2 — tenggat 7 Desember 2026 (jangan dikerjakan sekarang kecuali diminta)

CRUD data master dan resep (KF03–KF06, UJ-03), pembelian bahan: ajukan, setujui, terima (KF18–KF20, UJ-15, UJ-16), nota dan order slip cetak (KF21), dashboard MIS (KF25).

### Rancangan / opsi (setelah Tahap 2)

Laporan harian (KF22), KMS artikel (KF23, KF24), draf pembelian dari stok menipis (KF26), filter periode dashboard (KF27).

## Kebutuhan nonfungsional yang relevan

| Kode | Kebutuhan | Penerapan |
|---|---|---|
| KNF01 | Hanya pengguna terdaftar; peran dibatasi | Login dengan hash; middleware peran di setiap rute |
| KNF02 | Stok tidak pernah negatif; tidak ada penjualan tanpa pengurangan stok | `DB::transaction` + `lockForUpdate` + validasi sebelum simpan |
| KNF03 | Setiap perubahan status/stok terlacak | `log_status_transaksi` dan `mutasi_stok` mencatat pengguna dan waktu |
| KNF04 | Pesan galat jelas, berbahasa Indonesia | Pesan menyebut bahan dan jumlahnya |
| KNF05 | Daftar transaksi < 3 detik | Indeks pada `waktu_transaksi` dan `status` |
| KNF06 | Responsif di komputer atau tablet kasir | Tailwind, tata letak menyesuaikan lebar ≥ 1024 px |
| KNF07 | Data simulasi dapat dibuat ulang identik | Seeder tanpa nilai acak |
| KNF08 | Skema dapat dibangun ulang | Migrasi dan seeder di repositori |

## Tenggat

| Tanggal | Yang dikumpulkan |
|---|---|
| 30 November 2026 | Laporan PDF berisi tangkapan layar TPS Tahap 1 (Gambar 16–22, Tabel 51) |
| 7 Desember 2026 | Video presentasi 5–7 menit (progres ≥ 50%, penjelasan source code dan struktur MVC, demo) + repositori GitHub diperbarui |
