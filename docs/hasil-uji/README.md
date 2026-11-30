# Dokumentasi Hasil Uji & Tangkapan Layar

Folder ini berisi seluruh tangkapan layar hasil pengujian aplikasi **Sistem Informasi Manajemen Terintegrasi Kedai Rasa Kita** (resolusi `1440 × 900`, zoom `100%`), dikategorikan ke dalam **`tahap-1/`** dan **`tahap-2/`**.

```
docs/hasil-uji/
├── README.md
├── tahap-1/   # 9 tangkapan layar TPS Inti (Gambar 16 s.d. Gambar 22, UJ-01..UJ-14)
└── tahap-2/   # 9 tangkapan layar Data Master, Pembelian, Nota/Slip/Resep, & Dashboard (UJ-03, UJ-15..UJ-19)
```

---

## 1. Kategori Tahap 1 (`docs/hasil-uji/tahap-1/`)

Cakupan: Autentikasi & menu 5 peran, form input penjualan dengan validasi stok resep, daftar & detail transaksi, pembaruan/pembatalan transaksi, serta saldo stok & kartu mutasi.

| File di `tahap-1/` | Gambar Laporan | Kasus Uji | Keterangan |
|---|---|---|---|
| `Gambar-16_login-dan-menu.png` | Gambar 16 | `UJ-01` | Halaman login (`/masuk`) tanpa opsi Ingat saya / Lupa kata sandi |
| `Gambar-16b_menu-kasir.png` | Gambar 16 | `UJ-01`, `UJ-02` | Tampilan topbar, sidebar menu peran Kasir, dan halaman awal Kasir |
| `Gambar-17_form-penjualan-terisi.png` | Gambar 17 | `UJ-04`, `UJ-05` | Form input penjualan terisi `2× Es Kopi Susu`, `1× Cappuccino`, `1× Kentang Goreng` (`Rp83.000`) sebelum disimpan |
| `Gambar-18_galat-stok.png` | Gambar 18 | `UJ-06` | Penolakan transaksi saat stok `B02 Susu cair` tidak cukup (dibutuhkan 300 ml, tersedia 200 ml) |
| `Gambar-19_daftar-transaksi.png` | Gambar 19 | `UJ-08` | Halaman Daftar Transaksi pada tampilan Manajer beserta filter dan tab status |
| `Gambar-20_detail-transaksi.png` | Gambar 20 | `UJ-09` | Halaman Detail Transaksi `TRX-20261128-0002` beserta rincian item dan riwayat status |
| `Gambar-21_pembatalan.png` | Gambar 21 | `UJ-12`, `UJ-13` | Jendela konfirmasi pembatalan transaksi berisi alasan sebelum dikonfirmasi |
| `Gambar-21b_setelah-batal.png` | Gambar 21 | `UJ-12` | Detail `TRX-20261128-0002` setelah berstatus `Dibatalkan` dan stok bahan dikembalikan |
| `Gambar-22_riwayat-stok.png` | Gambar 22 | `UJ-14` | Halaman Stok Bahan Baku & Kartu Mutasi `[B02] Susu cair` |

---

## 2. Kategori Tahap 2 (`docs/hasil-uji/tahap-2/`)

Cakupan: Manajemen data master & resep terstruktur, siklus pembelian bahan baku (ajukan, setujui/tolak, terima), nota pelanggan & order slip dapur versi cetak, lihat resep KMS, serta Dashboard Manajemen MIS (`LM1`–`LM5`).

| File di `tahap-2/` | Gambar Laporan | Kasus Uji | Keterangan |
|---|---|---|---|
| `T2-01_data-master-resep.png` | — | `UJ-03`, `UJ-17` | Halaman Manajemen Data Master & Resep setelah penambahan produk `P13 Kopi Susu Panas` |
| `T2-02_form-ajukan-pembelian.png` | Gambar 23 | `UJ-15` | Form Ajukan Pembelian Bahan Baku `PB-20261128-01` (`Susu cair` 12.000 ml × Rp18 = `Rp216.000`) |
| `T2-03_persetujuan-manajer.png` | Gambar 23 | `UJ-15` | Panel Keputusan Manajer pada `PB-20261128-01` dengan catatan `"Disetujui untuk stok akhir pekan"` |
| `T2-04_penerimaan-barang.png` | Gambar 23 | `UJ-15` | Panel Penerimaan Barang Staf Gudang beserta pratinjau kenaikan stok `400 ml → 12.400 ml` |
| `T2-05_kartu-stok-penerimaan.png` | Gambar 23 | `UJ-15` | Kartu Stok `[B02] Susu cair` menampilkan mutasi `Penerimaan +12.000 ml → 12.400 ml` (`PB-20261128-01`) |
| `T2-06_nota.png` | — | `UJ-18` | Struk Nota Pembayaran Pelanggan (`DP1`) untuk `TRX-20261128-0001` (`Rp83.000`) |
| `T2-07_order-slip.png` | — | `UJ-18` | Lembar Order Slip Dapur (`DP2`) untuk `TRX-20261128-0001` (tanpa harga) |
| `T2-08_lihat-resep.png` | — | `UJ-18` | Halaman Lihat Resep Produk `[P04] Es Kopi Susu` (`KMS — PN1`) dilihat oleh Staf Dapur |
| `T2-09_dashboard.png` | Gambar 14 | `UJ-19` | Dashboard Manajemen MIS (`LM1` 4 transaksi / `Rp136.000`, `LM2` grafik tren, `LM3` produk terlaris, `LM4` stok menipis, `LM5` ringkasan pembelian `Rp216.000`) |
