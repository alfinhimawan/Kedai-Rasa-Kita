# 02 — Aturan Bisnis

Aturan di file ini **wajib ditegakkan di server** (controller/service), bukan hanya di tampilan. Kode aturan (AB-xx) dipakai untuk merujuk di komentar kode dan kasus uji.

## A. Penjualan (TR1)

| Kode | Aturan |
|---|---|
| AB-01 | Satu transaksi minimal berisi **1 item**. Jumlah tiap item berupa **bilangan bulat ≥ 1**. |
| AB-02 | **Jenis layanan** (`makan_di_tempat` / `bawa_pulang`) dan **metode bayar** (`tunai` / `qris` / `transfer`) wajib dipilih. Pembayaran dilakukan di muka; sistem hanya mencatat metodenya. |
| AB-03 | Hanya produk dengan `aktif = 1` yang bisa dijual. Produk tanpa resep tidak bisa dijual (tolak dengan pesan "Produk [nama] belum memiliki resep."). |
| AB-04 | **Total tidak diketik kasir.** Total = Σ (jumlah × harga satuan). Harga satuan **diambil dari `produk.harga_jual` di server saat simpan**, bukan dari data yang dikirim browser. |
| AB-05 | `harga_satuan` disalin ke `detail_penjualan` sebagai salinan historis. Perubahan harga di data master tidak mengubah transaksi lama. |
| AB-06 | **Kebutuhan bahan dihitung dari seluruh item sekaligus.** Untuk setiap bahan: kebutuhan = Σ (jumlah item × `resep_bahan.jumlah_takaran`). Dua produk yang memakai bahan yang sama dijumlahkan dulu sebelum dibandingkan dengan stok. |
| AB-07 | Bila **ada satu bahan saja** yang kebutuhannya > `stok_saat_ini`, **seluruh transaksi ditolak**. Tidak ada penjualan sebagian. Tidak ada data yang tersimpan (transaksi, rincian, log, mutasi). |
| AB-08 | Pesan galat stok wajib menyebut bahan, kebutuhan, dan ketersediaan, dengan satuannya. Format: **"Stok [nama_bahan] tidak cukup untuk pesanan ini: dibutuhkan [kebutuhan] [satuan], tersedia [stok] [satuan]."** Bila lebih dari satu bahan kurang, tampilkan satu baris per bahan. Angka memakai format Indonesia (titik ribuan, tanpa desimal bila bulat). |
| AB-09 | Kasir pencatat (`id_kasir`) diambil dari **pengguna yang sedang login**, bukan dari isian form. |
| AB-10 | Saat simpan berhasil, dalam **satu `DB::transaction`**: (1) buat `transaksi_penjualan` berstatus `diproses`; (2) buat `detail_penjualan` per item; (3) buat 1 baris `log_status_transaksi` (status_lama `NULL`, status_baru `diproses`); (4) untuk setiap bahan: kurangi `bahan_baku.stok_saat_ini` dan buat 1 baris `mutasi_stok` jenis `penjualan` (jumlah negatif, `stok_sesudah` = saldo baru, `id_transaksi` terisi). Bila salah satu gagal, semua dibatalkan. |
| AB-11 | Sebelum menghitung, baris `bahan_baku` yang terlibat dikunci dengan `lockForUpdate()` agar dua kasir yang menyimpan bersamaan tidak membuat stok negatif. **Stok tidak boleh negatif** dalam keadaan apa pun. |

## B. Penomoran transaksi (KF11)

| Kode | Aturan |
|---|---|
| AB-12 | Format nomor: **`TRX-YYYYMMDD-NNNN`**, contoh `TRX-20261128-0001`. `YYYYMMDD` = tanggal transaksi, `NNNN` = urutan pada tanggal itu, mulai `0001`, 4 digit dengan nol di depan. |
| AB-13 | Nomor dibuat **di server di dalam transaksi database yang sama** dengan penyimpanan, dengan mengunci baris transaksi terakhir pada tanggal itu (`lockForUpdate`) supaya tidak ada nomor ganda. Kolom `nomor_transaksi` juga `UNIQUE`. |
| AB-14 | Nomor yang tampil di form sebelum disimpan hanya **perkiraan** (nomor berikutnya). Nomor final ditentukan saat simpan. |

## C. Status transaksi dan pembaruan (TR2, TR3)

Alur status: **`diproses` → `selesai`** atau **`diproses` → `dibatalkan`**. Kedua status akhir bersifat **final**.

| Status | Aksi yang tersedia | Peran | Akibat status | Akibat stok | Log status |
|---|---|---|---|---|---|
| `diproses` | Ubah metode bayar dan catatan | Kasir (pemilik transaksi) | Tetap `diproses` | Tidak berubah | **Tidak** ditulis |
| `diproses` | Tandai Selesai | Kasir (pemilik transaksi), Staf Dapur | Menjadi `selesai` | Tidak berubah | 1 baris (`diproses` → `selesai`) |
| `diproses` | Batalkan Transaksi (alasan wajib) | Kasir (pemilik transaksi), Manajer | Menjadi `dibatalkan` | Dikembalikan | 1 baris (`diproses` → `dibatalkan`, `keterangan` = alasan) |
| `selesai` | Tidak ada | — | Final | — | — |
| `dibatalkan` | Tidak ada | — | Final | — | — |

| Kode | Aturan |
|---|---|
| AB-15 | Setiap aksi pembaruan **memeriksa ulang status di server** (dengan `lockForUpdate` pada baris transaksi). Bila status bukan `diproses`, tolak dengan pesan "Transaksi sudah [Selesai/Dibatalkan] dan tidak dapat diubah." Tombol aksi juga disembunyikan di tampilan. |
| AB-16 | **Item pesanan tidak bisa diubah** setelah disimpan. Bila salah, kasir membatalkan transaksi lalu menginput ulang. |
| AB-17 | **Alasan pembatalan wajib diisi** (minimal 5 karakter setelah dirapikan). Alasan kosong ditolak dengan pesan "Alasan pembatalan wajib diisi." |
| AB-18 | Pembatalan, dalam satu `DB::transaction`: (1) ubah status menjadi `dibatalkan`; (2) tulis log status dengan alasan; (3) untuk setiap bahan, **kembalikan stok sebesar yang dulu dikurangi** — ambil dari baris `mutasi_stok` jenis `penjualan` milik transaksi itu (bukan dihitung ulang dari resep saat ini, agar tetap benar walau resep sudah berubah); (4) buat baris `mutasi_stok` jenis `pembatalan` (jumlah positif, `id_transaksi` sama). |
| AB-19 | Transaksi `dibatalkan` **tidak dihitung** dalam pendapatan, penjualan, maupun produk terlaris (dashboard Tahap 2). |
| AB-20 | Ubah metode bayar/catatan hanya mengubah kolom `metode_bayar` dan `catatan`. Nilai metode tetap harus salah satu enum. |

## D. Stok dan mutasi (TR4)

| Kode | Aturan |
|---|---|
| AB-21 | `bahan_baku.stok_saat_ini` adalah saldo berjalan. Setiap perubahan saldo **wajib** disertai satu baris `mutasi_stok` di transaksi database yang sama, dengan `stok_sesudah` = saldo setelah perubahan. |
| AB-22 | Jenis mutasi: `penjualan` (negatif), `pembatalan` (positif), `penerimaan` (positif, Tahap 2), `koreksi` (bisa positif/negatif, untuk penyesuaian, `keterangan` wajib). |
| AB-23 | Status stok bahan: **Menipis** bila `stok_saat_ini < ambang_minimum`, selain itu **Aman**. |
| AB-24 | Status ketersediaan produk di form penjualan: **Habis** bila porsi maksimal < 1 (porsi maksimal = nilai terkecil dari `floor(stok_saat_ini / jumlah_takaran)` untuk semua bahan resepnya); **Menipis** bila ada bahan resepnya yang berstatus Menipis; selain itu **Tersedia**. Produk Habis tetap tampil tetapi tombol Tambah nonaktif. |

## E. Hak akses (Tahap 1)

T = boleh membuat/mengubah, B = hanya melihat, — = tidak boleh (tampilkan halaman 403).

| Fitur | Admin | Manajer | Kasir | Staf Gudang | Staf Dapur |
|---|---|---|---|---|---|
| Input penjualan | — | — | T | — | — |
| Daftar & detail transaksi | B (semua) | B (semua) | B (**miliknya saja**) | — | — |
| Ubah bayar/catatan | — | — | T (miliknya) | — | — |
| Tandai Selesai | — | — | T (miliknya) | — | T (lewat antrean) |
| Batalkan transaksi | — | T | T (miliknya) | — | — |
| Antrean pesanan dapur | — | — | — | — | B + Tandai Selesai |
| Stok & riwayat stok | B | B | B | B | — |
| Data master (Tahap 2) | T | T | — | — | — |

| Kode | Aturan |
|---|---|
| AB-25 | Pemeriksaan peran dilakukan dengan **middleware** di rute, ditambah pemeriksaan kepemilikan (kasir hanya transaksinya) di controller/policy. Akses ke transaksi milik kasir lain menghasilkan **403**, bukan data kosong. |
| AB-26 | Pengguna dengan `aktif = 0` tidak bisa login: pesan "Akun Anda nonaktif. Hubungi admin." |
| AB-27 | Login gagal (email tidak terdaftar atau kata sandi salah) memakai satu pesan yang sama: **"Email atau kata sandi salah."** |
| AB-28 | Setelah login, arahkan ke halaman awal peran: kasir → Transaksi Baru; staf_dapur → Antrean Pesanan; staf_gudang → Stok; manajer → Dashboard (`/dashboard`); admin → Dashboard (`/dashboard`). |
