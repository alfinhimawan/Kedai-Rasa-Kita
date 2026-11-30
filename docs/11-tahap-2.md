# 11 — Spesifikasi Tahap 2 (tenggat 7 Desember 2026)

Tahap 1 sudah selesai (commit `ac9b79c`, UJ-01 s.d. UJ-14 lulus). Dokumen ini **mengizinkan dan merinci** pekerjaan Tahap 2. Semua aturan di `AGENTS.md`, `02-aturan-bisnis.md`, `03-database.md`, `05-arsitektur-dan-konvensi.md`, dan `10-desain-antarmuka.md` tetap berlaku. **Skema database tidak berubah** (semua tabel sudah ada sejak Tahap 1).

Target: progres naik dari 13 menjadi 21 dari 27 kebutuhan fungsional (±78%), dengan fitur yang bisa didemokan untuk keempat subsistem.

| Bagian | Fitur | Kebutuhan | Subsistem | Uji |
|---|---|---|---|---|
| A | Data master: kategori, produk + resep, bahan, pemasok, pengguna | KF03–KF06 (+ pengguna, TR7) | TPS, KMS | UJ-03, UJ-17 |
| B | Pembelian: ajukan, setujui/tolak, terima | KF18–KF20 | TPS, OAS | UJ-15, UJ-16 |
| C | Nota, order slip, dan lihat resep | KF21 (+ PN1) | OAS, KMS | UJ-18 |
| D | Dashboard manajemen LM1–LM5 | KF25 | MIS | UJ-19 | Manajer membuka Dashboard periode Hari ini (lanjutan data Tahap 1 + UJ-03, UJ-15, UJ-16) | LM1: **4 transaksi, Rp136.000** (TRX-0001 Rp83.000 + TRX-0003 Rp15.000 + TRX-0004 Rp18.000 + TRX-0005 Rp20.000 dari UJ-03; TRX-0002 dibatalkan tidak dihitung). LM5: Diajukan 0, Disetujui 0, Diterima 1, total belanja diterima **Rp216.000** (dokumen Ditolak tidak dihitung). Angka harus sama dengan hitungan manual dari daftar transaksi |

Setelah bagian selesai, item menu "Tahap 2" yang terkait diaktifkan (label "Tahap 2" dihapus). Laporan Harian dan Panduan (KMS) tetap berlabel "Tahap 2" (sekarang artinya: fitur lanjutan setelah tahap ini — ganti labelnya menjadi **"Segera"**).

---

## A. Data Master (desain: `sumber/desain/AD-01_data-master-dan-resep.png`)

### A.1 Rute dan hak akses

| URI | Isi | Peran |
|---|---|---|
| `/master/produk` (+ create, store, edit, update) | Produk & resep | admin, manajer |
| `/master/kategori` | Kategori | admin, manajer |
| `/master/bahan` | Bahan baku | admin, manajer, staf_gudang |
| `/master/pemasok` | Pemasok | admin, staf_gudang |
| `/pengguna` | Pengguna & peran | admin |

Pakai resource controller (`Route::resource(...)->except(['show','destroy'])`). Satu halaman "Data Master & Resep" dengan tab (Produk & Resep, Bahan Baku, Pemasok, Kategori Menu) seperti desain; tab yang tidak boleh diakses peran tersebut tidak ditampilkan. Untuk staf gudang, menu "Bahan & Pemasok" membuka `/master/bahan`.

### A.2 Aturan

| Kode | Aturan |
|---|---|
| AB-29 | **Tidak ada hapus permanen** untuk produk dan pengguna: dinonaktifkan lewat kolom `aktif`. Kategori, bahan, dan pemasok **tidak dapat dihapus** bila masih dipakai (FK restrict); tampilkan pesan "Data masih dipakai dan tidak dapat dihapus." Boleh tidak menyediakan tombol hapus sama sekali. |
| AB-30 | Produk: `kode_produk` unik (format `P` + 2 digit, saran otomatis kode berikutnya), nama wajib, kategori wajib, `harga_jual` > 0. Perubahan harga **tidak** mengubah transaksi lama (AB-05). |
| AB-31 | Resep: minimal 1 bahan; setiap bahan hanya sekali per produk; `jumlah_takaran` > 0; satuan mengikuti bahan (tampilkan saja). Disimpan bersama produk dalam satu `DB::transaction` (hapus baris resep lama produk itu, simpan yang baru). Produk aktif tanpa resep tidak boleh disimpan. |
| AB-32 | Bahan: `kode_bahan` unik (`B` + 2 digit), satuan enum, `ambang_minimum` ≥ 0, pemasok utama opsional. **`stok_saat_ini` tidak bisa diubah lewat form** (hanya lewat penjualan, pembatalan, penerimaan, atau `stok:atur`). Bahan baru dibuat dengan stok 0. |
| AB-33 | Pemasok: nama wajib, kontak wajib. |
| AB-34 | Pengguna: email unik, peran enum, kata sandi wajib saat membuat (min. 8 karakter) dan opsional saat mengubah (kosong = tidak diubah). Admin tidak bisa menonaktifkan atau mengubah peran akunnya sendiri. |

### A.3 Halaman Produk & Resep
- Kiri: tabel KODE · NAMA PRODUK · KATEGORI · HARGA JUAL · STATUS (Aktif/Nonaktif) · AKSI "Ubah"; cari produk; baris terpilih disorot.
- Kanan: panel "Resep Terstruktur (KMS → TPS Aliran F1)" untuk produk terpilih: KODE · NAMA BAHAN · TAKARAN (+ satuan) · hapus baris; baris tambah (pilih bahan + takaran + "+ Tambah"); tombol hitam "Simpan Perubahan Resep".
- Tombol biru "+ Tambah Produk Baru" membuka form/pop-up: kode, nama, kategori, harga jual, aktif, dan isian resep.
- Flash: "Produk [nama] tersimpan.", "Resep [nama] diperbarui."

---

## B. Pembelian Bahan (desain: `sumber/desain/GD-02_pembelian-dan-penerimaan.png`)

### B.1 Rute

| Metode | URI | Aksi | Peran |
|---|---|---|---|
| GET | `/pembelian` | Daftar + panel detail dokumen terpilih (`?dokumen=id`) | staf_gudang, manajer, admin (lihat) |
| GET | `/pembelian/baru` | Form ajukan | staf_gudang |
| POST | `/pembelian` | Simpan pengajuan | staf_gudang |
| PATCH | `/pembelian/{dokumen}/setujui` | Setujui | manajer |
| PATCH | `/pembelian/{dokumen}/tolak` | Tolak (catatan wajib) | manajer |
| PATCH | `/pembelian/{dokumen}/terima` | Catat penerimaan | staf_gudang |

Logika di `PembelianService` (ajukan, setujui, tolak, terima) dan `PenomoranPembelian`.

### B.2 Aturan

| Kode | Aturan |
|---|---|
| AB-35 | Nomor dokumen `PB-YYYYMMDD-NN` (urut per tanggal, 2 digit), dibuat di server dalam transaksi database dengan kunci baris (seperti AB-13). |
| AB-36 | Pengajuan: pemasok wajib; minimal 1 baris; setiap bahan sekali; `jumlah_diajukan` > 0; `perkiraan_harga` (per satuan) ≥ 0. Status awal `diajukan`, `id_pembuat` = pengguna login, `tanggal_ajuan` = hari ini. Tidak mengubah stok. |
| AB-37 | Setujui/tolak hanya bila status `diajukan`. Isi `id_penyetuju`, `tanggal_keputusan`, `catatan_keputusan`. **Tolak wajib catatan** ("Catatan penolakan wajib diisi."). Status `ditolak` final. Tidak mengubah stok. |
| AB-38 | Terima hanya bila status `disetujui`; selain itu tolak dengan pesan **"Penerimaan hanya dapat dicatat untuk dokumen berstatus Disetujui."** dan stok tidak berubah. |
| AB-39 | Penerimaan, dalam satu `DB::transaction` dengan `lockForUpdate` pada dokumen dan bahan: isi `jumlah_diterima` (> 0) dan `harga_aktual` (≥ 0) per baris; tambah `stok_saat_ini`; buat `mutasi_stok` jenis `penerimaan` (positif, `id_dokumen` terisi, `stok_sesudah`); status `diterima`, `id_penerima`, `tanggal_terima`. Status `diterima` final. |
| AB-40 | Nilai dokumen: sebelum diterima = Σ(jumlah_diajukan × perkiraan_harga); setelah diterima = Σ(jumlah_diterima × harga_aktual). Harga aktual adalah riwayat harga beli (PN6). |

### B.3 Halaman
- Daftar Dokumen Pembelian (DP3): tab Semua/Diajukan/Disetujui/Ditolak/Diterima dengan hitungan; kolom No. Dokumen · Pemasok · Total · Status (lencana: Diajukan oranye, Disetujui biru, Ditolak merah, Diterima hijau).
- Panel detail: langkah 1. Diajukan → 2. Disetujui → 3. Penerimaan (atau Ditolak), pemasok, penyetuju, catatan, tabel Nama Bahan · Jumlah · Harga · Subtotal.
- Untuk manajer pada dokumen Diajukan: isian catatan + tombol **Setujui** (biru) dan **Tolak** (garis merah).
- Untuk staf gudang pada dokumen Disetujui: isian Jumlah Diterima dan Harga Aktual per baris (terisi awal dari ajuan), pratinjau "Stok Susu cair akan bertambah: 400 ml → 12.400 ml", tombol **Konfirmasi Barang Diterima & Tambah Stok**.
- Form Ajukan Pembelian Baru: pilih pemasok, baris bahan (bahan, jumlah, perkiraan harga per satuan, subtotal otomatis), total, tombol Ajukan. Tombol "+ Buat Dokumen Pembelian" di halaman Stok diaktifkan dan membuka form ini dengan bahan yang menipis sudah terisi (KF26, opsi — kerjakan bila waktu cukup).
- Kartu stok: referensi mutasi `penerimaan` menampilkan nomor dokumen yang bertaut ke `/pembelian?dokumen=id`.

---

## C. Nota, Order Slip, dan Lihat Resep

| URI | Isi | Peran |
|---|---|---|
| GET `/transaksi/{transaksi}/nota` | Nota pelanggan (DP1) | kasir (miliknya), manajer, admin |
| GET `/transaksi/{transaksi}/order-slip` | Order slip dapur (DP2) | kasir (miliknya), staf_dapur, manajer, admin |
| GET `/resep/{produk}` | Resep produk (bahan + takaran) | staf_dapur, kasir, manajer, admin |

- Nota: lebar ±80 mm (struk), nama kedai, nomor transaksi, waktu, kasir, layanan, metode bayar, item × jumlah × harga, subtotal, **total**, "Terima kasih". Transaksi **Dibatalkan** menampilkan cap "DIBATALKAN" dan tidak bisa dicetak sebagai bukti bayar sah.
- Order slip: nomor transaksi besar, layanan, waktu, kasir, item dan jumlah (tanpa harga), catatan.
- Keduanya punya tombol "Cetak" (`window.print()`) dan CSS `@media print` yang menyembunyikan topbar/sidebar.
- Tombol "Cetak Nota" dan "Cetak Order Slip" di halaman Detail Transaksi; setelah transaksi tersimpan, flash sukses ikut menampilkan kedua tombol ini.
- Antrean dapur: aktifkan tautan "Lihat Resep" per item (pop-up atau halaman `/resep/{produk}`), sumber data `resep_bahan` — ini fitur KMS yang terlihat.

---

## D. Dashboard Manajemen (desain: `sumber/desain/FG-4_dashboard-manajemen.png`)

Rute `GET /dashboard` untuk manajer dan admin; jadikan halaman awal manajer dan admin setelah login (perbarui AB-28 dan dokumennya). Logika di `DashboardService`, semua angka dihitung langsung dari tabel (tidak ada tabel ringkasan).

| Kode | Kartu | Rumus |
|---|---|---|
| LM1 | Penjualan hari ini / Pendapatan hari ini | Jumlah transaksi tanggal hari ini dengan status ≠ dibatalkan; pendapatan = Σ(jumlah × harga_satuan) transaksi tersebut. Keterangan "Tidak termasuk transaksi dibatalkan". |
| LM2 | Tren pendapatan harian | Pendapatan per tanggal selama periode (bawaan 30 hari terakhir), tanggal tanpa penjualan bernilai 0 |
| LM3 | Produk terlaris | Σ jumlah per produk selama periode, status ≠ dibatalkan, 5 teratas, bilah horizontal |
| LM4 | Stok menipis | Bahan `stok_saat_ini < ambang_minimum`: Bahan · Sisa (merah) · Minimum |
| LM5 | Ringkasan pembelian | Jumlah dokumen per status (Diajukan, Disetujui, Diterima) dengan `tanggal_ajuan` dalam periode; "Total belanja diterima" = Σ(jumlah_diterima × harga_aktual) dokumen diterima dalam periode |

- Pilihan periode (KF27): dropdown Hari ini / 7 hari / 30 hari lewat query string; ganti tombol "+ Perbarui" pada desain.
- Grafik: boleh memakai **Chart.js** (`npm install chart.js`) atau SVG buatan sendiri. Beri tahu pengguna bila menambah paket.
- Catatan kaki: "Seluruh nilai diambil dari data transaksi, stok, dan pembelian; transaksi berstatus Dibatalkan tidak dihitung."

---

## E. Kasus Uji Tahap 2

Jalankan **setelah** UJ Tahap 1 (lanjutan dari data yang sama), atau dari `migrate:fresh --seed` + ulangi UJ-04 dan UJ-11/UJ-12 dulu agar dashboard berisi data.

| Kode | Langkah | Harapan |
|---|---|---|
| UJ-03 | Admin menambah **P13 Kopi Susu Panas**, kategori Kopi, Rp20.000, resep B01 18 g, B02 150 ml, B03 10 g | Tersimpan; muncul di form penjualan kasir dengan lencana ketersediaan; kasir menjual 1 porsi → stok B01 −18, B02 −150, B03 −10 |
| UJ-17 | Kasir membuka `/master/produk`; staf gudang membuka `/master/produk`; produk tanpa resep disimpan; harga 0 disimpan | 403, 403, ditolak dengan pesan, ditolak dengan pesan |
| UJ-15 | `php artisan stok:atur B02 400`. Staf Gudang 1 mengajukan **PB-20261128-01**: Susu Segar Mandiri, Susu cair 12.000 ml × Rp18 = **Rp216.000**. Manajer menyetujui dengan catatan "Disetujui untuk stok akhir pekan". Staf gudang mencatat penerimaan 12.000 ml @ Rp18 | Status Diajukan → Disetujui → Diterima; susu cair **400 → 12.400 ml**; 1 mutasi `penerimaan` +12.000 ml dengan referensi PB-20261128-01; harga aktual tersimpan |
| UJ-16 | Staf gudang mengajukan **PB-20261128-02**: Pasar Segar Jaya, Telur 60 pcs × Rp2.000 = Rp120.000, lalu mencoba mencatat penerimaan (kirim PATCH terima) sebelum disetujui. Manajer lalu menolak tanpa catatan, kemudian dengan catatan "Stok telur masih cukup" | Penerimaan ditolak dengan pesan AB-38, stok telur tidak berubah; tolak tanpa catatan ditolak; dengan catatan → Ditolak (final) |
| UJ-18 | Buka nota dan order slip TRX-20261128-0001; buka nota TRX-20261128-0002; staf dapur membuka Lihat Resep Es Kopi Susu | Nota total Rp83.000; order slip tanpa harga; nota TRX-0002 bercap DIBATALKAN; resep menampilkan 4 bahan dan takarannya |
| UJ-19 | Manajer membuka Dashboard periode Hari ini (lanjutan data Tahap 1 + UJ-03, UJ-15, UJ-16) | LM1: **4 transaksi, Rp136.000** (TRX-0001 Rp83.000 + TRX-0003 Rp15.000 + TRX-0004 Rp18.000 + TRX-0005 Rp20.000 dari UJ-03; TRX-0002 dibatalkan tidak dihitung). LM5: Diajukan 0, Disetujui 0, Diterima 1, total belanja diterima **Rp216.000** (dokumen Ditolak tidak dihitung). Angka harus sama dengan hitungan manual dari daftar transaksi | Manajer membuka Dashboard periode Hari ini | Penjualan dan pendapatan **tidak menghitung** TRX-0002 (dibatalkan) dan sama dengan jumlah manual dari daftar transaksi; LM4 kosong atau sesuai stok; LM5 menampilkan Diterima 1 dan Total belanja diterima Rp216.000 (bila UJ-15/16 sudah dijalankan: Diajukan 0, Ditolak tidak dihitung di tiga kartu) |

Tambahkan Feature Test untuk UJ-03, UJ-15, UJ-16, UJ-19 ke `tests/Feature/`. Semua tes Tahap 1 tetap harus lulus.

Simpan tangkapan layar (1440 × 900) ke `docs/hasil-uji/tahap-2/` dengan nama `T2-01_data-master-resep.png`, `T2-02_form-ajukan-pembelian.png`, `T2-03_persetujuan-manajer.png`, `T2-04_penerimaan-barang.png`, `T2-05_kartu-stok-penerimaan.png`, `T2-06_nota.png`, `T2-07_order-slip.png`, `T2-08_lihat-resep.png`, `T2-09_dashboard.png`. Gambar ini dipakai sebagai cadangan di video.

## F. Penutup Tahap 2
- Perbarui `README.md` (fitur, cara instalasi, akun uji), `docs/06-kasus-uji.md` (lembar hasil UJ-03, UJ-15 s.d. UJ-19), dan `docs/09-glosarium-dan-keputusan.md` bagian C.
- Push ke GitHub (lihat prompt dari pengguna).
- Tulis `docs/progres-tahap-2.md`: daftar KF beserta status (Selesai / Belum), persentase (jumlah KF selesai ÷ 27), daftar kendala teknis yang dialami selama Tahap 1 dan 2 (misalnya cookie sesi dan `TANGGAL_SIMULASI`, K-21), dan rencana sampai presentasi final (KF22–KF24 laporan harian dan KMS, perbaikan tampilan tablet, dll.). Dokumen ini menjadi bahan bagian "Refleksi & Rencana Lanjutan" di video.
