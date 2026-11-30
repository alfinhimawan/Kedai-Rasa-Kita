# 04 — Fitur dan Halaman

Cakupan: **Tahap 1**. Fitur Tahap 2 hanya tampil sebagai item menu nonaktif berlabel "Tahap 2" (lihat bagian Menu).

## 1. Daftar rute

| Metode | URI | Nama rute | Controller@aksi | Peran |
|---|---|---|---|---|
| GET | `/` | — | redirect ke halaman awal peran atau `/masuk` | semua |
| GET | `/masuk` | `login` | `Auth\LoginController@create` | tamu |
| POST | `/masuk` | `login.store` | `Auth\LoginController@store` | tamu |
| POST | `/keluar` | `logout` | `Auth\LoginController@destroy` | login |
| GET | `/transaksi/baru` | `transaksi.create` | `TransaksiController@create` | kasir |
| POST | `/transaksi` | `transaksi.store` | `TransaksiController@store` | kasir |
| GET | `/transaksi` | `transaksi.index` | `TransaksiController@index` | kasir, manajer, admin |
| GET | `/transaksi/{transaksi}` | `transaksi.show` | `TransaksiController@show` | kasir (miliknya), manajer, admin |
| PATCH | `/transaksi/{transaksi}/pembayaran` | `transaksi.pembayaran` | `PembaruanTransaksiController@ubahPembayaran` | kasir (miliknya) |
| PATCH | `/transaksi/{transaksi}/selesai` | `transaksi.selesai` | `PembaruanTransaksiController@selesai` | kasir (miliknya), staf_dapur |
| PATCH | `/transaksi/{transaksi}/batal` | `transaksi.batal` | `PembaruanTransaksiController@batal` | kasir (miliknya), manajer |
| GET | `/dapur` | `dapur.index` | `DapurController@index` | staf_dapur |
| GET | `/stok` | `stok.index` | `StokController@index` | kasir, staf_gudang, manajer, admin |
| GET | `/stok/{bahan}` | `stok.show` | `StokController@show` | kasir, staf_gudang, manajer, admin |

Route model binding memakai kunci utama khusus (`id_transaksi`, `id_bahan`) — atur `getRouteKeyName()` atau pakai `{transaksi:id_transaksi}`. Nomor transaksi **tidak** dipakai di URL.

## 2. Tata letak umum (semua halaman setelah login)

- **Sidebar Full-Height** (lebar `w-64` / 256 px, dapat diperkecil menjadi mode ikon `w-18` / 72 px lewat tombol *collapse* `<<` / `>>` dengan status tersimpan di `localStorage` serta *floating tooltip* saat *hover*):
  - **Atas**: kotak logo biru primer (`#0071E3`) dengan ikon Lucide `coffee` + **"Kedai Rasa Kita"** dan subjudul `"Sistem Operasional"`.
  - **Tengah**: menu navigasi yang dikelompokkan berdasarkan **kategori fungsi** sesuai peran. Item aktif berlatar biru primer (`#0071E3`) dengan teks dan ikon putih; item rancangan yang belum aktif berlabel `"Segera"`.
  - **Bawah**: kartu profil pengguna berisi avatar inisial bulat dengan indikator aktif hijau, nama lengkap, dan alamat surel.
- **Navbar Konten** (tinggi 64 px / `h-16`, khusus di atas area konten kanan):
  - **Kiri**: **Search Bar Cepat Global (`Ctrl / ⌘ K`)** (`"Cari transaksi, produk, atau bahan..."`) dengan *dropdown* hasil pencarian instan lintas Transaksi, Produk/Resep, Bahan Baku/Kartu Stok, dan Dokumen Pembelian sesuai hak akses peran pengguna.
  - **Kanan**: tombol **Lonceng Notifikasi Operasional** (`NotifikasiService`, menampilkan lencana angka merah khusus item yang *Perlu Tindakan* serta *dropdown* terkelompok **Perlu Tindakan** dan **Informasi** sesuai peran — lihat `K-26`) dan tombol **Keluar** (form POST ke `/keluar`).
- **Konten**: judul halaman besar di kiri atas, tombol aksi utama di kanan atas, isi dalam kartu putih bersudut membulat. Seluruh ikon antarmuka menggunakan pustaka **Lucide Icons (`lucide`)** tanpa emoji.
- **Notifikasi flash** (hijau untuk sukses dengan ikon `check-circle-2`, merah untuk galat dengan ikon `alert-circle`) di bawah navbar.

### Menu per peran

Menu di sidebar dikelompokkan ke dalam kategori fungsi per peran:

| Peran | Kategori & Item Menu Aktif (Tahap 1 & Tahap 2) | Item Nonaktif (berlabel `"Segera"`) |
|---|---|---|
| **kasir** | **Operasional**: Transaksi Baru, Daftar Transaksi<br>**Inventori**: Stok | **Laporan & Panduan**: Laporan Harian, Panduan (KMS) |
| **staf_dapur** | **Operasional Dapur**: Antrean Pesanan | **Resep & Panduan**: Data Bahan & Resep, Panduan (KMS) |
| **staf_gudang** | **Inventori & Pengadaan**: Stok & Kartu Mutasi, Pembelian<br>**Data Master**: Bahan & Pemasok | **Panduan**: Panduan (KMS) |
| **manajer** | **Utama**: Dashboard<br>**Operasional & Pengadaan**: Daftar Transaksi, Pembelian, Stok<br>**Data Master**: Data Master & Resep | **Laporan & Panduan**: Laporan Harian, Panduan (KMS) |
| **admin** | **Utama**: Dashboard<br>**Operasional & Inventori**: Daftar Transaksi, Stok & Mutasi, Pembelian<br>**Master & Administrasi**: Data Master & Resep, Pengguna & Peran | **Panduan**: Panduan (KMS) |

Item nonaktif: teks abu-abu, tidak bisa diklik, lencana kecil `"Segera"` di kanan.

## 3. Halaman

### 3.1 Login — `/masuk` (desain: `sumber/desain/UM-00_login.png`)
- Dua kolom seimbang **50:50** (`lg:w-1/2`): kiri panel gelap (`#1D1D1F`) berisi logo biru primer (`coffee`) + `"Kedai Rasa Kita"`, judul besar `"Kedai Rasa Kita."`, deskripsi, dan footer `"© 2026 Kedai Rasa Kita • Sistem Informasi Operasional"` di bawah. Kanan kartu `"Masuk ke Sistem"`.
- Isian: Alamat Surel (dengan ikon `mail`), Kata Sandi (dengan ikon `lock` dan tombol mata `eye` untuk tampil/sembunyi), tombol **Masuk** (dengan ikon `log-in`).
- **Hilangkan** `"Ingat saya"`, `"Lupa kata sandi?"`, dan daftar akses peran di bawah tombol Masuk.
- Galat: AB-26, AB-27 ditampilkan di atas tombol dalam kotak merah. Email yang sudah diketik tetap terisi.
- Regenerasi sesi setelah login berhasil; redirect sesuai AB-28.

### 3.2 Halaman 403
- Judul "Akses Ditolak", teks "Anda tidak memiliki izin untuk membuka halaman ini.", tombol "Kembali ke Beranda" (ke halaman awal peran). Pakai tata letak umum bila sudah login.
- Buat `resources/views/errors/403.blade.php`.

### 3.3 Transaksi Baru (FG-1) — `/transaksi/baru` (desain: `FG-1_form-input-penjualan.png`)
Elemen bernomor sesuai Tabel 26 laporan:

| No | Elemen | Perilaku |
|---|---|---|
| 1 | Identitas pengguna + Keluar | Di topbar |
| 2 | Judul "Transaksi Penjualan Baru" + lencana nomor perkiraan (AB-14) | Lencana abu-abu, contoh `TRX-20261128-0009` |
| 3 | Jenis Layanan | Tombol segmen: Makan di tempat / Bawa pulang. Wajib. |
| 4 | Metode Bayar | Tombol segmen: Tunai / QRIS / Transfer. Wajib. Terpilih = latar biru teks putih. |
| 5 | Cari produk | Menyaring kartu produk menurut nama atau kategori (di browser) |
| — | Filter kategori | Chip: Semua, Kopi, Non-Kopi, Makanan Ringan, Makanan Berat |
| 6 | Kartu produk | Kode (kecil abu), lencana ketersediaan (AB-24: Tersedia hijau / Menipis oranye / Habis merah), nama, harga, tombol "+ Tambah" biru (nonaktif bila Habis) |
| 7 | Rincian pesanan | Tabel PRODUK · JML · SUBTOTAL; tombol − / + (jumlah min 1), tombol × hapus |
| 8 | Total | Kotak abu, "Total" + angka besar tebal. Hanya tampil, dihitung di browser untuk pratinjau dan **dihitung ulang di server** (AB-04) |
| — | Catatan pesanan (opsional) | Input teks, maks 255 |
| 9 | Batal / Simpan Transaksi | Batal mengosongkan form. Simpan mengirim form |
| 10 | Area pesan galat | Kotak merah muda dengan ikon !, teks merah; menampilkan galat validasi dan stok (AB-08) |
| — | Catatan kaki | "Setelah disimpan: status = Diproses, stok bahan berkurang menurut resep, nota dan order slip tersedia." (abu, ikon i) |

Pengiriman data: form biasa (POST) berisi `jenis_layanan`, `metode_bayar`, `catatan`, dan array `items[][id_produk]`, `items[][jumlah]` (dibangun JavaScript ke input tersembunyi). Jangan kirim harga atau total.

Validasi server (FormRequest `SimpanTransaksiRequest`):
- `jenis_layanan` wajib, in enum → pesan "Pilih jenis layanan."
- `metode_bayar` wajib, in enum → pesan "Pilih metode bayar."
- `items` wajib, minimal 1 → pesan "Pesanan belum berisi produk."
- `items.*.id_produk` ada di tabel produk dan aktif; `items.*.jumlah` integer ≥ 1.
- Produk sama dikirim dua kali → digabung jumlahnya.

Bila galat: kembali ke form **dengan isi pesanan dipertahankan** (old input) dan pesan di area 10.
Bila sukses: redirect ke detail transaksi dengan flash hijau **"Transaksi TRX-20261128-0001 tersimpan."**

### 3.4 Daftar Transaksi (FG-2) — `/transaksi` (desain: `FG-2_daftar-transaksi.png`)

| No | Elemen | Perilaku |
|---|---|---|
| 2 | Filter | TANGGAL (rentang: dari–sampai, default hari ini: tanpa parameter URL daftar langsung disaring ke hari ini/`TANGGAL_SIMULASI` dan kedua input terisi; bila kedua input dikosongkan lalu klik Terapkan maka tampilkan semua tanggal), STATUS (Semua/Diproses/Selesai/Dibatalkan), KASIR (Semua atau nama kasir; **untuk peran kasir terkunci pada dirinya sendiri, tampil abu-abu**), NOMOR TRANSAKSI (cari sebagian), tombol hitam **Terapkan**. Filter lewat query string (GET). |
| — | Tab status | Semua (n), Diproses (n), Selesai (n), Dibatalkan (n) — hitungan mengikuti filter tanggal/kasir/nomor |
| 3 | Tabel | NO. TRANSAKSI · WAKTU (`28 Nov 2026, 10:15`) · KASIR · LAYANAN · METODE · TOTAL (kanan, tebal) · STATUS · AKSI. Urut terbaru di atas. Total dihitung dari detail (`SUM(jumlah*harga_satuan)`) |
| 4 | Lencana status | Diproses biru, Selesai hijau, Dibatalkan merah |
| 5 | Detail › | Tautan biru ke detail |
| 6 | + Transaksi Baru | Tombol biru kanan atas, **hanya untuk kasir** |
| 7 | Penomoran halaman | 10 baris per halaman; "Menampilkan x dari y transaksi" |
| — | Catatan kaki | "Kasir melihat transaksi yang ia buat; Manajer/Pemilik melihat seluruh transaksi." |

Kasir hanya melihat transaksi dengan `id_kasir` = dirinya (AB-25), walaupun parameter URL diubah.

### 3.5 Detail dan Pembaruan Transaksi (FG-3) — `/transaksi/{id}` (desain: `FG-3_detail-dan-pembaruan-transaksi.png`)

| No | Elemen | Perilaku |
|---|---|---|
| — | Navigasi | "‹ Daftar Transaksi" (biru) + judul "Detail Transaksi TRX-…" + lencana status (1) |
| 2 | Informasi transaksi | Waktu, Kasir, Jenis layanan, Metode bayar, Catatan ("-" bila kosong) |
| 3 | Rincian item | ITEM · QTY · HARGA · SUBTOTAL, dari `detail_penjualan.harga_satuan` |
| 4 | Total | Baris tebal |
| 5 | Riwayat status (kolom kanan) | Garis waktu dari `log_status_transaksi`: status baru (tebal), waktu • nama pengguna, alasan bila dibatalkan. Bila masih Diproses, tampilkan langkah abu "Selesai / Dibatalkan — Menunggu pembaruan status" |
| 6 | Ubah bayar / catatan | Tombol garis; membuka panel/pop-up berisi pilihan metode bayar dan catatan + Simpan |
| 7 | Tandai Selesai | Tombol biru; konfirmasi sederhana |
| 8 | Batalkan Transaksi | Tombol garis merah; membuka jendela konfirmasi (9) |
| 9 | Jendela konfirmasi pembatalan | Kotak merah muda: "Jendela konfirmasi pembatalan", isian "Alasan pembatalan (wajib diisi)", info "Stok bahan dikembalikan • status final: Dibatalkan", tombol Kembali dan **Konfirmasi** (merah) |
| — | Kotak aturan | "Aturan Sistem (KF16): Pembatalan wajib menyertakan alasan, mengembalikan saldo stok sesuai resep, dan bersifat final." |

Panel "Pembaruan (hanya saat status Diproses)" **disembunyikan** bila status Selesai/Dibatalkan; ganti dengan teks "Transaksi berstatus [Selesai/Dibatalkan] bersifat final dan tidak dapat diubah." Tombol yang tampil mengikuti peran (manajer hanya melihat Batalkan; admin tidak melihat tombol apa pun).

Flash setelah aksi: "Status transaksi diubah menjadi Selesai.", "Metode bayar dan catatan diperbarui.", "Transaksi dibatalkan. Stok bahan telah dikembalikan."

### 3.6 Antrean Pesanan Dapur — `/dapur` (desain acuan: `DP-01_order-slip-dapur.png`)
- Judul "Antrean Order Slip Dapur". Tab: Semua Aktif (n), Makan di tempat (n), Bawa pulang (n).
- Kartu per transaksi **berstatus diproses** (terlama di kiri): nomor, lencana Diproses, "Makan di tempat • 10:15 WIB • Kasir 1", daftar "2× Es Kopi Susu", kotak catatan, tombol biru **Tandai Selesai**.
- Tautan "Lihat Resep" **tidak** dibuat di Tahap 1.
- Catatan kaki: "Catatan Sistem (TR3): Mengubah status ke Selesai mencatat log status otomatis dan bersifat final tanpa mengubah saldo stok."

### 3.7 Stok & Kartu Mutasi — `/stok` dan `/stok/{bahan}` (desain: `GD-01_stok-dan-kartu-mutasi.png`)
- Tiga kartu ringkasan: Total Bahan Baku (18 bahan, "Satuan: g, ml, pcs"), Stok Kondisi Aman (n, lencana hijau "Di atas ambang"), Stok Menipis (n, lencana merah "Perlu belanja").
- Tabel "Saldo Stok Bahan Baku": Kode · Nama Bahan · Satuan · Stok Saat Ini (merah bila menipis) · Ambang Min. · Pemasok Utama · Status (Menipis/Aman) · Aksi "Lihat Kartu Stok". Bahan menipis di atas, lalu urut kode. Kolom cari kode/nama.
- Tombol "+ Buat Dokumen Pembelian" **tidak** ditampilkan di Tahap 1.
- Panel "Riwayat Perubahan Stok (DP4): [B02] Susu cair" dengan dropdown pilih bahan. `GET /stok` dan `GET /stok/{bahan}` memakai halaman/view yang sama (`stok/index.blade.php`): `GET /stok/{bahan}` memilih bahan tersebut di panel Kartu Stok, sedangkan `GET /stok` tanpa parameter memilih bahan menipis pertama (atau `B01` bila tidak ada yang menipis). Mengubah dropdown bahan akan berpindah ke `/stok/{bahan}`. Kolom: Waktu · Jenis Mutasi (lencana: Penjualan biru, Pembatalan oranye, Penerimaan hijau, Koreksi abu) · Jumlah (merah bila negatif "-390 ml", hijau bila positif "+150 ml") · Stok Sesudah · Referensi (nomor transaksi bertaut ke detail, atau nomor dokumen, atau keterangan koreksi) · Pelaku. Urut terbaru di atas, 20 per halaman.

## 4. Format tampilan

| Data | Format | Contoh |
|---|---|---|
| Uang | `Rp` + titik ribuan, tanpa desimal | Rp83.000 |
| Jumlah bahan | titik ribuan; desimal hanya bila tidak bulat (koma) | 3.610 ml, 2,5 g |
| Tanggal-waktu | `d M Y, H:i` bahasa Indonesia | 28 Nov 2026, 10:15 |
| Tanggal di sidebar | `l, d M Y` | Sabtu, 28 Nov 2026 |
| Enum ke label | `makan_di_tempat` → "Makan di tempat", `qris` → "QRIS", `diproses` → "Diproses", `staf_gudang` → "Staf Gudang" | |

Buat helper (misalnya `app/Support/Format.php`) dan pakai di semua view.
