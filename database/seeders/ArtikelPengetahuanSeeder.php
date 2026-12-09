<?php

namespace Database\Seeders;

use App\Enums\JenisArtikel;
use App\Models\ArtikelPengetahuan;
use App\Models\Produk;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ArtikelPengetahuanSeeder extends Seeder
{
    public function run(): void
    {
        $produkByKode = Produk::pluck('id_produk', 'kode_produk');
        $waktu = Carbon::now();

        $daftarArtikel = [
            // 3 Artikel Resep (takaran tetap diambil dari tabel resep_bahan saat dibaca — AB-45)
            [
                'jenis' => JenisArtikel::Resep,
                'judul' => 'Cara Penyajian Es Kopi Susu',
                'id_produk' => $produkByKode['P04'] ?? null,
                'isi' => "## Langkah Penyajian\n\n1. Ekstrak double shot espresso menggunakan biji kopi sesuai takaran baku hingga volume ±36 ml.\n2. Larutkan gula pasir ke dalam espresso panas sambil diaduk rata.\n3. Isi gelas saji 14 oz dengan es batu sesuai takaran.\n4. Tuangkan susu cair dingin perlahan hingga ¾ tinggi gelas.\n5. Tuangkan espresso manis di atas lapisan susu agar terbentuk gradasi warna yang rapi.\n6. Sajikan segera (suhu dingin 4–6°C) bersama sedotan bila dibawa pulang.",
            ],
            [
                'jenis' => JenisArtikel::Resep,
                'judul' => 'Cara Penyajian Cappuccino',
                'id_produk' => $produkByKode['P03'] ?? null,
                'isi' => "## Langkah Penyajian\n\n1. Panaskan cangkir keramik 180 ml terlebih dahulu di atas penghangat mesin espresso.\n2. Ekstrak espresso sesuai takaran baku langsung ke dalam cangkir.\n3. Steam susu cair dingin hingga suhu 60–65°C dengan tekstur microfoam lembut setebal ±1,5 cm.\n4. Tuangkan susu dan foam secara merata ke dalam cangkir hingga penuh.\n5. Sajikan hangat dalam waktu maksimal 2 menit setelah ekstraksi agar crema tidak pecah.",
            ],
            [
                'jenis' => JenisArtikel::Resep,
                'judul' => 'Cara Pengolahan Nasi Goreng',
                'id_produk' => $produkByKode['P10'] ?? null,
                'isi' => "## Langkah Pengolahan\n\n1. Panaskan minyak goreng di wajan dengan api sedang hingga berasap tipis.\n2. Orak-arik telur ayam hingga setengah matang, sisihkan ke tepi wajan.\n3. Masukkan nasi putih, aduk cepat agar butiran nasi terurai dan tidak menggumpal.\n4. Tambahkan kecap manis dan garam sesuai takaran baku, besarkan api selama 1–2 menit hingga aroma smokey keluar.\n5. Koreksi rasa, pindahkan ke piring saji (atau kotak kemasan untuk bawa pulang), dan kirim segera ke meja saji.",
            ],

            // 3 SOP Pelayanan
            [
                'jenis' => JenisArtikel::SopPelayanan,
                'judul' => 'Alur menerima pesanan di kasir',
                'id_produk' => null,
                'isi' => "## Standar Pelayanan Kasir\n\n1. Sapa pelanggan dengan ramah dan tanyakan pilihan layanan (**Makan di tempat** atau **Bawa pulang**).\n2. Pilih produk pada halaman **Transaksi Baru** sesuai pesanan dan periksa lencana ketersediaan (*Tersedia*, *Menipis*, atau *Habis*).\n3. Bacakan ulang rincian pesanan, catatan khusus (misalnya *tidak pedas* atau *kurangi es*), dan total nominal kepada pelanggan.\n4. Pilih metode pembayaran (**Tunai**, **QRIS**, atau **Transfer**) lalu pastikan pembayaran diterima sebelum menekan **Simpan Transaksi**.\n5. Cetak **Nota Pembayaran** untuk pelanggan dan pastikan pesanan masuk ke **Antrean Order Slip Dapur**.\n6. Setelah pesanan diserahkan kepada pelanggan, tekan **Tandai Selesai**.",
            ],
            [
                'jenis' => JenisArtikel::SopPelayanan,
                'judul' => 'Pembatalan transaksi oleh kasir',
                'id_produk' => null,
                'isi' => "## Ketentuan Pembatalan Transaksi\n\n1. Pembatalan hanya dapat dilakukan selama transaksi masih berstatus **Diproses** (belum ditandai Selesai).\n2. Konfirmasi terlebih dahulu kepada **Staf Dapur** agar pesanan tidak terlanjur diolah.\n3. Buka halaman **Detail Transaksi**, klik **Batalkan Transaksi**, lalu tulis **alasan pembatalan** secara jelas dan objektif.\n4. Setelah dikonfirmasi, sistem otomatis mengembalikan saldo stok bahan baku sesuai mutasi penjualan asli.\n5. Transaksi yang sudah berstatus **Dibatalkan** bersifat final dan tidak dapat diaktifkan kembali; buat transaksi baru bila pelanggan ingin memesan ulang.",
            ],
            [
                'jenis' => JenisArtikel::SopPelayanan,
                'judul' => 'Menyusun laporan harian',
                'id_produk' => null,
                'isi' => "## Prosedur Laporan Harian Akhir Shift\n\n1. Menjelang tutup kedai, buka menu **Laporan Harian** dan klik **Laporan Hari Ini**.\n2. Periksa ringkasan otomatis (jumlah transaksi, pendapatan, rincian per metode bayar, dan jumlah transaksi dibatalkan) lalu cocokkan dengan uang kas laci dan mutasi QRIS/Transfer.\n3. Catat setiap kendala operasional yang terjadi sepanjang hari pada bagian **Daftar Kendala** (tautkan ke panduan masalah bila relevan).\n4. Pastikan seluruh transaksi yang sudah diserahkan ke pelanggan telah berstatus **Selesai**.\n5. Klik **Kirim Laporan** agar status berubah menjadi **Dikirim** dan dapat ditinjau oleh **Manajer/Pemilik**.",
            ],

            // 2 SOP Pengolahan
            [
                'jenis' => JenisArtikel::SopPengolahan,
                'judul' => 'Standar penyimpanan susu dan bahan dingin',
                'id_produk' => null,
                'isi' => "## Pedoman Penyimpanan Bahan Dingin\n\n1. Simpan susu cair segar pada chiller bersuhu stabil **2–4°C**; jangan meletakkan kemasan di pintu chiller karena suhu sering berubah.\n2. Terapkan prinsip **FIFO (First In, First Out)**: letakkan stok baru di bagian belakang dan gunakan kemasan yang lebih dulu masuk.\n3. Setelah kemasan susu dibuka, tuliskan tanggal dan jam buka pada label, lalu habiskan dalam waktu maksimal **48 jam**.\n4. Jangan mengembalikan susu yang sudah di-steam ke dalam karton atau pitcher susu dingin.\n5. Periksa aroma dan kekentalan susu setiap awal shift sebelum operasional dimulai.",
            ],
            [
                'jenis' => JenisArtikel::SopPengolahan,
                'judul' => 'Membersihkan mesin espresso di akhir shift',
                'id_produk' => null,
                'isi' => "## Prosedur Pembersihan Harian Mesin Espresso\n\n1. Lepaskan portafilter, buang ampas kopi, lalu bilas group head dengan air panas (*flush*) selama 5 detik.\n2. Pasang *blind basket* dengan bubuk pembersih khusus espresso, jalankan siklus *backflush* 5 kali masing-masing 10 detik.\n3. Ulangi *backflush* menggunakan air bersih tanpa bubuk pembersih hingga air bilasan bening.\n4. Rendam portafilter, basket, dan saringan pada air panas selama 15 menit lalu sikat hingga bebas minyak kopi.\n5. Bersihkan *steam wand* dengan kain mikrofiber lembap khusus dan lakukan *purge* uap selama 3 detik.\n6. Kosongkan dan cuci *drip tray*, lalu matikan sakelar daya mesin sesuai panduan keselamatan.",
            ],

            // 3 Panduan Masalah (judul PERSIS sesuai config/panduan.php dan docs/12-tahap-final.md)
            [
                'jenis' => JenisArtikel::PanduanMasalah,
                'judul' => 'Stok bahan tidak cukup saat input pesanan',
                'id_produk' => null,
                'isi' => "## Penanganan Saat Pesanan Ditolak Karena Stok Kurang\n\n1. Baca rincian pesan galat berwarna merah untuk mengetahui **nama bahan**, **jumlah yang dibutuhkan**, dan **saldo tersedia** di sistem.\n2. Konfirmasi secara fisik ke area dapur/bar apakah bahan benar-benar habis atau hanya belum dicatat penerimaannya.\n3. Bila bahan memang kosong, tawarkan menu alternatif yang masih berstatus **Tersedia** kepada pelanggan.\n4. Bila bahan fisik tersedia (misalnya baru datang dari pemasok), segera hubungi **Staf Gudang** untuk mencatat penerimaan dokumen pembelian yang sudah disetujui.\n5. Catat kejadian ini pada **Laporan Harian** sebagai kendala operasional agar batas minimum stok dapat dievaluasi oleh Manajer.",
            ],
            [
                'jenis' => JenisArtikel::PanduanMasalah,
                'judul' => 'Bahan menipis dan perlu diajukan pembelian',
                'id_produk' => null,
                'isi' => "## Langkah Tindak Lanjut Bahan Berstatus Menipis\n\n1. Buka halaman **Stok & Kartu Mutasi** untuk melihat daftar bahan berwarna merah yang saldonya berada di bawah **ambang minimum**.\n2. Periksa **Kartu Stok** bahan terkait guna memastikan tidak ada selisih pencatatan atau penerimaan yang tertunda.\n3. Bagi **Staf Gudang**, klik tombol **Buat Dokumen Pembelian** pada halaman Stok agar bahan menipis otomatis terisi ke formulir pengajuan.\n4. Pilih pemasok utama, masukkan jumlah pesanan sesuai kebutuhan 3–7 hari ke depan beserta perkiraan harga per satuan, lalu kirim pengajuan.\n5. Informasikan nomor dokumen `PB-YYYYMMDD-NN` kepada **Manajer/Pemilik** agar segera ditinjau dan disetujui.",
            ],
            [
                'jenis' => JenisArtikel::PanduanMasalah,
                'judul' => 'Barang datang tidak sesuai dokumen pembelian',
                'id_produk' => null,
                'isi' => "## Prosedur Penanganan Selisih Barang Saat Penerimaan\n\n1. Hitung dan timbang ulang seluruh bahan yang datang bersama kurir pemasok sebelum menandatangani surat jalan.\n2. Apabila jumlah yang diterima kurang atau lebih dari jumlah yang diajukan namun masih layak pakai, catat **Jumlah Diterima** dan **Harga Aktual** sesuai kondisi nyata pada formulir penerimaan.\n3. Apabila barang rusak, kedaluwarsa, atau salah jenis, **tolak penerimaan item tersebut** dan jangan menekan tombol konfirmasi terima sebelum ada penggantian.\n4. Foto bukti ketidaksesuaian dan segera hubungi kontak pemasok yang tercatat pada tab **Pemasok**.\n5. Laporkan selisih pengiriman kepada **Manajer/Pemilik** dan cantumkan dalam kendala operasional harian bila memengaruhi layanan.",
            ],
        ];

        foreach ($daftarArtikel as $item) {
            ArtikelPengetahuan::updateOrCreate(
                ['judul' => $item['judul']],
                [
                    'jenis' => $item['jenis']->value,
                    'isi' => $item['isi'],
                    'id_produk' => $item['id_produk'],
                    'diperbarui_pada' => $waktu,
                ]
            );
        }
    }
}
