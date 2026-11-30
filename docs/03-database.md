# 03 — Database

Basis data **MySQL** (InnoDB, `utf8mb4`), dijalankan lewat **DBngin** dan diperiksa dengan **DBeaver**. Skema ini sama dengan ERD dan kamus data di laporan (Gambar 15, Tabel 36, Tabel 37). **Jangan menambah atau menghapus tabel/kolom tanpa izin pengguna.**

Gambar ERD: `sumber/diagram/erd.png`.

## 1. Koneksi (`.env`)

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kedai_rasa_kita
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync

APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta
```

Database `kedai_rasa_kita` dibuat dulu di DBeaver (charset `utf8mb4`, collation `utf8mb4_unicode_ci`). Laravel 13 menyimpan zona waktu di `config/app.php` (`'timezone' => env('APP_TIMEZONE', 'UTC')` atau ditulis langsung `'Asia/Jakarta'`).

## 2. Penyesuaian bawaan Laravel

- **Hapus** migrasi bawaan `0001_01_01_000000_create_users_table.php` (tabel `users`, `password_reset_tokens`, `sessions`) dan model `app/Models/User.php`. Tabel pengguna sistem ini adalah `pengguna`. Sesi dan cache memakai driver `file`, jadi tabel `sessions` tidak dibutuhkan.
- Migrasi bawaan `cache` dan `jobs` boleh dibiarkan (tabel kerangka kerja, bukan bagian ERD).
- Di `config/auth.php`, ganti provider `users` agar memakai `App\Models\Pengguna::class`.
- Semua model memakai `public $timestamps = false;` karena ERD tidak punya `created_at`/`updated_at`. Waktu dicatat di kolom eksplisit (`waktu_transaksi`, `waktu_perubahan`, `waktu`, `diperbarui_pada`).
- Semua kunci utama bernama `id_<entitas>` (bukan `id`). Di model: `protected $primaryKey = 'id_transaksi';` dst.
- Nama tabel bentuk tunggal sesuai ERD. Di model: `protected $table = 'transaksi_penjualan';` dst.

## 3. Tabel dan kolom

Notasi tipe Laravel. `PK` kunci utama, `FK` kunci asing, `UQ` unik, `NULL` boleh kosong. Semua `id_*` = `unsignedBigInteger` (`$table->id('id_x')` untuk PK).

### 3.1 `pengguna` (Umum)
| Kolom | Tipe | Kunci | Keterangan |
|---|---|---|---|
| id_pengguna | id | PK | |
| nama | string(100) | | Nama lengkap |
| email | string(100) | UQ | Untuk login |
| password | string(255) | | Hash (`Hash::make`) |
| peran | enum: `admin`,`manajer`,`kasir`,`staf_gudang`,`staf_dapur` | | |
| aktif | boolean (tinyint 1), default 1 | | 0 = tidak bisa login |

### 3.2 `kategori_produk` (TPS, data master)
| Kolom | Tipe | Kunci | Keterangan |
|---|---|---|---|
| id_kategori | id | PK | |
| nama_kategori | string(50) | UQ | Kopi, Non-Kopi, Makanan Ringan, Makanan Berat |

### 3.3 `produk` (TPS, data master)
| Kolom | Tipe | Kunci | Keterangan |
|---|---|---|---|
| id_produk | id | PK | |
| id_kategori | FK → kategori_produk | FK | `restrictOnDelete` |
| kode_produk | string(10) | UQ | P01, P02, … |
| nama_produk | string(100) | | |
| harga_jual | decimal(12,2) | | Harga saat ini |
| aktif | boolean, default 1 | | Tampil di form penjualan bila 1 |

### 3.4 `pemasok` (TPS, data master)
| Kolom | Tipe | Kunci | Keterangan |
|---|---|---|---|
| id_pemasok | id | PK | |
| nama_pemasok | string(100) | | |
| kontak | string(50) | | |

### 3.5 `bahan_baku` (TPS, data master + stok)
| Kolom | Tipe | Kunci | Keterangan |
|---|---|---|---|
| id_bahan | id | PK | |
| id_pemasok_utama | FK → pemasok, NULL | FK | `nullOnDelete` |
| kode_bahan | string(10) | UQ | B01, B02, … |
| nama_bahan | string(100) | | |
| satuan | enum: `g`,`ml`,`pcs` | | |
| stok_saat_ini | decimal(12,2), default 0 | | Saldo berjalan (AB-21) |
| ambang_minimum | decimal(12,2), default 0 | | Batas Menipis |

### 3.6 `resep_bahan` (TPS/KMS, resep terstruktur)
| Kolom | Tipe | Kunci | Keterangan |
|---|---|---|---|
| id_produk | FK → produk | PK, FK | `cascadeOnDelete` |
| id_bahan | FK → bahan_baku | PK, FK | `restrictOnDelete` |
| jumlah_takaran | decimal(12,2) | | Takaran per 1 porsi |

Kunci utama gabungan: `$table->primary(['id_produk','id_bahan']);`. Model `ResepBahan` memakai `public $incrementing = false;`. Relasi produk ↔ bahan juga bisa diakses sebagai `belongsToMany` dengan pivot `jumlah_takaran`.

### 3.7 `transaksi_penjualan` (TPS)
| Kolom | Tipe | Kunci | Keterangan |
|---|---|---|---|
| id_transaksi | id | PK | |
| nomor_transaksi | string(20) | UQ | `TRX-YYYYMMDD-NNNN` (AB-12) |
| waktu_transaksi | dateTime | indeks | |
| id_kasir | FK → pengguna | FK | `restrictOnDelete` |
| jenis_layanan | enum: `makan_di_tempat`,`bawa_pulang` | | |
| metode_bayar | enum: `tunai`,`qris`,`transfer` | | |
| status | enum: `diproses`,`selesai`,`dibatalkan`, default `diproses` | indeks | |
| catatan | string(255), NULL | | |

Indeks tambahan: `index(['waktu_transaksi'])`, `index(['status'])` (KNF05).

### 3.8 `detail_penjualan` (TPS)
| Kolom | Tipe | Kunci | Keterangan |
|---|---|---|---|
| id_detail | id | PK | |
| id_transaksi | FK → transaksi_penjualan | FK | `cascadeOnDelete` |
| id_produk | FK → produk | FK | `restrictOnDelete` |
| jumlah | unsignedInteger | | ≥ 1 |
| harga_satuan | decimal(12,2) | | Salinan harga saat transaksi (AB-05) |

### 3.9 `log_status_transaksi` (TPS)
| Kolom | Tipe | Kunci | Keterangan |
|---|---|---|---|
| id_log | id | PK | |
| id_transaksi | FK → transaksi_penjualan | FK | `cascadeOnDelete` |
| id_pengguna | FK → pengguna | FK | `restrictOnDelete` |
| status_lama | enum (sama dengan status), NULL | | NULL pada pencatatan awal |
| status_baru | enum (sama dengan status) | | |
| keterangan | string(255), NULL | | Alasan; wajib bila status_baru `dibatalkan` |
| waktu_perubahan | dateTime | | |

### 3.10 `mutasi_stok` (TPS, kartu stok)
| Kolom | Tipe | Kunci | Keterangan |
|---|---|---|---|
| id_mutasi | id | PK | |
| id_bahan | FK → bahan_baku | FK | `restrictOnDelete` |
| jenis | enum: `penjualan`,`pembatalan`,`penerimaan`,`koreksi` | | |
| jumlah | decimal(12,2) | | Positif menambah, negatif mengurangi |
| stok_sesudah | decimal(12,2) | | Saldo setelah mutasi |
| id_transaksi | FK → transaksi_penjualan, NULL | FK | Isi bila penjualan/pembatalan (`restrictOnDelete`) |
| id_dokumen | FK → dokumen_pembelian, NULL | FK | Isi bila penerimaan (`restrictOnDelete`) |
| id_pengguna | FK → pengguna | FK | Pemicu mutasi (`restrictOnDelete`) |
| waktu | dateTime | indeks | |
| keterangan | string(255), NULL | | Wajib untuk `koreksi` |

### 3.11 `dokumen_pembelian` (OAS/TPS) — tabel dibuat sekarang, fitur Tahap 2
| Kolom | Tipe | Kunci | Keterangan |
|---|---|---|---|
| id_dokumen | id | PK | |
| nomor_dokumen | string(20) | UQ | `PB-YYYYMMDD-NN`, contoh PB-20261128-01 |
| id_pemasok | FK → pemasok | FK | `restrictOnDelete` |
| id_pembuat | FK → pengguna | FK | Staf gudang (`restrictOnDelete`) |
| tanggal_ajuan | date | | |
| status | enum: `diajukan`,`disetujui`,`ditolak`,`diterima`, default `diajukan` | | |
| id_penyetuju | FK → pengguna, NULL | FK | Manajer (`restrictOnDelete`) |
| tanggal_keputusan | date, NULL | | |
| catatan_keputusan | string(255), NULL | | |
| id_penerima | FK → pengguna, NULL | FK | `restrictOnDelete` |
| tanggal_terima | date, NULL | | |

### 3.12 `detail_pembelian` (OAS/TPS) — Tahap 2
| Kolom | Tipe | Kunci | Keterangan |
|---|---|---|---|
| id_detail_pembelian | id | PK | |
| id_dokumen | FK → dokumen_pembelian | FK | `cascadeOnDelete` |
| id_bahan | FK → bahan_baku | FK | `restrictOnDelete` |
| jumlah_diajukan | decimal(12,2) | | |
| perkiraan_harga | decimal(12,2) | | Per satuan |
| jumlah_diterima | decimal(12,2), NULL | | |
| harga_aktual | decimal(12,2), NULL | | Per satuan |

### 3.13 `laporan_harian` (OAS) — rancangan
| Kolom | Tipe | Kunci | Keterangan |
|---|---|---|---|
| id_laporan | id | PK | |
| tanggal | date | UQ | Satu laporan per hari |
| id_pembuat | FK → pengguna | FK | `restrictOnDelete` |
| status | enum: `draf`,`dikirim`,`ditinjau`, default `draf` | | |
| id_peninjau | FK → pengguna, NULL | FK | `restrictOnDelete` |
| tindak_lanjut | text, NULL | | |

### 3.14 `artikel_pengetahuan` (KMS) — rancangan
| Kolom | Tipe | Kunci | Keterangan |
|---|---|---|---|
| id_artikel | id | PK | |
| jenis | enum: `resep`,`sop_pelayanan`,`sop_pengolahan`,`panduan_masalah` | | |
| judul | string(150) | | |
| isi | text | | |
| id_produk | FK → produk, NULL | FK | Untuk jenis resep (`nullOnDelete`) |
| diperbarui_pada | dateTime | | |

### 3.15 `kendala_harian` (OAS/KMS) — rancangan
| Kolom | Tipe | Kunci | Keterangan |
|---|---|---|---|
| id_kendala | id | PK | |
| id_laporan | FK → laporan_harian | FK | `cascadeOnDelete` |
| uraian | text | | |
| id_artikel | FK → artikel_pengetahuan, NULL | FK | `nullOnDelete` |

**Semua 15 tabel dibuat sekarang** (agar skema sama dengan laporan), walaupun halaman untuk tabel Tahap 2/rancangan belum dibuat.

## 4. Urutan migrasi

1. pengguna → 2. kategori_produk → 3. pemasok → 4. produk → 5. bahan_baku → 6. resep_bahan → 7. transaksi_penjualan → 8. detail_penjualan → 9. log_status_transaksi → 10. dokumen_pembelian → 11. detail_pembelian → 12. mutasi_stok → 13. artikel_pengetahuan → 14. laporan_harian → 15. kendala_harian

(`mutasi_stok` setelah `dokumen_pembelian` karena punya FK ke sana.)

## 5. Relasi (21, sesuai Tabel 37 laporan)

| No | Induk → Anak | Kardinalitas | FK |
|---|---|---|---|
| 1 | kategori_produk → produk | 1 : 0..N | id_kategori |
| 2 | produk → resep_bahan | 1 : 0..N | id_produk |
| 3 | bahan_baku → resep_bahan | 1 : 0..N | id_bahan |
| 4 | pemasok → bahan_baku | 0..1 : 0..N | id_pemasok_utama |
| 5 | pemasok → dokumen_pembelian | 1 : 0..N | id_pemasok |
| 6 | dokumen_pembelian → detail_pembelian | 1 : 1..N | id_dokumen |
| 7 | bahan_baku → detail_pembelian | 1 : 0..N | id_bahan |
| 8 | pengguna → transaksi_penjualan | 1 : 0..N | id_kasir |
| 9 | transaksi_penjualan → detail_penjualan | 1 : 1..N | id_transaksi |
| 10 | produk → detail_penjualan | 1 : 0..N | id_produk |
| 11 | transaksi_penjualan → log_status_transaksi | 1 : 1..N | id_transaksi |
| 12 | pengguna → log_status_transaksi | 1 : 0..N | id_pengguna |
| 13 | bahan_baku → mutasi_stok | 1 : 0..N | id_bahan |
| 14 | transaksi_penjualan → mutasi_stok | 0..1 : 0..N | id_transaksi |
| 15 | dokumen_pembelian → mutasi_stok | 0..1 : 0..N | id_dokumen |
| 16 | pengguna → mutasi_stok | 1 : 0..N | id_pengguna |
| 17 | pengguna → dokumen_pembelian | 1 : 0..N | id_pembuat, id_penyetuju, id_penerima |
| 18 | pengguna → laporan_harian | 1 : 0..N | id_pembuat, id_peninjau |
| 19 | laporan_harian → kendala_harian | 1 : 0..N | id_laporan |
| 20 | artikel_pengetahuan → kendala_harian | 0..1 : 0..N | id_artikel |
| 21 | produk → artikel_pengetahuan | 0..1 : 0..N | id_produk |

## 6. Seeder (data master simulasi)

Seeder **tanpa nilai acak** (KNF07). Urutan: `PenggunaSeeder`, `KategoriProdukSeeder`, `PemasokSeeder`, `ProdukSeeder`, `BahanBakuSeeder`, `ResepBahanSeeder`, dipanggil dari `DatabaseSeeder`. **Tidak ada transaksi yang di-seed**: transaksi dibuat lewat aplikasi saat pengujian.

### 6.1 Pengguna (kata sandi semua akun: `rasakita123`)
| Kode | Nama | Email | Peran |
|---|---|---|---|
| U1 | Budi Santoso | manajer@kedairasakita.id | manajer |
| U2 | Siti Rahmawati | kasir1@kedairasakita.id | kasir |
| U3 | Rizky Pratama | kasir2@kedairasakita.id | kasir |
| U4 | Dimas Saputra | dapur1@kedairasakita.id | staf_dapur |
| U5 | Lestari Putri | dapur2@kedairasakita.id | staf_dapur |
| U6 | Hendra Wijaya | gudang1@kedairasakita.id | staf_gudang |
| U7 | Andi Nugroho | admin@kedairasakita.id | admin |
| — | Rina Kartika | nonaktif@kedairasakita.id | kasir, **aktif = 0** (untuk uji AB-26) |

### 6.2 Kategori
Kopi, Non-Kopi, Makanan Ringan, Makanan Berat.

### 6.3 Produk (semua aktif)
| Kode | Produk | Kategori | Harga jual |
|---|---|---|---|
| P01 | Espresso | Kopi | 15000 |
| P02 | Americano | Kopi | 18000 |
| P03 | Cappuccino | Kopi | 24000 |
| P04 | Es Kopi Susu | Kopi | 22000 |
| P05 | Es Teh Manis | Non-Kopi | 8000 |
| P06 | Es Cokelat | Non-Kopi | 20000 |
| P07 | Kentang Goreng | Makanan Ringan | 15000 |
| P08 | Roti Bakar Cokelat | Makanan Ringan | 16000 |
| P09 | Pisang Goreng | Makanan Ringan | 12000 |
| P10 | Nasi Goreng | Makanan Berat | 25000 |
| P11 | Mie Goreng | Makanan Berat | 23000 |
| P12 | Ayam Goreng Tepung | Makanan Berat | 27000 |

### 6.4 Pemasok
| Kode | Nama | Kontak |
|---|---|---|
| PS1 | Toko Kopi Sumber Rasa | 08xx-xxxx-0001 |
| PS2 | Susu Segar Mandiri | 08xx-xxxx-0002 |
| PS3 | Grosir Sembako Makmur | 08xx-xxxx-0003 |
| PS4 | Pasar Segar Jaya | 08xx-xxxx-0004 |
| PS5 | Distributor Frozen Sejahtera | 08xx-xxxx-0005 |

(Kode PS/U hanya untuk dokumen; tabel tidak punya kolom kode untuk pemasok dan pengguna.)

### 6.5 Bahan baku (stok awal)
| Kode | Bahan | Satuan | Stok awal | Ambang min. | Pemasok utama |
|---|---|---|---|---|---|
| B01 | Biji kopi | g | 5000 | 1500 | PS1 |
| B02 | Susu cair | ml | 4000 | 2500 | PS2 |
| B03 | Gula pasir | g | 6000 | 2000 | PS1 |
| B04 | Es batu | g | 20000 | 6000 | PS3 |
| B05 | Teh celup | pcs | 100 | 30 | PS3 |
| B06 | Bubuk cokelat | g | 3000 | 800 | PS3 |
| B07 | Kentang beku | g | 8000 | 2000 | PS5 |
| B08 | Roti tawar | pcs | 40 | 12 | PS3 |
| B09 | Pisang | pcs | 40 | 12 | PS4 |
| B10 | Tepung terigu | g | 5000 | 1500 | PS3 |
| B11 | Nasi putih matang | g | 15000 | 4000 | PS4 |
| B12 | Mi telur | g | 6000 | 1500 | PS3 |
| B13 | Telur | pcs | 120 | 40 | PS4 |
| B14 | Ayam fillet | g | 8000 | 2500 | PS4 |
| B15 | Minyak goreng | ml | 10000 | 3000 | PS3 |
| B16 | Kecap manis | ml | 3000 | 800 | PS3 |
| B17 | Sayuran campur | g | 4000 | 1200 | PS4 |
| B18 | Margarin | g | 2000 | 500 | PS3 |

Stok awal di-seed langsung ke `stok_saat_ini` **tanpa** baris mutasi (saldo pembukaan). Jangan membuat mutasi "saldo awal", karena angka kartu stok di `06-kasus-uji.md` (UJ-14) mengasumsikan kartu stok masih kosong setelah seeder.

### 6.6 Resep (takaran per porsi)
| Produk | Bahan dan takaran |
|---|---|
| P01 Espresso | B01 18 |
| P02 Americano | B01 18 |
| P03 Cappuccino | B01 18; B02 150 |
| P04 Es Kopi Susu | B01 18; B02 120; B03 10; B04 100 |
| P05 Es Teh Manis | B05 1; B03 15; B04 100 |
| P06 Es Cokelat | B06 25; B02 150; B04 100 |
| P07 Kentang Goreng | B07 150; B15 50 |
| P08 Roti Bakar Cokelat | B08 2; B06 20; B18 10 |
| P09 Pisang Goreng | B09 2; B10 40; B15 60 |
| P10 Nasi Goreng | B11 200; B13 1; B15 20; B16 15; B17 30 |
| P11 Mie Goreng | B12 150; B13 1; B15 20; B16 15; B17 30 |
| P12 Ayam Goreng Tepung | B14 120; B10 30; B15 60 |

## 7. Perintah bantu untuk pengujian

Buat perintah Artisan **`stok:atur {kode_bahan} {jumlah} {--keterangan=}`** yang menetapkan saldo bahan ke `jumlah` dan mencatat 1 baris `mutasi_stok` jenis `koreksi` (jumlah = selisih, `id_pengguna` = admin, keterangan wajib, default "Penyesuaian untuk pengujian"). Dipakai di UJ-06 untuk membuat susu cair = 200 ml:

```bash
php artisan stok:atur B02 200 --keterangan="Kondisi uji UJ-06"
```
