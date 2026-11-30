# 06 — Kasus Uji

Kasus uji diambil dari Tabel 51 laporan. **Jalankan berurutan dari data awal yang bersih** karena angka stok saling bersambung:

```bash
php artisan migrate:fresh --seed
```

dengan `TANGGAL_SIMULASI=2026-11-28` di `.env` supaya nomor transaksi `TRX-20261128-…` sama dengan laporan.

Status: **Tahap 1** = wajib lulus sekarang. **Tahap 2** = dijalankan setelah fitur pembelian/data master dibuat.

## Ringkasan

| Kode | Langkah | Tahap |
|---|---|---|
| UJ-01 | Login tiap peran; akun/sandi salah; akun nonaktif | 1 |
| UJ-02 | Akses halaman di luar peran ditolak (403) | 1 |
| UJ-03 | Admin menambah produk beserta resep | **2** |
| UJ-04 | Input penjualan TRX-0001 | 1 |
| UJ-05 | Ubah jumlah dan hapus item; total otomatis | 1 |
| UJ-06 | Penolakan karena stok susu tidak cukup | 1 |
| UJ-07 | Simpan tanpa item / tanpa metode bayar | 1 |
| UJ-08 | Daftar transaksi dan filter; kasir hanya melihat miliknya | 1 |
| UJ-09 | Detail transaksi | 1 |
| UJ-10 | Tandai Selesai (kasir dan dapur) | 1 |
| UJ-11 | Ubah metode bayar dan catatan | 1 |
| UJ-12 | Batalkan dengan alasan; stok kembali | 1 |
| UJ-13 | Batal tanpa alasan; ubah transaksi final | 1 |
| UJ-14 | Riwayat stok bahan | 1 |
| UJ-15 | Ajukan, setujui, terima pembelian | **2** |
| UJ-16 | Terima dokumen yang belum disetujui | **2** |

## Langkah rinci (urutan eksekusi)

### UJ-01 — Login (KF01)
1. Buka `/masuk`. Masuk sebagai setiap akun di `03-database.md` 6.1 (sandi `rasakita123`).
   **Harapan:** masuk dan diarahkan ke halaman awal peran (AB-28); topbar menampilkan "[Peran]: [Nama]"; sidebar sesuai tabel menu di `04-fitur-dan-halaman.md`.
2. Masuk dengan `kasir1@kedairasakita.id` dan sandi `salah123`.
   **Harapan:** tetap di halaman login, pesan "Email atau kata sandi salah."
3. Masuk dengan `nonaktif@kedairasakita.id` / `rasakita123`.
   **Harapan:** ditolak, pesan "Akun Anda nonaktif. Hubungi admin."
4. Klik Keluar. **Harapan:** kembali ke `/masuk`; membuka `/transaksi` mengarah ke `/masuk`.

### UJ-04 — Input penjualan berhasil (KF07, KF10, KF11)
Masuk sebagai **Kasir 1**. Transaksi Baru: Makan di tempat, QRIS, **2 × Es Kopi Susu, 1 × Cappuccino, 1 × Kentang Goreng**. Simpan.

**Harapan:** tersimpan sebagai **TRX-20261128-0001**, status **Diproses**, total **Rp83.000** (44.000 + 24.000 + 15.000). Riwayat status 1 baris (Diproses, Kasir 1). Stok berubah persis:

| Bahan | Perhitungan | Mutasi | Sebelum | Sesudah |
|---|---|---|---|---|
| B01 Biji kopi (g) | 2×18 + 1×18 | −54 | 5.000 | 4.946 |
| B02 Susu cair (ml) | 2×120 + 1×150 | −390 | 4.000 | 3.610 |
| B03 Gula pasir (g) | 2×10 | −20 | 6.000 | 5.980 |
| B04 Es batu (g) | 2×100 | −200 | 20.000 | 19.800 |
| B07 Kentang beku (g) | 1×150 | −150 | 8.000 | 7.850 |
| B15 Minyak goreng (ml) | 1×50 | −50 | 10.000 | 9.950 |

Cek di DBeaver: 1 baris `transaksi_penjualan`, 3 `detail_penjualan`, 1 `log_status_transaksi`, 6 `mutasi_stok` jenis `penjualan` dengan `id_transaksi` sama.
📸 **Gambar 17**: tangkapan layar form **sebelum** Simpan (keranjang terisi, total Rp83.000).

### UJ-05 — Total otomatis (KF08)
Di form baru (jangan disimpan): tambah Es Kopi Susu, naikkan jumlah ke 3, turunkan ke 2, tambah Kentang Goreng, hapus Kentang Goreng.
**Harapan:** subtotal dan total berubah seketika setiap aksi; total tidak bisa diketik; jumlah tidak bisa < 1 (tombol − nonaktif pada 1).

### UJ-06 — Penolakan stok tidak cukup (KF09)
1. Terminal: `php artisan stok:atur B02 200 --keterangan="Kondisi uji UJ-06"`
2. Kasir 1: Transaksi Baru, Makan di tempat, Tunai, **2 × Cappuccino**. Simpan.
   **Harapan:** ditolak; pesan **"Stok Susu cair tidak cukup untuk pesanan ini: dibutuhkan 300 ml, tersedia 200 ml."**; isi keranjang tetap; jumlah baris `transaksi_penjualan` tetap 1; stok susu tetap 200 ml; tidak ada mutasi `penjualan` baru.
   📸 **Gambar 18**.
3. Kembalikan: `php artisan stok:atur B02 3610 --keterangan="Pemulihan setelah UJ-06"`

### UJ-07 — Validasi isian (KF07)
Kasir 1: Simpan dengan keranjang kosong → **"Pesanan belum berisi produk."** Isi 1 produk tanpa memilih metode bayar → **"Pilih metode bayar."** Tanpa jenis layanan → **"Pilih jenis layanan."** Tidak ada data tersimpan.

### UJ-10 — Tandai Selesai (KF14)
Kasir 1 buka detail TRX-20261128-0001 → **Tandai Selesai**.
**Harapan:** status **Selesai**; riwayat status 2 baris (Diproses → Selesai, Kasir 1); stok tidak berubah; panel Pembaruan hilang.

### UJ-11 — Ubah metode bayar dan catatan (KF15)
1. Kasir 1 buat **TRX-20261128-0002**: Bawa pulang, **Tunai**, 1 × Nasi Goreng, 1 × Es Teh Manis, catatan "Tidak pedas". Total **Rp33.000**. Stok sesudah: B03 5.965, B04 19.700, B05 99, B11 14.800, B13 119, B15 9.930, B16 2.985, B17 3.970.
2. Di detail TRX-0002: **Ubah bayar / catatan** → QRIS. Simpan.
   **Harapan:** metode bayar QRIS; status tetap Diproses; riwayat status tetap 1 baris; stok tidak berubah.
3. Buka detail TRX-0001 (Selesai). **Harapan:** tombol pembaruan tidak tersedia.

### UJ-12 — Batalkan dengan alasan (KF16)
Kasir 1 di detail TRX-0002 → **Batalkan Transaksi** → alasan **"Pelanggan membatalkan pesanan sebelum diolah"** → Konfirmasi.
**Harapan:** status **Dibatalkan**; riwayat status memuat alasan; 8 mutasi `pembatalan` (positif); stok kembali persis:

| Bahan | Sebelum (setelah UJ-04) | Setelah penjualan | Mutasi pembatalan | Setelah pembatalan |
|---|---|---|---|---|
| B03 Gula pasir | 5.980 | 5.965 | +15 | 5.980 |
| B04 Es batu | 19.800 | 19.700 | +100 | 19.800 |
| B05 Teh celup | 100 | 99 | +1 | 100 |
| B11 Nasi putih matang | 15.000 | 14.800 | +200 | 15.000 |
| B13 Telur | 120 | 119 | +1 | 120 |
| B15 Minyak goreng | 9.950 | 9.930 | +20 | 9.950 |
| B16 Kecap manis | 3.000 | 2.985 | +15 | 3.000 |
| B17 Sayuran campur | 4.000 | 3.970 | +30 | 4.000 |

📸 **Gambar 21**: jendela konfirmasi berisi alasan (sebelum Konfirmasi) dan/atau detail setelah Dibatalkan.

### UJ-13 — Penolakan pembaruan (KF16)
1. Buat transaksi baru apa saja, buka jendela batal, Konfirmasi dengan alasan kosong → **"Alasan pembatalan wajib diisi."**, status tetap Diproses. (Transaksi ini boleh langsung ditandai Selesai sesudahnya.)
2. Kirim PATCH selesai/batal ke TRX-0002 (Dibatalkan) dan batal ke TRX-0001 (Selesai), misalnya dengan menyimpan form lama di tab lain atau lewat tes fitur.
   **Harapan:** ditolak dengan pesan "Transaksi sudah [Dibatalkan/Selesai] dan tidak dapat diubah."; data tidak berubah.

> Catatan: langkah 1 menambah satu transaksi (TRX-20261128-0003) dan mengubah stok. Agar angka UJ-08 dan UJ-14 di bawah tepat, pakai **1 × Espresso, Tunai, Makan di tempat** (B01 −18 → 4.928), lalu Tandai Selesai.

### UJ-08 — Daftar dan filter (KF12)
1. Masuk **Kasir 2**: buat **TRX-20261128-0004** — Bawa pulang, Tunai, 1 × Americano (Rp18.000). B01 → 4.910.
2. Kasir 2 buka Daftar Transaksi. **Harapan:** hanya TRX-0004; filter Kasir terkunci "Kasir 2".
3. Kasir 2 buka URL detail TRX-0001 langsung. **Harapan:** halaman 403 (UJ-02).
4. Masuk **Kasir 1**: daftar hanya TRX-0001, 0002, 0003. Tab: Semua (3), Diproses (0), Selesai (2), Dibatalkan (1).
5. Masuk **Manajer**: daftar TRX-0001 s.d. 0004. Filter Status = Dibatalkan → hanya TRX-0002. Filter Kasir = Kasir 2 → hanya TRX-0004. Cari nomor "0002" → hanya TRX-0002.
   📸 **Gambar 19** (tampilan Manajer atau Kasir 1 dengan filter).

### UJ-10b — Antrean dapur
Masuk **Staf Dapur 1** → Antrean Pesanan memuat **TRX-20261128-0004** (Bawa pulang, Kasir 2, 1× Americano). **Tandai Selesai**.
**Harapan:** kartu hilang dari antrean; detail TRX-0004 (dilihat Manajer) berstatus Selesai dengan riwayat "Selesai • Staf Dapur 1".

### UJ-09 — Detail transaksi (KF13)
Manajer buka detail TRX-0002. **Harapan:** informasi (Bawa pulang, QRIS, Kasir 1, catatan "Tidak pedas"), 2 item, total Rp33.000, riwayat status Diproses → Dibatalkan beserta alasan. Manajer tidak melihat tombol pembaruan (status final). Admin bisa membuka detail tanpa tombol aksi.
📸 **Gambar 20**: detail TRX-0001 atau TRX-0002 dengan riwayat status.

### UJ-02 — Hak akses (KF02)
| Masuk sebagai | Buka | Harapan |
|---|---|---|
| Kasir 1 | `/dapur` | 403 |
| Staf Gudang 1 | `/transaksi` | 403 |
| Staf Dapur 1 | `/stok` | 403 |
| Manajer | `/transaksi/baru` | 403 |
| Kasir 1 | detail TRX-0004 (milik Kasir 2) | 403 |

Menu tiap peran hanya memuat item sesuai `04-fitur-dan-halaman.md`. Data master belum punya halaman di Tahap 1; pengujian "kasir membuka data master" dijalankan di Tahap 2.
📸 **Gambar 16**: halaman masuk dan tampilan menu satu atau dua peran.

### UJ-14 — Riwayat stok (KF17)
Staf Gudang 1 → Stok → Lihat Kartu Stok **B02 Susu cair**. **Harapan** (terbaru di atas):

| Jenis | Jumlah | Stok sesudah | Referensi |
|---|---|---|---|
| Koreksi | +3.410 ml | 3.610 ml | Pemulihan setelah UJ-06 |
| Koreksi | −3.410 ml | 200 ml | Kondisi uji UJ-06 |
| Penjualan | −390 ml | 3.610 ml | TRX-20261128-0001 |

B11 Nasi putih matang: Pembatalan +200 → 15.000 (TRX-0002); Penjualan −200 → 14.800 (TRX-0002).
Ringkasan atas: susu cair 3.610 ≥ ambang 2.500 → Aman.
📸 **Gambar 22**.

## Tahap 2 (belum dijalankan)

- **UJ-03:** Admin menambah produk beserta resep; produk muncul di form penjualan dan ketersediaannya dihitung dari resep.
- **UJ-15:** Staf gudang mengajukan PB-20261128-01 (Susu Segar Mandiri, susu cair 12.000 ml × Rp18 = Rp216.000) saat susu 400 ml → Manajer menyetujui → staf gudang mencatat penerimaan 12.000 ml @ Rp18 → status Diterima, susu 400 → 12.400 ml, mutasi `penerimaan` +12.000, harga aktual tersimpan.
- **UJ-16:** Mencatat penerimaan pada dokumen berstatus Diajukan → ditolak, stok tidak berubah.

## Lembar hasil (diisi setelah uji, untuk kolom "Hasil aktual" dan "Status" Tabel 51)

| Kode | Hasil aktual | Status (Lulus/Gagal) |
|---|---|---|
| UJ-01 | Seluruh akun aktif (`manajer`, `kasir1`, `kasir2`, `dapur1`, `dapur2`, `gudang1`, `admin`) berhasil login dan diarahkan ke halaman awal peran masing-masing (AB-28) dengan topbar `[Peran]: [Nama]` dan menu sidebar sesuai peran. Sandi salah ditolak dengan pesan `"Email atau kata sandi salah."` (AB-27). Akun `nonaktif@kedairasakita.id` ditolak dengan pesan `"Akun Anda nonaktif. Hubungi admin."` (AB-26). Logout mengarahkan kembali ke `/masuk`. | **Lulus** |
| UJ-02 | Seluruh akses lintas peran dan kepemilikan ditolak dengan halaman **403 Akses Ditolak**: Kasir 1 ke `/dapur` → 403; Staf Gudang 1 ke `/transaksi` → 403; Staf Dapur 1 ke `/stok` → 403; Manajer ke `/transaksi/baru` → 403; Kasir 1 ke detail `TRX-20261128-0004` (milik Kasir 2) → 403. | **Lulus** |
| UJ-03 | Admin menambah produk **P13 Kopi Susu Panas** (Kategori Kopi, Rp20.000) beserta resep (`B01` 18 g, `B02` 150 ml, `B03` 10 g). Produk tersimpan dan muncul di form penjualan kasir dengan lencana ketersediaan `Tersedia`. Kasir 1 menjual 1 porsi sebagai `TRX-20261128-0005` (Rp20.000) → stok `B01` berkurang 18 g (4.910 → 4.892 g), `B02` berkurang 150 ml (3.610 → 3.460 ml), dan `B03` berkurang 10 g (5.980 → 5.970 g). | **Lulus** |
| UJ-04 | Pesanan 2× Es Kopi Susu, 1× Cappuccino, 1× Kentang Goreng (Makan di tempat, QRIS) tersimpan sebagai `TRX-20261128-0001` berstatus `Diproses` dengan total `Rp83.000`, 3 baris `detail_penjualan`, 1 baris `log_status_transaksi` (`NULL` → `diproses`), dan 6 baris `mutasi_stok` jenis `penjualan`. Saldo stok berubah persis: `B01` 5.000 → 4.946 g (−54), `B02` 4.000 → 3.610 ml (−390), `B03` 6.000 → 5.980 g (−20), `B04` 20.000 → 19.800 g (−200), `B07` 8.000 → 7.850 g (−150), `B15` 10.000 → 9.950 ml (−50). | **Lulus** |
| UJ-05 | Penambahan, pengurangan, dan penghapusan item memperbarui subtotal serta total seketika di browser (3× Es Kopi Susu = Rp66.000 → 2× = Rp44.000 → +1× Kentang Goreng = Rp59.000 → hapus Kentang Goreng = Rp44.000); total tidak bisa diketik manual; tombol `−` nonaktif pada jumlah 1. | **Lulus** |
| UJ-06 | Saat stok `B02 Susu cair` diatur ke 200 ml (`stok:atur`), penyimpanan 2× Cappuccino ditolak dengan pesan `"Stok Susu cair tidak cukup untuk pesanan ini: dibutuhkan 300 ml, tersedia 200 ml."`; isi keranjang tetap bertahan; jumlah transaksi tetap 1; saldo `B02` tetap 200 ml (sebelum dipulihkan ke 3.610 ml). | **Lulus** |
| UJ-07 | Simpan dengan keranjang kosong ditolak dengan `"Pesanan belum berisi produk."`; tanpa metode bayar ditolak dengan `"Pilih metode bayar."`; tanpa jenis layanan ditolak dengan `"Pilih jenis layanan."`. Tidak ada data transaksi tersimpan. | **Lulus** |
| UJ-08 | Kasir 2 membuat `TRX-20261128-0004` (1× Americano, Rp18.000, `B01` → 4.910 g) dan di Daftar Transaksi hanya melihat `TRX-0004` dengan filter Kasir terkunci `"Kasir 2"`, serta mendapat 403 saat membuka `TRX-0001`. Kasir 1 hanya melihat `TRX-0001..0003` dengan tab `Semua (3)`, `Diproses (0)`, `Selesai (2)`, `Dibatalkan (1)`. Manajer melihat `TRX-0001..0004` dan filter Status, Kasir, serta Nomor Transaksi menyaring data dengan tepat. | **Lulus** |
| UJ-09 | Manajer dan Admin dapat melihat detail `TRX-20261128-0002` lengkap dengan informasi (Bawa pulang, QRIS, Kasir 1, catatan `"Tidak pedas"`), 2 item (total `Rp33.000`), riwayat status `Diproses` → `Dibatalkan` beserta alasan pembatalan, tanpa tombol aksi pembaruan. | **Lulus** |
| UJ-10 | Kasir 1 menandai selesai `TRX-20261128-0001` dari halaman detail (dan Staf Dapur 1 menandai selesai `TRX-20261128-0004` dari `/dapur` pada UJ-10b). Status berubah menjadi `Selesai`, `log_status_transaksi` bertambah menjadi 2 baris (`diproses` → `selesai`), saldo stok tidak berubah, dan panel tombol pembaruan disembunyikan. | **Lulus** |
| UJ-11 | `TRX-20261128-0002` (1× Nasi Goreng + 1× Es Teh Manis, Tunai, catatan `"Tidak pedas"`, total `Rp33.000`) berhasil diubah metode bayarnya menjadi `QRIS`; status tetap `Diproses`; riwayat status tetap 1 baris; stok tidak berubah. Pada `TRX-0001` (Selesai), tombol pembaruan tidak tersedia. | **Lulus** |
| UJ-12 | `TRX-20261128-0002` dibatalkan dengan alasan `"Pelanggan membatalkan pesanan sebelum diolah"`. Status berubah menjadi `Dibatalkan`, riwayat status mencatat alasan, tercatat 8 baris `mutasi_stok` jenis `pembatalan` (positif), dan stok kembali persis: `B03` 5.980 g, `B04` 19.800 g, `B05` 100 pcs, `B11` 15.000 g, `B13` 120 pcs, `B15` 9.950 ml, `B16` 3.000 ml, `B17` 4.000 g. | **Lulus** |
| UJ-13 | Pembatalan `TRX-20261128-0003` (1× Espresso, `B01` → 4.928 g) dengan alasan kosong ditolak dengan pesan `"Alasan pembatalan wajib diisi."` dan status tetap `Diproses` (kemudian ditandai Selesai). Pengiriman `PATCH` selesai/batal ke `TRX-0002` (Dibatalkan) dan `TRX-0001` (Selesai) ditolak dengan pesan `"Transaksi sudah [Dibatalkan/Selesai] dan tidak dapat diubah."` | **Lulus** |
| UJ-14 | Kartu Stok `B02 Susu cair` menampilkan 3 baris mutasi urut terbaru: `Koreksi +3.410 ml → 3.610 ml` (`Pemulihan setelah UJ-06`), `Koreksi -3.410 ml → 200 ml` (`Kondisi uji UJ-06`), dan `Penjualan -390 ml → 3.610 ml` (`TRX-20261128-0001`), dengan status `Aman` (3.610 ≥ 2.500). Kartu Stok `B11 Nasi putih matang` menampilkan `Pembatalan +200 g → 15.000 g` dan `Penjualan -200 g → 14.800 g` (`TRX-20261128-0002`). | **Lulus** |
| UJ-15 | Setelah `stok:atur B02 400`, Staf Gudang 1 mengajukan `PB-20261128-01` (Susu Segar Mandiri, `B02 Susu cair` 12.000 ml × Rp18 = `Rp216.000`, status `Diajukan`). Manajer menyetujui dengan catatan `"Disetujui untuk stok akhir pekan"` (status `Disetujui`). Staf Gudang 1 mencatat penerimaan 12.000 ml @ Rp18 → status menjadi `Diterima`, stok `B02 Susu cair` naik **400 → 12.400 ml**, tercatat 1 baris `mutasi_stok` jenis `penerimaan` (`+12.000 ml`) dengan referensi `PB-20261128-01`, dan harga aktual `Rp18` tersimpan. | **Lulus** |
| UJ-16 | Staf Gudang 1 mengajukan `PB-20261128-02` (Pasar Segar Jaya, `B13 Telur` 60 pcs × Rp2.000 = `Rp120.000`, status `Diajukan`). Percobaan mencatat penerimaan sebelum disetujui ditolak dengan pesan `"Penerimaan hanya dapat dicatat untuk dokumen berstatus Disetujui."` (AB-38) dan stok telur tetap 120 pcs. Penolakan Manajer tanpa catatan ditolak dengan `"Catatan penolakan wajib diisi."`; dengan catatan `"Stok telur masih cukup"` status berubah menjadi `Ditolak` (final). | **Lulus** |
| UJ-17 | Kasir 1 dan Staf Gudang 1 yang membuka `/master/produk` ditolak dengan halaman **403 Akses Ditolak**. Penyimpanan produk baru tanpa bahan resep ditolak dengan pesan `"Produk wajib memiliki minimal 1 bahan resep."` (AB-31); penyimpanan produk dengan harga jual `0` ditolak dengan pesan `"Harga jual harus lebih besar dari 0."` (AB-30). | **Lulus** |
| UJ-18 | Nota `TRX-20261128-0001` (`/transaksi/1/nota`) menampilkan struk pelanggan lengkap dengan total `Rp83.000` dan tombol Cetak; Order Slip (`/transaksi/1/order-slip`) menampilkan daftar item dan jumlah tanpa harga; Nota `TRX-20261128-0002` menampilkan cap **`DIBATALKAN`** tanpa tombol cetak sah; halaman Lihat Resep `[P04] Es Kopi Susu` (`/resep/4`) menampilkan 4 bahan baku beserta takarannya (`B01` 18 g, `B02` 120 ml, `B03` 10 g, `B04` 100 g). | **Lulus** |
| UJ-19 | Manajer membuka Dashboard (`/dashboard?periode=hari_ini`) pada kelanjutan data Tahap 1 + UJ-03, UJ-15, UJ-16: **LM1** menampilkan **`4 transaksi`** dan pendapatan **`Rp136.000`** (`TRX-0001` Rp83.000 + `TRX-0003` Rp15.000 + `TRX-0004` Rp18.000 + `TRX-0005` Rp20.000; `TRX-0002` yang dibatalkan tidak dihitung); **LM2** menampilkan grafik tren pendapatan harian; **LM3** menampilkan produk terlaris; **LM4** menampilkan status stok menipis; **LM5** menampilkan `Diajukan 0`, `Disetujui 0`, `Diterima 1`, dan `Total belanja diterima` **`Rp216.000`** (`PB-20261128-02` yang ditolak tidak dihitung). | **Lulus** |

## Tes otomatis (dianjurkan)

Buat Feature Test (PHPUnit/Pest bawaan Laravel) untuk UJ-04, UJ-06, UJ-10, UJ-12, UJ-13 dengan database `kedai_rasa_kita_test` (atur di `phpunit.xml`). Tes harus memeriksa angka stok persis seperti tabel di atas.
