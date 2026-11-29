**PENGEMBANGAN SISTEM INFORMASI MANAJEMEN TERINTEGRASI:**

**IMPLEMENTASI TPS, OAS, KMS, DAN MIS**

**PADA USAHA KEDAI MAKANAN DAN MINUMAN**

**STUDI KASUS SIMULASI: KEDAI RASA KITA**

**TUGAS PROJECT MINGGU KE-13 DAN KE-14**

**MATA KULIAH: PRAKTIK MANAJEMEN SISTEM INFORMASI**

**DOSEN PENGAMPU: Rangga Bayu Rinawan, S.Pd., M.Pd.**

<img src="media/9df1e978538024c95618233af8b66ce5791f5e8f.png" title="Logo UNY" style="width:1.96875in;height:2.04167in" alt="Logo Universitas Negeri Yogyakarta" />

**Disusun Oleh:**

**KELOMPOK 7**

**KELAS K**

| **No** | **NIM**     | **Nama**                | **Peran**                   |
|--------|-------------|-------------------------|-----------------------------|
| 1      | 24051130081 | Alfin Himawan Santosa   | Arsitek Data dan Logika TPS |
| 2      | 24051130085 | Naufal Akramziyad P.H   | Analis Sistem dan Integrasi |
| 3      | 24051130099 | Fajri Rahmanto          | Fitur TPS dan Pengujian     |
| 4      | 24051130105 | Devandra Putra Ramadhan | UI/UX dan Frontend          |

**PROGRAM STUDI TEKNOLOGI INFORMASI**

**DEPARTEMEN PENDIDIKAN TEKNIK ELEKTRONIKA DAN INFORMATIKA**

**FAKULTAS TEKNIK**

**UNIVERSITAS NEGERI YOGYAKARTA**

**2026**

# PEMILIHAN KASUS

## Latar Belakang

> Usaha makanan dan minuman skala kecil menjalankan banyak kegiatan yang saling bergantung. Pesanan pelanggan dicatat di kasir, bahan baku keluar menurut resep, bahan dibeli dari pemasok, dan pemilik usaha perlu mengetahui hasil semuanya untuk mengambil keputusan. Bila setiap kegiatan dicatat terpisah, misalnya penjualan di satu buku dan stok di lembar kerja lain, data tidak saling menjelaskan. Stok yang dihitung manual tertinggal dari penjualan, pembelian sulit ditelusuri, dan pemilik baru mengetahui bahan habis ketika pesanan sudah tidak dapat dilayani.
>
> Sistem informasi manajemen terintegrasi menjawab keadaan itu dengan menghubungkan empat jenis sistem yang masing-masing mempunyai tugas berbeda:

- **Transaction Processing System (TPS)** mencatat transaksi rutin, yaitu penjualan, pembatalan, perubahan status pesanan, perubahan stok, dan pembelian bahan.

- **Office Automation System (OAS)** menghasilkan dan mengelola dokumen yang mengiringi transaksi, yaitu nota, order slip dapur, dokumen pembelian, dan laporan harian.

- **Knowledge Management System (KMS)** menyimpan pengetahuan operasional agar dapat dipakai ulang, yaitu resep, prosedur kerja (SOP), dan panduan penanganan masalah.

- **Management Information System (MIS)** meringkas data dari ketiga sistem lain menjadi informasi yang dipakai manajer untuk memutuskan, yaitu dashboard penjualan, stok, dan pembelian.

> Dokumen ini disusun untuk project mata kuliah Praktik Manajemen Sistem Informasi dengan pendekatan pembelajaran berbasis masalah (*problem-based learning*). Kelompok memilih studi kasus **Sistem Informasi Manajemen Terintegrasi pada Usaha Kedai Makanan dan Minuman** dan menerapkannya pada **Kedai Rasa Kita**, sebuah kedai fiktif yang dirancang untuk simulasi.
>
> Kedai Rasa Kita tidak diamati secara langsung. Kelompok tidak melakukan observasi, wawancara, survei, ataupun meminta izin kepada pemilik usaha. Nama kedai, produk, harga, takaran resep, pemasok, dan seluruh angka transaksi di dalam dokumen ini merupakan asumsi perancangan, bukan data usaha sungguhan. Asumsi pokok dirangkum pada Tabel 1 dan datanya dilengkapi pada bagian H.
>
> **Tabel .** Profil Kedai Rasa Kita (asumsi simulasi)

| **Aspek**            | **Asumsi simulasi**                                                                                                                                    |
|----------------------|--------------------------------------------------------------------------------------------------------------------------------------------------------|
| **Jenis usaha**      | Kedai skala kecil; makan di tempat dan bawa pulang, tanpa pesan antar.                                                                                 |
| **Jam operasional**  | 10.00 sampai 21.00 setiap hari.                                                                                                                        |
| **Pembayaran**       | Dibayar di muka di kasir dengan tunai, QRIS, atau transfer. Metode bayar hanya dicatat sebagai data; tidak ada pemrosesan melalui penyedia pembayaran. |
| **Produk**           | 12 produk dalam 4 kategori (Kopi, Non-Kopi, Makanan Ringan, Makanan Berat); setiap produk memiliki resep bahan.                                        |
| **Bahan baku**       | 18 bahan dengan satuan g, ml, atau pcs; setiap bahan memiliki ambang stok minimum.                                                                     |
| **Pemasok**          | 5 pemasok; yang disimpan hanya nama dan kontak.                                                                                                        |
| **Tim kedai**        | 1 manajer/pemilik, 2 kasir bergilir, 2 staf dapur/barista, 1 staf gudang dan pembelian, 1 admin sistem.                                                |
| **Volume penjualan** | Sekitar 30 transaksi per hari; akhir pekan lebih ramai.                                                                                                |
| **Pelacakan stok**   | Per bahan baku: berkurang otomatis menurut resep saat penjualan dan bertambah saat barang pembelian diterima.                                          |

> Dokumen ini memuat hasil kerja kelompok untuk tagihan minggu ke-13 dan ke-14 dan disusun mengikuti butir tagihan pada Classroom. Bagian B berisi identifikasi kebutuhan sistem: transaksi rutin, dokumen penting, pengetahuan yang perlu disimpan, dan laporan manajerial. Bagian C memuat diagram alir dan DFD proses utama, bagian D mendeskripsikan peran pengguna, bagian E memuat desain awal tampilan input TPS dan dashboard MIS, bagian F memuat rancangan basis data dan relasinya, dan bagian G memuat TPS untuk input dan pembaruan transaksi. Setiap kebutuhan diberi kode agar dapat ditelusuri dari masalah sampai ke tampilan.

## Identifikasi Masalah

> Kedai Rasa Kita dirancang dengan lima masalah operasional yang lazim pada kedai kecil. Kelimanya adalah skenario simulasi dan menjadi dasar seluruh kebutuhan sistem.
>
> **Tabel .** Masalah operasional Kedai Rasa Kita

| **Kode** | **Masalah operasional**                                                               | **Dampak**                                                            | **Ditangani oleh** |
|----------|---------------------------------------------------------------------------------------|-----------------------------------------------------------------------|--------------------|
| M1       | Penjualan dan stok bahan dicatat terpisah (buku atau lembar kerja).                   | Stok tidak sinkron; bahan habis mendadak saat jam ramai.              | TPS                |
| M2       | Pembelian bahan tanpa dokumen dan persetujuan yang jelas; harga beli tidak tersimpan. | Belanja sulit ditelusuri dan biaya sulit dinilai.                     | TPS dan OAS        |
| M3       | Resep dan SOP tersebar di catatan pribadi dan pesan percakapan.                       | Takaran dan kualitas tidak konsisten; karyawan baru lambat belajar.   | KMS                |
| M4       | Kendala harian tidak didokumentasikan.​                                                | Masalah yang sama berulang karena tidak ada pelajaran yang tersimpan. | OAS dan KMS        |
| M5       | Manajer tidak memiliki ringkasan terkini penjualan, belanja, dan stok.                | Keputusan belanja dan menu berdasarkan perkiraan.                     | MIS                |

> Kelima masalah saling berkaitan. Stok yang tidak akurat (M1) memicu belanja mendadak tanpa dokumen (M2); kendala yang tidak dicatat (M4) tidak pernah menjadi panduan (M3); dan tanpa ringkasan (M5) manajer tidak melihat pola dari semuanya. Keterkaitan inilah yang membuat keempat sistem harus terintegrasi dan tidak berdiri sendiri.

## Tujuan

### Tujuan Pembelajaran

> Proyek ini mengacu pada tiga tujuan pembelajaran yang ditetapkan dosen pengampu:

1.  merancang dan mensimulasikan sistem informasi manajemen yang mengintegrasikan berbagai komponen;

2.  menganalisis aliran data antarsistem dan perannya dalam pengambilan keputusan;

3.  mempresentasikan hasil proyek secara profesional dengan pendekatan berbasis masalah nyata.

### Tujuan Sistem

> Sistem bertujuan mengubah setiap transaksi kedai menjadi stok yang akurat, dokumen yang rapi, pengetahuan yang dapat dipakai ulang, dan informasi yang dipakai manajer untuk memutuskan. Tujuan itu dirumuskan menjadi enam sasaran terukur pada Tabel 3.
>
> **Tabel .** Tujuan terukur sistem

| **Kode** | **Tujuan terukur**                                                                                                               | **Dibuktikan pada** | **Cara memeriksa**                                                                         |
|----------|----------------------------------------------------------------------------------------------------------------------------------|---------------------|--------------------------------------------------------------------------------------------|
| TJ1      | Setiap penjualan otomatis mengurangi stok bahan sesuai resep.                                                                    | Bagian C.1, G.2     | Membandingkan stok sebelum dan sesudah satu transaksi.                                     |
| TJ2      | Perubahan status atau pembatalan penjualan memperbarui transaksi; pembatalan mengembalikan stok.                                 | Bagian E.1, G.3     | Mengubah status satu transaksi, lalu memeriksa riwayat transaksi dan stok.                 |
| TJ3      | Pembelian bahan melewati dokumen yang disetujui; stok naik hanya saat barang diterima.                                           | Bagian C.1, G.4     | Memeriksa status dokumen dan stok pada tiap tahap.                                         |
| TJ4      | Data yang dibutuhkan sistem lain tersedia lewat kunci yang sama (nomor transaksi, nomor dokumen pembelian, ID produk, ID bahan). | Bagian F.4, C.4     | Menelusuri aliran F1 sampai F8 pada ERD dan DFD.                                           |
| TJ5      | Dashboard MIS menampilkan lima indikator yang dihitung dari data transaksi.                                                      | Bagian E.2          | Menelusuri tiap indikator ke tabel basis data dan membandingkannya dengan hitungan manual. |
| TJ6      | Alur stok menipis, dokumen pembelian, lalu stok naik berjalan tuntas.                                                            | Bagian G.4          | Menjalankan skenario SK-2.                                                                 |

## Ruang Lingkup

> Ruang lingkup proyek adalah satu kedai, satu lokasi, dan satu aplikasi web dengan empat modul. Dosen pengampu menetapkan bahwa yang diimplementasikan adalah TPS berupa input dan pembaruan transaksi, sedangkan dashboard MIS cukup berupa desain. Karena itu keempat sistem dirancang pada diagram, basis data, dan alur data, tetapi kedalamannya berbeda seperti pada Tabel 4.
>
> **Tabel .** Ruang lingkup tiap sistem

| **Sistem** | **Dirancang pada dokumen ini**                                                      | **Diimplementasikan atau disimulasikan**                                                                                                                                                                                       |
|------------|-------------------------------------------------------------------------------------|--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| **TPS**    | Diagram alir, DFD, ERD, dan layar input.                                            | Login lima peran; data master; input penjualan; pembaruan status dan pembatalan; pembelian (buat, ajukan, setujui atau tolak, terima); stok otomatis beserta riwayat; riwayat transaksi. Hasilnya disimulasikan pada bagian G. |
| **OAS**    | Nota, order slip, dokumen pembelian, dan laporan harian pada DFD, ERD, dan alur.    | Dokumen pembelian sebagai bagian pembelian TPS. Nota dan order slip pada Tahap 2. Laporan harian sebagai opsi.                                                                                                                 |
| **KMS**    | Resep, SOP, dan panduan masalah pada DFD dan ERD.                                   | Data resep (bahan dan takaran) yang dipakai untuk pengurangan stok. Halaman baca SOP dan panduan sebagai opsi.                                                                                                                 |
| **MIS**    | Desain dashboard dengan lima indikator beserta keterlacakannya ke tabel basis data. | Dashboard sederhana pada Tahap 2.                                                                                                                                                                                              |

> Batasan yang berlaku untuk seluruh dokumen:

- Data bersifat simulasi dan dibangkitkan dari asumsi yang dicatat pada bagian H; tidak ada data hasil observasi.

- Pembayaran hanya dicatat sebagai metode (tunai, QRIS, atau transfer) dan tidak dihubungkan dengan penyedia pembayaran.

- Di luar cakupan: pesan antar dan pesanan daring, program member dan promosi, penggajian dan akuntansi lengkap, multicabang, perangkat keras (printer termal, pemindai kode batang), aplikasi seluler native, serta pemberitahuan lewat surel atau aplikasi percakapan.

# IDENTIFIKASI KEBUTUHAN SISTEM (MINGGU KE-13)

## Gambaran Umum Sistem

> Sistem dibangun sebagai satu aplikasi web dengan empat modul, bukan empat aplikasi terpisah. Keempat modul memakai satu basis data dan satu sistem login, sehingga data dari satu modul langsung dapat dibaca modul lain melalui kunci yang sama: nomor transaksi, nomor dokumen pembelian, ID produk, dan ID bahan. Gambar 1 memperlihatkan susunan itu beserta delapan aliran data F1 sampai F8 yang diuraikan pada bagian B.9.
>
> **Gambar .** Arsitektur sistem terintegrasi Kedai Rasa Kita
>
> <img src="media/9c361ab544596b8256f4422baa1a67954cea1bfc.png" title="Arsitektur sistem terintegrasi Kedai Rasa Kita" style="width:5.65625in;height:4.71875in" alt="Diagram arsitektur: lima peran pengguna mengakses satu aplikasi web berisi modul TPS, OAS, KMS, dan MIS yang berbagi satu basis data, dengan aliran data F1 sampai F8." />
>
> **Tabel .** Fungsi setiap sistem dalam alur kedai

| **Sistem** | **Fungsi di Kedai Rasa Kita**                                                                                    | **Masalah** | **Data utama**                                                             |
|------------|------------------------------------------------------------------------------------------------------------------|-------------|----------------------------------------------------------------------------|
| **TPS**    | Merekam penjualan, perubahan status, pembatalan, perubahan stok, dan pembelian bahan; menjaga stok tetap akurat. | M1, M2      | Transaksi penjualan, rincian, mutasi stok, data master, dokumen pembelian. |
| **OAS**    | Menghasilkan nota, order slip dapur, dokumen pembelian dengan alur persetujuan, dan laporan harian.              | M2, M4      | Dokumen pembelian, laporan harian, catatan kendala.                        |
| **KMS**    | Menyimpan resep terstruktur, SOP, dan panduan masalah; menautkan kendala ke panduan.                             | M3, M4      | Resep bahan, artikel pengetahuan.                                          |
| **MIS**    | Menghitung lima indikator manajerial dari data TPS, OAS, dan KMS.                                                | M5          | Tanpa tabel sendiri; membaca tabel transaksi, stok, dan pembelian.         |

> Susunan satu aplikasi itu disebut arsitektur monolit modular: seluruh modul berada dalam satu kode program dan satu basis data, tetapi tetap dipisahkan menurut fungsinya (TPS, OAS, KMS, dan MIS). Arsitektur ini dipilih dibanding layanan mikro (microservice) karena tiga alasan. Pertama, ruang lingkupnya hanya satu kedai di satu lokasi yang dikerjakan empat orang dalam waktu terbatas, sehingga tidak ada kebutuhan menjalankan dan mengembangkan tiap modul secara terpisah. Kedua, kebutuhan KNF02 menuntut penjualan, pengurangan stok, dan mutasi stok tersimpan dalam satu transaksi basis data; pada layanan mikro dengan basis data terpisah, hal ini memerlukan koordinasi antarlayanan yang rumit. Ketiga, dashboard MIS menghitung langsung dari tabel TPS dan OAS tanpa tabel ringkasan (KNF05), yang paling sederhana bila semuanya berada dalam satu basis data. Tabel 6 merangkum teknologi yang dipilih.
>
> **Tabel .** Teknologi yang dipilih untuk pengembangan sistem

| **Komponen**             | **Pilihan**                        | **Alasan**                                                                                                                            |
|--------------------------|------------------------------------|---------------------------------------------------------------------------------------------------------------------------------------|
| **Arsitektur**           | Monolit modular, satu aplikasi web | Satu basis data dan satu login untuk empat modul; mudah dibangun dan diuji oleh tim kecil.                                            |
| **Kerangka kerja**       | Laravel (PHP)                      | Menyediakan autentikasi, pemeriksaan peran, migrasi basis data, dan relasi antartabel yang sesuai dengan rancangan (KNF01 dan KNF02). |
| **Basis data**           | MySQL (mesin InnoDB)               | Basis data relasional yang mendukung kunci asing dan transaksi, sesuai rancangan pada bagian F.                                       |
| **Antarmuka**            | Blade dan Tailwind CSS             | Halaman dirender di server dan responsif untuk komputer atau tablet kasir (KNF06); tampilan dan logika berada dalam satu repositori.  |
| **Perancangan tampilan** | Figma                              | Dipakai untuk desain layar pada bagian E.                                                                                             |
| **Pengelolaan kode**     | Git dan GitHub                     | Membagi kerja antaranggota dan mencatat riwayat perubahan; repositori dikumpulkan pada Tahap 2.                                       |

> Pilihan teknologi memengaruhi cara sistem dibangun, bukan isi rancangan: diagram alir, DFD, ERD, dan kebutuhan pada dokumen ini tetap berlaku bila kelompok memakai teknologi lain.

## Proses Bisnis

> Kedai menjalankan enam proses bisnis (P1 sampai P6). P1 dan P2 digambar sebagai diagram alir pada bagian C.2 karena keduanya menjadi inti implementasi TPS; seluruh proses tercakup pada DFD di bagian C.3.
>
> **Tabel .** Daftar proses bisnis

| **Kode** | **Proses**                               | **Pemicu**                             | **Aktor utama**            | **Sistem terlibat**     |
|----------|------------------------------------------|----------------------------------------|----------------------------|-------------------------|
| P1       | Penjualan dan pelayanan pesanan          | Pelanggan memesan                      | Kasir, staf dapur          | TPS, OAS, KMS           |
| P2       | Pembelian dan penerimaan bahan           | Kebutuhan belanja atau stok menipis    | Staf gudang, manajer       | TPS, OAS                |
| P3       | Pengendalian persediaan                  | Stok turun di bawah ambang             | Staf gudang, manajer       | TPS, MIS                |
| P4       | Penutupan harian dan laporan operasional | Akhir jam operasional                  | Kasir, manajer             | OAS, TPS, KMS           |
| P5       | Pengelolaan pengetahuan operasional      | Produk atau SOP baru; kendala berulang | Manajer, admin, semua staf | KMS                     |
| P6       | Monitoring dan keputusan manajerial      | Manajer membuka dashboard              | Manajer                    | MIS, lalu TPS, OAS, KMS |

### P1. Penjualan dan Pelayanan Pesanan

1.  Kasir memilih produk dan jumlah; sistem menampilkan total.

2.  Kasir memilih metode bayar dan jenis layanan, lalu menyimpan transaksi; pembayaran dilakukan di muka.

3.  Sistem memberi nomor transaksi, mengurangi stok bahan menurut resep, dan mencatat perubahan stok.

4.  Sistem menghasilkan nota untuk pelanggan dan order slip untuk dapur; status pesanan Diproses.

5.  Staf dapur membaca order slip, membuka resep bila perlu, lalu mengubah status menjadi Selesai.

6.  Bila ada salah input atau pesanan batal, kasir membatalkan transaksi dengan alasan; stok dikembalikan dan status menjadi Dibatalkan.

### P2. Pembelian dan Penerimaan Bahan Baku

1.  Staf gudang membuat dokumen pembelian berisi pemasok, bahan, jumlah, dan perkiraan harga; dokumen dapat terisi awal dari daftar stok menipis.

2.  Dokumen diajukan; manajer menyetujui atau menolak dengan catatan.

3.  Saat barang datang, staf gudang mencatat penerimaan dengan jumlah dan harga aktual.

4.  Sistem menambah stok, mencatat perubahan stok, menyimpan harga beli, dan mengubah status dokumen menjadi Diterima.

### P3 sampai P6

> **P3 Pengendalian persediaan.** Setiap penjualan, pembatalan, dan penerimaan barang memperbarui stok berjalan per bahan. Bahan yang berada di bawah ambang minimum tampil sebagai stok menipis pada halaman stok dan dashboard, lalu ditindaklanjuti melalui P2.
>
> **P4 Penutupan harian.** Kasir membuka laporan harian; sistem mengisi ringkasan otomatis (jumlah transaksi, pendapatan, rincian per metode bayar, pembelian yang diterima). Kasir menambah catatan kendala dan mengirim laporan, kemudian manajer meninjaunya dan dapat menulis tindak lanjut.
>
> **P5 Pengelolaan pengetahuan.** Manajer atau admin menulis dan memperbarui resep, SOP, dan panduan masalah. Kendala berulang dari laporan harian diubah menjadi panduan baru atau revisi SOP. Perubahan takaran resep langsung memengaruhi pengurangan stok berikutnya.
>
> **P6 Monitoring dan keputusan.** Dashboard menghitung indikator dari transaksi, stok, dan dokumen pembelian. Manajer membaca hasilnya, lalu memutuskan: membuat dokumen pembelian, mengubah ambang stok atau harga, atau merevisi resep dan SOP. Keputusan dijalankan melalui TPS, OAS, atau KMS dan terlihat pada dashboard periode berikutnya.

## Identifikasi Kebutuhan TPS (Transaksi Rutin)

> TPS menangani tujuh transaksi rutin. Tabel 8 merinci aktor, data yang dicatat, aturan validasi dan penyimpanan, serta keluarannya. Aturan validasi pada kolom keempat menjadi dasar perancangan form (bagian E.1) dan pengujian (bagian G.5).
>
> **Tabel .** Identifikasi transaksi rutin (TPS)

| **Kode dan transaksi rutin**                                                                            | **Aktor**                              | **Data yang dicatat**                                                                                        | **Validasi dan penyimpanan**                                                                                                                                                                                                                               | **Keluaran dan proses**                                             |
|---------------------------------------------------------------------------------------------------------|----------------------------------------|--------------------------------------------------------------------------------------------------------------|------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|---------------------------------------------------------------------|
| **TR1** Penjualan: setiap pesanan dibayar di kasir, sekitar 30 per hari                                 | Kasir                                  | Nomor transaksi, tanggal dan jam, produk, jumlah, harga satuan, metode bayar, jenis layanan, kasir, status   | Minimal satu item; jumlah bilangan bulat minimal 1; produk aktif; stok bahan cukup menurut resep (bila tidak, seluruh transaksi ditolak); total dihitung sistem; transaksi, rincian, pengurangan stok, dan mutasi disimpan dalam satu transaksi basis data | Transaksi berstatus Diproses bernomor unik; nota dan order slip. P1 |
| **TR2** Pembatalan penjualan: salah input atau pesanan batal, sesekali                                  | Kasir, Manajer                         | Nomor transaksi, alasan, waktu, pengguna                                                                     | Alasan wajib diisi; hanya transaksi berstatus Diproses yang dapat dibatalkan; stok dikembalikan menurut resep dan dicatat sebagai mutasi pembatalan; status Dibatalkan bersifat final                                                                      | Transaksi Dibatalkan dan log status. P1                             |
| **TR3** Perubahan status pesanan dari Diproses ke Selesai: setiap pesanan                               | Staf dapur, Kasir                      | Status lama dan baru, waktu perubahan, pengguna                                                              | Hanya kasir dan staf dapur; hanya perubahan Diproses ke Selesai; status Selesai bersifat final; stok tidak berubah                                                                                                                                         | Log status transaksi. P1                                            |
| **TR4** Perubahan stok bahan: otomatis pada penjualan, pembatalan, dan penerimaan barang                | Sistem (dipicu TR1, TR2, TR6)          | Bahan, jenis mutasi, jumlah (tambah atau kurang), stok sesudah, transaksi atau dokumen asal, pengguna, waktu | Pengurangan sama dengan takaran resep dikali jumlah; stok tidak boleh negatif; saldo stok dan baris mutasi diperbarui bersama dalam satu transaksi basis data                                                                                              | Riwayat perubahan stok (kartu stok). P1, P2, P3                     |
| **TR5** Pengajuan pembelian bahan: saat stok menipis atau perlu belanja, beberapa kali per minggu       | Staf gudang                            | Nomor dokumen, pemasok, bahan, jumlah, perkiraan harga, tanggal ajuan                                        | Minimal satu bahan; jumlah lebih dari nol; satu dokumen untuk satu pemasok; status awal Diajukan                                                                                                                                                           | Dokumen pembelian. P2                                               |
| **TR6** Persetujuan dan penerimaan pembelian: setelah diajukan dan saat barang datang                   | Manajer (setuju), Staf gudang (terima) | Keputusan dan catatan, tanggal, jumlah dan harga aktual, tanggal terima                                      | Hanya manajer yang memutuskan; Diajukan menjadi Disetujui atau Ditolak; penerimaan hanya untuk dokumen Disetujui; saat Diterima stok bertambah sebesar jumlah diterima dan harga aktual disimpan                                                           | Stok naik; riwayat harga beli. P2                                   |
| **TR7** Pemeliharaan data master (produk, harga, resep, bahan, ambang stok, pemasok, pengguna): berkala | Admin, Manajer, Staf gudang            | Nama, kategori, harga, takaran resep, satuan, ambang minimum, kontak, peran                                  | Hanya peran berwenang (bagian D); kode produk dan kode bahan unik; perubahan harga tidak mengubah transaksi lama karena harga satuan disalin ke rincian transaksi                                                                                          | Data master terbaru. Semua proses                                   |

> *Jenis layanan (makan di tempat atau bawa pulang) pada TR1 adalah tambahan rancangan karena order slip dapur membutuhkannya.*

## Identifikasi Kebutuhan OAS (Dokumen Penting)

> OAS menangani lima dokumen penting yang mengiringi transaksi (Tabel 9). Dokumen dibuat dari data yang sudah ada di TPS sehingga nomor dan isinya tidak perlu diketik ulang.
>
> **Tabel .** Identifikasi dokumen penting (OAS)

| **Kode dan dokumen**                        | **Pembuat menuju pengguna**            | **Isi pokok**                                                                                                                                    | **Kebutuhan sistem**                                                                              | **Proses dan status**      |
|---------------------------------------------|----------------------------------------|--------------------------------------------------------------------------------------------------------------------------------------------------|---------------------------------------------------------------------------------------------------|----------------------------|
| **DP1** Nota penjualan                      | Kasir menuju pelanggan                 | Nomor transaksi, tanggal, item dan harga, total, metode bayar                                                                                    | Dibuat otomatis dari TR1 sebagai halaman yang dapat dicetak, bernomor sama dengan transaksi       | P1. Tahap 2                |
| **DP2** Order slip dapur                    | Kasir menuju staf dapur                | Nomor transaksi, item dan jumlah, jenis layanan, tautan resep (opsi)                                                                             | Menampilkan hanya yang dibutuhkan dapur dan menjadi tempat staf dapur mengubah status             | P1. Tahap 2                |
| **DP3** Dokumen pembelian                   | Staf gudang, manajer, lalu staf gudang | Nomor dokumen, pemasok, bahan dan jumlah, perkiraan harga, status, catatan keputusan, jumlah dan harga aktual                                    | Menjaga alur Diajukan, Disetujui atau Ditolak, Diterima; hanya manajer yang menyetujui            | P2. Implementasi           |
| **DP4** Riwayat perubahan stok (kartu stok) | Sistem menuju staf gudang dan manajer  | Bahan, jenis perubahan, jumlah, nomor referensi, stok sesudah                                                                                    | Dapat disaring per bahan dan menunjuk transaksi atau dokumen asal                                 | P1 sampai P3. Implementasi |
| **DP5** Laporan harian penutupan            | Kasir menuju manajer                   | Ringkasan otomatis (jumlah transaksi, pendapatan, rincian per metode bayar, pembelian diterima), catatan kendala, status Ditinjau, tindak lanjut | Mengisi ringkasan otomatis, menyimpan catatan kendala, dan memungkinkan manajer menandai Ditinjau | P4. Rancangan; opsi        |

## Identifikasi Kebutuhan KMS (Pengetahuan yang Perlu Disimpan)

> KMS menyimpan enam jenis pengetahuan (Tabel 10). Resep adalah satu-satunya pengetahuan yang langsung dipakai TPS, yaitu bahan dan takarannya menentukan pengurangan stok pada setiap penjualan.
>
> **Tabel .** Identifikasi pengetahuan yang perlu disimpan (KMS)

| **Kode dan pengetahuan**                                  | **Penulis menuju pengguna**                     | **Isi pokok**                                                                                                              | **Kebutuhan sistem**                                                                                     | **Proses dan status**                                            |
|-----------------------------------------------------------|-------------------------------------------------|----------------------------------------------------------------------------------------------------------------------------|----------------------------------------------------------------------------------------------------------|------------------------------------------------------------------|
| **PN1** Resep produk                                      | Manajer atau admin menuju staf dapur dan sistem | Bahan dan takaran terstruktur per produk, ditambah langkah pembuatan                                                       | Menyimpan takaran dalam bentuk yang dapat dihitung agar tiap penjualan mengurangi stok sesuai resep (F1) | P1, P5. Implementasi untuk bahan dan takaran; langkah: rancangan |
| **PN2** SOP pelayanan pelanggan                           | Manajer atau admin menuju semua staf            | Urutan melayani pesanan, pembayaran, penanganan keluhan, pembatalan                                                        | Dapat dibaca semua peran; hanya manajer dan admin yang mengubah                                          | P5. Rancangan; opsi                                              |
| **PN3** SOP pengolahan makanan dan minuman                | Manajer atau admin menuju staf dapur            | Kebersihan, penyimpanan bahan, takaran standar, urutan kerja                                                               | Dapat dibaca semua peran; hanya manajer dan admin yang mengubah                                          | P5. Rancangan; opsi                                              |
| **PN4** Panduan penanganan masalah operasional            | Manajer atau admin menuju semua staf            | Contoh simulasi: stok menipis atau habis saat ramai, salah input transaksi, pembayaran QRIS belum masuk, pemasok terlambat | Tertaut dari peringatan stok menipis dan laporan harian (F8)                                             | P3, P5. Rancangan; opsi                                          |
| **PN5** Catatan kendala dan pelajaran dari laporan harian | Kasir menuju manajer                            | Kendala, tanggal, tindak lanjut; kendala berulang menjadi panduan baru atau revisi SOP                                     | Menyimpan kendala dari DP5 dan menautkannya ke panduan (F7)                                              | P4, P5. Rancangan; opsi                                          |
| **PN6** Riwayat harga beli per bahan dan pemasok          | Staf gudang (dari DP3) menuju manajer           | Bahan, pemasok, harga aktual, tanggal terima                                                                               | Menyimpan harga aktual tiap penerimaan agar belanja dapat dibandingkan                                   | P2. Implementasi                                                 |

## Identifikasi Kebutuhan MIS (Laporan Manajerial)

> MIS menjawab tujuh pertanyaan manajer (Tabel 11). LM1 sampai LM5 adalah lima indikator dashboard yang dirancang pada bagian E.2; LM6 dan LM7 melengkapinya dengan tinjauan laporan harian dan riwayat transaksi. Transaksi berstatus Dibatalkan tidak dihitung dalam LM1 sampai LM3.
>
> **Tabel .** Identifikasi laporan manajerial (MIS)

| **Kode dan laporan**                            | **Pertanyaan manajer**                                                            | **Sumber data**                        | **Penerima dan periode**                  | **Proses dan status**                                  |
|-------------------------------------------------|-----------------------------------------------------------------------------------|----------------------------------------|-------------------------------------------|--------------------------------------------------------|
| **LM1** Penjualan hari ini                      | Berapa transaksi dan pendapatan hari ini?                                         | TR1                                    | Manajer, Admin; hari berjalan             | P6. Rancangan; Tahap 2                                 |
| **LM2** Tren pendapatan harian                  | Naik atau turunkah pendapatan, dan bagaimana akhir pekan?                         | TR1                                    | Manajer, Admin; 30 hari terakhir          | P6. Rancangan; Tahap 2                                 |
| **LM3** Produk terlaris                         | Produk mana yang paling laku dan mana yang jarang terjual?                        | TR1 (jumlah terjual per produk)        | Manajer, Admin; 30 hari terakhir          | P6. Rancangan; Tahap 2                                 |
| **LM4** Stok menipis                            | Bahan apa yang harus dibeli sekarang?                                             | TR4 (stok berjalan) dan ambang minimum | Manajer, Staf gudang; saat dibuka         | P3, P6. Halaman stok: implementasi; dashboard: Tahap 2 |
| **LM5** Ringkasan pembelian                     | Berapa dokumen menunggu persetujuan dan berapa nilai belanja yang sudah diterima? | DP3                                    | Manajer; saat dibuka dan 30 hari terakhir | P6. Rancangan; Tahap 2                                 |
| **LM6** Tinjauan laporan harian                 | Kendala apa yang muncul dan apa tindak lanjutnya?                                 | DP5                                    | Manajer; harian                           | P4, P6. Rancangan; opsi                                |
| **LM7** Riwayat transaksi dengan filter tanggal | Transaksi apa saja pada tanggal tertentu dan siapa yang mencatat?                 | TR1, TR2, TR3                          | Manajer, Admin, Kasir; sesuai filter      | P6. Implementasi                                       |

## Kebutuhan Fungsional

> Kebutuhan fungsional pada Tabel 12 diturunkan dari kebutuhan transaksi, dokumen, pengetahuan, dan laporan di atas. Kolom Sumber menunjukkan kebutuhan yang melahirkannya, dan kolom Status menunjukkan sejauh mana kebutuhan itu dikerjakan: Implementasi (aplikasi TPS), Tahap 2, Rancangan (hanya pada dokumen), atau Opsi (dikerjakan bila fitur wajib selesai).
>
> **Tabel .** Kebutuhan fungsional

| **Kode** | **Kebutuhan fungsional**                                                                                                       | **Peran**                     | **Sumber**     | **Status**      |
|----------|--------------------------------------------------------------------------------------------------------------------------------|-------------------------------|----------------|-----------------|
| KF01     | Pengguna masuk dan keluar dari sistem dengan surel dan kata sandi.                                                             | Semua                         | TR7            | Implementasi    |
| KF02     | Sistem membatasi menu dan aksi menurut peran pengguna.                                                                         | Semua                         | TR7            | Implementasi    |
| KF03     | Mengelola kategori, produk, dan harga jual.                                                                                    | Admin, Manajer                | TR7            | Implementasi    |
| KF04     | Mengelola bahan baku, satuan, dan ambang stok minimum.                                                                         | Admin, Manajer, Gudang        | TR7            | Implementasi    |
| KF05     | Mengelola pemasok.                                                                                                             | Admin, Gudang                 | TR7            | Implementasi    |
| KF06     | Mengelola resep (bahan dan takaran per produk).                                                                                | Admin, Manajer                | PN1, TR7       | Implementasi    |
| KF07     | Kasir memilih produk, jumlah, jenis layanan, dan metode bayar pada satu form penjualan.                                        | Kasir                         | TR1            | Implementasi    |
| KF08     | Sistem menghitung subtotal dan total secara otomatis.                                                                          | Kasir                         | TR1            | Implementasi    |
| KF09     | Sistem menolak transaksi bila stok bahan menurut resep tidak cukup, disertai pesan yang menyebut bahan dan jumlahnya.          | Kasir                         | TR1, TR4       | Implementasi    |
| KF10     | Sistem menyimpan transaksi, rincian, pengurangan stok, dan mutasi stok dalam satu transaksi basis data.                        | Sistem                        | TR1, TR4       | Implementasi    |
| KF11     | Sistem memberi nomor transaksi unik berformat TRX-tanggal-urutan.​                                                              | Sistem                        | TR1            | Implementasi    |
| KF12     | Menampilkan daftar transaksi dengan filter tanggal, status, dan kasir.                                                         | Kasir, Manajer, Admin         | LM7            | Implementasi    |
| KF13     | Menampilkan detail transaksi beserta rincian item dan riwayat status.                                                          | Kasir, Manajer, Admin         | TR1, TR3       | Implementasi    |
| KF14     | Mengubah status pesanan dari Diproses ke Selesai dan mencatatnya pada log status.                                              | Kasir, Dapur                  | TR3            | Implementasi    |
| KF15     | Mengubah metode bayar dan catatan pada transaksi berstatus Diproses.                                                           | Kasir                         | TR1            | Implementasi    |
| KF16     | Membatalkan transaksi berstatus Diproses dengan alasan wajib; stok dikembalikan; status Dibatalkan final.                      | Kasir, Manajer                | TR2, TR4       | Implementasi    |
| KF17     | Menampilkan riwayat perubahan stok per bahan beserta transaksi atau dokumen asalnya.                                           | Gudang, Manajer, Kasir, Admin | TR4, DP4       | Implementasi    |
| KF18     | Membuat dan mengajukan dokumen pembelian.                                                                                      | Gudang                        | TR5, DP3       | Implementasi    |
| KF19     | Menyetujui atau menolak dokumen pembelian dengan catatan.                                                                      | Manajer                       | TR6, DP3       | Implementasi    |
| KF20     | Mencatat penerimaan barang; stok bertambah dan harga beli aktual tersimpan.                                                    | Gudang                        | TR6, PN6       | Implementasi    |
| KF21     | Menghasilkan nota dan order slip yang dapat dicetak, bernomor sama dengan transaksi.                                           | Kasir, Dapur                  | DP1, DP2       | Tahap 2         |
| KF22     | Laporan harian: ringkasan otomatis, catatan kendala, tinjauan manajer.                                                         | Kasir, Manajer                | DP5, PN5, LM6  | Rancangan; opsi |
| KF23     | Menyimpan dan membaca artikel pengetahuan (resep, SOP, panduan masalah).                                                       | Admin, Manajer, semua peran   | PN2 sampai PN4 | Rancangan; opsi |
| KF24     | Menautkan kendala pada laporan harian ke panduan dan menampilkan tautan KMS pada layar kerja.                                  | Kasir, Manajer                | PN4, PN5       | Rancangan; opsi |
| KF25     | Dashboard menampilkan lima indikator: penjualan hari ini, tren pendapatan, produk terlaris, stok menipis, ringkasan pembelian. | Manajer, Admin                | LM1 sampai LM5 | Tahap 2         |
| KF26     | Membuat draf dokumen pembelian dari daftar stok menipis.                                                                       | Manajer, Gudang               | LM4, TR5       | Opsi            |
| KF27     | Filter periode dashboard (hari ini, 7 hari, 30 hari).                                                                          | Manajer                       | LM2, LM3       | Opsi            |

## Kebutuhan Nonfungsional

> Kebutuhan nonfungsional pada Tabel 13 menetapkan mutu yang harus dipenuhi sistem. Angka yang tercantum adalah target perancangan, bukan hasil pengukuran.
>
> **Tabel .** Kebutuhan nonfungsional

| **Kode** | **Kategori**      | **Kebutuhan**                                                                                                            | **Cara pemenuhan**                                                                                                           |
|----------|-------------------|--------------------------------------------------------------------------------------------------------------------------|------------------------------------------------------------------------------------------------------------------------------|
| KNF01    | Keamanan          | Hanya pengguna terdaftar yang dapat masuk, dan setiap peran hanya mengakses fitur yang diizinkan.                        | Login dengan kata sandi ter-hash; pemeriksaan peran pada setiap rute dan aksi.                                               |
| KNF02    | Integritas data   | Stok tidak pernah negatif dan tidak ada penjualan tanpa pengurangan stok.                                                | Penjualan, pengurangan stok, dan mutasi disimpan dalam satu transaksi basis data; kunci asing; validasi stok sebelum simpan. |
| KNF03    | Keterlacakan      | Setiap perubahan status dan stok dapat ditelusuri ke pengguna, waktu, dan sumbernya.                                     | Tabel log status transaksi dan mutasi stok yang mencatat pengguna dan waktu.                                                 |
| KNF04    | Kegunaan          | Kasir dapat menyelesaikan satu transaksi dengan langkah singkat; pesan galat jelas dan berbahasa Indonesia.              | Satu form penjualan, total otomatis, pesan galat menyebut penyebab dan bahan yang kurang.                                    |
| KNF05    | Kinerja           | Halaman daftar transaksi dan dashboard tampil dalam waktu wajar pada data simulasi 30 hari (target kurang dari 3 detik). | Dashboard menghitung langsung dari tabel transaksi tanpa tabel ringkasan; indeks pada kolom tanggal dan status.              |
| KNF06    | Kompatibilitas    | Dapat dibuka pada peramban modern di komputer atau tablet kasir.                                                         | Aplikasi web dengan antarmuka responsif.                                                                                     |
| KNF07    | Keterulangan data | Data simulasi dapat dibuat ulang dengan hasil identik.                                                                   | Skrip seeder dengan nilai acak tetap.                                                                                        |
| KNF08    | Pemeliharaan      | Skema basis data dan kode dapat dibangun ulang dari awal.                                                                | Migrasi dan seeder disimpan di repositori; struktur modul per sistem.                                                        |

## Pemetaan Integrasi

> Keempat sistem terhubung melalui delapan aliran data. Setiap aliran membawa satu kunci data yang sama sehingga tidak ada sistem yang berdiri sendiri (Tabel 14). Tabel basis data yang terlibat dirinci pada bagian F, dan padanan aliran pada DFD terdapat pada bagian C.4.
>
> **Tabel .** Aliran data antarsistem (F1 sampai F8)

| **Kode** | **Dari menuju**                    | **Data yang mengalir**                                    | **Kunci penghubung**                        | **Fungsi dalam alur**                                | **Tabel terlibat**                                                      |
|----------|------------------------------------|-----------------------------------------------------------|---------------------------------------------|------------------------------------------------------|-------------------------------------------------------------------------|
| F1       | KMS menuju TPS                     | Resep: bahan dan takaran per produk                       | ID produk, ID bahan                         | Menentukan pengurangan stok pada setiap penjualan    | resep_bahan                                                             |
| F2       | TPS menuju OAS                     | Transaksi penjualan                                       | Nomor transaksi                             | Menghasilkan nota dan order slip                     | transaksi\_​penjualan, detail\_​penjualan                                 |
| F3       | Di dalam TPS (stok)                | Penjualan, pembatalan, penerimaan barang                  | Nomor transaksi, ID bahan                   | Menjaga stok akurat dan meninggalkan jejak perubahan | mutasi_stok, bahan_baku                                                 |
| F4       | OAS menuju TPS                     | Dokumen pembelian yang disetujui lalu diterima            | Nomor dokumen pembelian                     | Menaikkan stok dan menyimpan harga beli              | dokumen\_​pembelian, detail\_​pembelian, mutasi_stok                      |
| F5       | TPS dan OAS menuju MIS             | Transaksi, stok, dokumen pembelian                        | Tanggal, ID produk, ID bahan, nomor dokumen | Menghitung lima indikator dashboard                  | transaksi\_​penjualan, detail\_​penjualan, bahan_baku, dokumen\_​pembelian |
| F6       | MIS menuju OAS lalu TPS            | Daftar stok menipis menjadi draf dokumen pembelian (opsi) | ID bahan                                    | Keputusan manajer menjadi tindakan                   | bahan_baku, dokumen\_​pembelian                                          |
| F7       | OAS menuju KMS                     | Catatan kendala pada laporan harian                       | Nomor laporan, ID artikel                   | Kendala menjadi panduan baru atau revisi SOP         | laporan\_​harian, kendala\_​harian, artikel\_​pengetahuan                  |
| F8       | KMS menuju pengguna di TPS dan MIS | Tautan resep, SOP, dan panduan                            | ID produk, ID artikel, jenis peringatan     | Pengetahuan tersedia saat dibutuhkan                 | artikel\_​pengetahuan                                                    |

> Hubungan antara masalah, kebutuhan, dan aliran data dirangkum pada Tabel 15. Setiap masalah M1 sampai M5 terjawab oleh sedikitnya satu kebutuhan pada tiap sistem yang bertanggung jawab atasnya.
>
> **Tabel .** Penelusuran masalah ke kebutuhan dan aliran data

| **Masalah**                                            | **Dijawab oleh kebutuhan** | **Aliran** | **Layar atau indikator**               |
|--------------------------------------------------------|----------------------------|------------|----------------------------------------|
| M1 Penjualan dan stok dicatat terpisah                 | TR1, TR4, DP4, LM4         | F1, F3, F5 | Form penjualan; indikator stok menipis |
| M2 Pembelian tanpa dokumen; harga beli tidak tersimpan | TR5, TR6, DP3, PN6, LM5    | F4, F6     | Indikator ringkasan pembelian          |
| M3 Resep dan SOP tersebar                              | PN1, PN2, PN3, PN4         | F1, F8     | Resep pada data master; tautan panduan |
| M4 Kendala harian tidak didokumentasikan               | DP5, PN5, LM6              | F7         | Laporan harian (rancangan)             |
| M5 Manajer tanpa ringkasan terkini                     | LM1 sampai LM7             | F5         | Dashboard MIS; daftar transaksi        |

# DIAGRAM ALIR DAN DFD PROSES UTAMA (MINGGU KE-13)

## Alur Proses Terintegrasi

> Alur terintegrasi menunjukkan bagaimana satu peristiwa di kedai berpindah dari sistem ke sistem sampai menjadi keputusan. Tabel 16 menelusuri satu contoh dengan data simulasi: penjualan siang hari yang menghabiskan susu, pembelian pengganti, dan keputusan manajer sesudahnya. Harga dan takaran berasal dari data master pada bagian H.
>
> **Tabel .** Contoh aliran data dari transaksi sampai keputusan (data simulasi)

| **No** | **Peristiwa dan perhitungan**                                                                                                                                                                                      | **Sistem**    | **Aliran** | **Kunci**                 |
|--------|--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|---------------|------------|---------------------------|
| 1      | Sabtu 10.00 sampai 14.00, kasir menjual 20 Es Kopi Susu dan 8 Cappuccino (total penjualan Rp632.000). Resep memakai 120 ml susu cair per Es Kopi Susu dan 150 ml per Cappuccino.                                   | TPS, KMS      | F1, F3     | ID produk, ID bahan       |
| 2      | Susu terpakai 20 × 120 + 8 × 150 = 3.600 ml. Stok susu turun dari 4.000 ml menjadi 400 ml, di bawah ambang minimum 2.500 ml.                                                                                       | TPS           | F3         | Nomor transaksi, ID bahan |
| 3      | Dashboard menampilkan susu cair pada daftar stok menipis, dengan tautan ke panduan "Penanganan stok menipis saat jam ramai".                                                                                       | MIS, KMS      | F5, F8     | ID bahan, ID artikel      |
| 4      | Staf gudang membuat dan mengajukan dokumen pembelian dari daftar stok menipis (pada opsi F6 isiannya terisi otomatis). Dokumen berisi 12.000 ml susu, perkiraan Rp18 per ml (Rp18.000 per liter), total Rp216.000. | MIS, OAS      | F6         | ID bahan                  |
| 5      | Manajer menyetujui dokumen. Barang tiba dan staf gudang mencatat penerimaan; stok susu menjadi 400 + 12.000 = 12.400 ml dan harga beli tersimpan.                                                                  | OAS, TPS      | F4, F3     | Nomor dokumen pembelian   |
| 6      | Kasir menulis di laporan harian bahwa susu hampir habis saat jam ramai dan menautkan panduan tadi.                                                                                                                 | OAS, KMS      | F7         | Nomor laporan, ID artikel |
| 7      | Manajer meninjau laporan, lalu memutuskan menaikkan ambang minimum susu menjadi 4.000 ml dan merevisi panduan. Ambang tersimpan pada data bahan (TPS); panduan diperbarui di KMS.                                  | OAS, TPS, KMS | \-         | ID bahan, ID artikel      |
| 8      | Pada hari berikutnya dashboard tidak lagi menampilkan susu sebagai stok menipis (12.400 ml di atas ambang 4.000 ml), dan ringkasan pembelian mencatat belanja Rp216.000.                                           | MIS           | F5         | Tanggal, nomor dokumen    |

> Tiga skenario uji integrasi diturunkan dari alur di atas dan dipakai kembali pada simulasi di bagian G (Tabel 17). Bila salah satu sistem dihapus dari DFD level 0 (bagian C.3.a), sedikitnya satu skenario kehilangan alurnya; itulah bukti bahwa tidak ada sistem yang berdiri sendiri.
>
> **Tabel .** Skenario uji integrasi

| **Kode** | **Skenario**                        | **Sistem**                 | **Cakupan**                                                                                  | **Hasil yang harus terlihat**                                                                                                 |
|----------|-------------------------------------|----------------------------|----------------------------------------------------------------------------------------------|-------------------------------------------------------------------------------------------------------------------------------|
| SK-1     | Penjualan sampai stok dan dashboard | TPS, KMS (resep), OAS, MIS | Aplikasi: penjualan, stok, riwayat transaksi. Tahap 2: nota, order slip, dashboard.          | Stok turun sesuai resep; transaksi bernomor; nota dan order slip bernomor sama; pendapatan hari ini pada dashboard bertambah. |
| SK-2     | Stok menipis sampai stok naik       | MIS, OAS, TPS              | Aplikasi: dokumen pembelian, persetujuan, penerimaan. Opsi: draf otomatis dari stok menipis. | Status dokumen berubah sampai Diterima; stok naik; harga beli tersimpan.                                                      |
| SK-3     | Kendala sampai pengetahuan          | OAS, KMS, TPS              | Rancangan: ditunjukkan pada DFD dan narasi.                                                  | Catatan kendala menaut ke panduan; manajer menandai Ditinjau; ambang atau panduan berubah.                                    |

## Flowchart Proses Utama

> Proses P1 (penjualan) dan P2 (pembelian) digambarkan sebagai diagram alir karena keduanya menjadi inti implementasi TPS. Simbol yang dipakai tampak pada Gambar 2.
>
> **Gambar .** Simbol diagram alir
>
> <img src="media/42d5f76226336d0b69eb415fa38997676345c36f.png" title="Simbol diagram alir" style="width:5.65625in;height:1.53125in" alt="Legenda simbol diagram alir: terminator, proses, keputusan, input atau output, dokumen, dan panah alur." />

### Flowchart P1 Penjualan dan Pelayanan Pesanan

> **Gambar .** Flowchart P1 penjualan dan pelayanan pesanan
>
> <img src="media/9145038a1fdfa0abb70f1f353fa8b6f3856b18cc.png" title="Flowchart P1 penjualan dan pelayanan pesanan" style="width:8.9in;height:4.20686in" alt="Diagram alir P1: kasir menginput pesanan, sistem memvalidasi data dan stok, menyimpan transaksi, mencetak nota dan order slip, lalu pesanan diselesaikan dapur atau dibatalkan dengan alasan." />
>
> Gambar 3 dimulai ketika kasir menerima pesanan. Titik kendalinya ada pada dua keputusan. Keputusan pertama memeriksa kelengkapan data dan kecukupan stok bahan menurut resep; bila tidak terpenuhi, sistem menampilkan pesan galat dan tidak menyimpan apa pun. Keputusan kedua menentukan apakah pesanan dibatalkan sebelum selesai; pembatalan mewajibkan alasan dan mengembalikan stok.
>
> Aturan yang berlaku pada alur P1:

- Transaksi, rincian item, pengurangan stok, dan mutasi stok disimpan dalam satu transaksi basis data; bila salah satu gagal, seluruhnya dibatalkan.

- Total tidak diketik oleh kasir; sistem menghitungnya dari harga satuan dikali jumlah.

- Pesanan berstatus Diproses dapat diubah menjadi Selesai atau Dibatalkan. Kedua status tersebut bersifat final.

- Hanya metode bayar dan catatan yang dapat diubah selama status Diproses; perubahan item dilakukan dengan membatalkan transaksi lalu menginput ulang.

### Flowchart P2 Pembelian dan Penerimaan Bahan Baku

> **Gambar .** Flowchart P2 pembelian dan penerimaan bahan baku
>
> <img src="media/9f055bcb992d4b12689ebd1e29fc4802c35b8b33.png" title="Flowchart P2 pembelian dan penerimaan bahan baku" style="width:8.9in;height:5.38729in" alt="Diagram alir P2: staf gudang membuat dokumen pembelian, manajer menyetujui atau menolak, barang diterima, stok dan harga beli diperbarui." />
>
> Gambar 4 dimulai dari pemeriksaan stok oleh staf gudang. Dokumen pembelian melewati persetujuan manajer; hanya dokumen yang disetujui yang dapat diterima, dan stok baru bertambah ketika barang diterima, bukan ketika dokumen disetujui.

## Data Flow Diagram

> Data Flow Diagram (DFD) menggambarkan aliran data antarproses tanpa menyebut urutan waktu. Notasi yang dipakai adalah notasi Yourdon/DeMarco: persegi untuk entitas eksternal, lingkaran untuk proses, dua garis sejajar untuk penyimpanan data, dan panah berlabel untuk aliran data.

### DFD Level 0 (Diagram Konteks)

> Diagram konteks (Gambar 5) memandang seluruh sistem sebagai satu proses dan menunjukkan tujuh entitas eksternal yang bertukar data dengannya (Tabel 18).
>
> **Gambar .** DFD level 0 (diagram konteks) Kedai Rasa Kita
>
> <img src="media/bdfd3b2e4d4ffd65ae400b46831a8b2986b7f65b.png" title="DFD level 0 (diagram konteks) Kedai Rasa Kita" style="width:8.9in;height:3.41143in" alt="Diagram konteks: proses 0 Sistem Informasi Manajemen Terintegrasi dengan tujuh entitas eksternal dan aliran datanya." />
>
> **Tabel .** Entitas eksternal

| **Kode** | **Entitas**               | **Peran terhadap sistem**                                                                          |
|----------|---------------------------|----------------------------------------------------------------------------------------------------|
| E1       | Pelanggan                 | Memesan dan membayar di kasir; menerima nota.                                                      |
| E2       | Kasir                     | Menginput penjualan, pembaruan, pembatalan, dan laporan harian.                                    |
| E3       | Staf Dapur/Barista        | Menerima order slip dan resep; memperbarui status pesanan.                                         |
| E4       | Staf Gudang dan Pembelian | Mengelola bahan dan pemasok; membuat dokumen pembelian dan mencatat penerimaan.                    |
| E5       | Manajer/Pemilik           | Menyetujui pembelian, meninjau laporan, membaca dashboard, mengatur harga, ambang stok, dan resep. |
| E6       | Admin Sistem              | Mengelola pengguna, data master, dan artikel pengetahuan.                                          |
| E7       | Pemasok                   | Menerima dokumen pembelian yang disetujui dan mengirim faktur dengan harga aktual.                 |

> Aliran data pada diagram konteks dirinci pada Tabel 19.
>
> **Tabel .** Aliran data pada DFD level 0

| **Dari**                  | **Ke**                    | **Data yang mengalir**                                                  |
|---------------------------|---------------------------|-------------------------------------------------------------------------|
| Pelanggan                 | Sistem                    | Pesanan dan pembayaran                                                  |
| Sistem                    | Pelanggan                 | Nota                                                                    |
| Kasir                     | Sistem                    | Data penjualan, pembaruan, pembatalan, laporan harian                   |
| Sistem                    | Kasir                     | Konfirmasi, riwayat transaksi, ringkasan laporan, SOP                   |
| Staf Dapur/Barista        | Sistem                    | Status pesanan                                                          |
| Sistem                    | Staf Dapur/Barista        | Order slip, resep, SOP                                                  |
| Admin Sistem              | Sistem                    | Data pengguna, data master, artikel pengetahuan                         |
| Sistem                    | Admin Sistem              | Konfirmasi dan hak akses                                                |
| Staf Gudang dan Pembelian | Sistem                    | Data bahan dan pemasok, dokumen pembelian, penerimaan barang            |
| Sistem                    | Staf Gudang dan Pembelian | Status dokumen pembelian, daftar stok menipis                           |
| Sistem                    | Pemasok                   | Dokumen pembelian disetujui                                             |
| Pemasok                   | Sistem                    | Faktur dan harga aktual                                                 |
| Manajer/Pemilik           | Sistem                    | Keputusan persetujuan, tinjauan laporan, harga, ambang stok, resep, SOP |
| Sistem                    | Manajer/Pemilik           | Dashboard, laporan harian, dokumen pembelian                            |

### DFD Level 1

> DFD level 1 memecah proses 0 menjadi enam proses (1.0 sampai 6.0) yang berbagi tujuh penyimpanan data (D1 sampai D7). Proses DFD tidak identik dengan proses bisnis P1 sampai P6: pengendalian persediaan (P3) tersebar pada proses 1.0, 2.0, dan 5.0 karena stok berubah di ketiganya. Tabel 20 memetakan keduanya. Keenam proses digambar dalam satu diagram (Gambar 6). Entitas eksternal yang bertanda bintang (\*) digambar lebih dari sekali agar garis aliran tidak saling bersilangan; entitas tersebut tetap entitas yang sama. Penyimpanan data dirinci pada Tabel 21, dan nomor seluruh aliran dirinci pada Tabel 22. Dua aliran antarproses tampak langsung pada diagram: aliran 27 (daftar stok menipis dari proses 5.0 menuju pembelian) dan aliran 26 (kendala berulang dari proses 3.0 menuju pengetahuan).
>
> **Gambar .** DFD level 1 Kedai Rasa Kita
>
> <img src="media/252eed97cbdc19292d373504ffec214a1e2e9182.png" title="DFD level 1 Kedai Rasa Kita" style="width:4.859in;height:8.6in" alt="DFD level 1: enam proses (1.0 sampai 6.0), tujuh penyimpanan data (D1 sampai D7), entitas eksternal, dan 42 aliran data bernomor." />
>
> **Tabel .** Padanan proses DFD level 1 dengan proses bisnis

| **Proses** | **Nama proses**                       | **Sistem** | **Proses bisnis** | **Fungsi**                                                                                             |
|------------|---------------------------------------|------------|-------------------|--------------------------------------------------------------------------------------------------------|
| 1.0        | Kelola Transaksi Penjualan            | TPS        | P1, P3            | Menerima penjualan, pembaruan status, dan pembatalan; mengurangi dan mengembalikan stok menurut resep. |
| 2.0        | Kelola Pembelian dan Penerimaan Bahan | TPS, OAS   | P2, P3            | Membuat, menyetujui, dan menerima dokumen pembelian; menambah stok dan menyimpan harga beli.           |
| 3.0        | Kelola Dokumen dan Laporan Harian     | OAS        | P1, P4            | Menghasilkan nota dan order slip; menyusun dan meninjau laporan harian beserta kendala.                |
| 4.0        | Kelola Pengetahuan Operasional        | KMS        | P5                | Menyimpan dan menyajikan resep, SOP, dan panduan; menerima kendala berulang dari laporan harian.       |
| 5.0        | Sajikan Informasi Manajerial          | MIS        | P6, P3            | Menghitung indikator dari data transaksi, stok, dan pembelian; menyajikan daftar stok menipis.         |
| 6.0        | Kelola Data Master dan Pengguna       | TPS        | TR7               | Memelihara produk, bahan, pemasok, resep, pengguna, dan hak akses.                                     |

> **Tabel .** Penyimpanan data pada DFD level 1

| **Kode** | **Penyimpanan data** | **Isi**                                                                          | **Tabel basis data**                                            |
|----------|----------------------|----------------------------------------------------------------------------------|-----------------------------------------------------------------|
| D1       | Pengguna             | Akun, peran, dan status aktif pengguna.                                          | pengguna                                                        |
| D2       | Data Master          | Kategori, produk, harga, bahan baku beserta stok dan ambang, pemasok, dan resep. | kategori\_​produk, produk, bahan_baku, pemasok, resep_bahan      |
| D3       | Transaksi Penjualan  | Transaksi, rincian item, dan log perubahan status.                               | transaksi\_​penjualan, detail\_​penjualan, log\_​status\_​transaksi |
| D4       | Mutasi Stok          | Riwayat setiap perubahan stok bahan.                                             | mutasi_stok                                                     |
| D5       | Dokumen Pembelian    | Dokumen pembelian beserta rincian dan status persetujuan.                        | dokumen\_​pembelian, detail\_​pembelian                           |
| D6       | Laporan Harian       | Laporan penutupan harian dan catatan kendala.                                    | laporan\_​harian, kendala_harian                                 |
| D7       | Artikel Pengetahuan  | Resep (langkah), SOP pelayanan, SOP pengolahan, dan panduan masalah.             | artikel\_​pengetahuan                                            |

> Tabel 22 memuat seluruh 42 aliran data pada DFD level 1. Aliran dua arah ke penyimpanan data (baca dan tulis) digambar sebagai dua panah berakhiran a dan b, misalnya 29a (simpan transaksi) dan 29b (baca transaksi), tetapi pada tabel dicatat sebagai satu aliran.
>
> **Tabel .** Aliran data pada DFD level 1

| **No** | **Dari**                                  | **Ke**                                    | **Data yang mengalir**                              |
|--------|-------------------------------------------|-------------------------------------------|-----------------------------------------------------|
| 1      | Pelanggan                                 | 1.0 Kelola Transaksi Penjualan            | Pesanan dan pembayaran                              |
| 2      | Kasir                                     | 1.0 Kelola Transaksi Penjualan            | Data penjualan, pembaruan, pembatalan               |
| 3      | 1.0 Kelola Transaksi Penjualan            | Kasir                                     | Konfirmasi dan riwayat transaksi                    |
| 4      | Staf Dapur/ Barista                       | 1.0 Kelola Transaksi Penjualan            | Status pesanan                                      |
| 5      | Staf Gudang dan Pembelian                 | 2.0 Kelola Pembelian dan Penerimaan Bahan | Dokumen pembelian dan penerimaan barang             |
| 6      | 2.0 Kelola Pembelian dan Penerimaan Bahan | Staf Gudang dan Pembelian                 | Status dokumen dan daftar stok menipis              |
| 7      | Manajer/ Pemilik                          | 2.0 Kelola Pembelian dan Penerimaan Bahan | Keputusan persetujuan                               |
| 8      | 2.0 Kelola Pembelian dan Penerimaan Bahan | Manajer/ Pemilik                          | Dokumen yang menunggu persetujuan                   |
| 9      | 2.0 Kelola Pembelian dan Penerimaan Bahan | Pemasok                                   | Dokumen pembelian disetujui                         |
| 10     | Pemasok                                   | 2.0 Kelola Pembelian dan Penerimaan Bahan | Faktur dan harga aktual                             |
| 11     | 3.0 Kelola Dokumen dan Laporan Harian     | Pelanggan                                 | Nota                                                |
| 12     | 3.0 Kelola Dokumen dan Laporan Harian     | Staf Dapur/ Barista                       | Order slip                                          |
| 13     | Kasir                                     | 3.0 Kelola Dokumen dan Laporan Harian     | Laporan harian dan catatan kendala                  |
| 14     | 3.0 Kelola Dokumen dan Laporan Harian     | Kasir                                     | Ringkasan laporan harian                            |
| 15     | Manajer/ Pemilik                          | 3.0 Kelola Dokumen dan Laporan Harian     | Tinjauan dan tindak lanjut laporan                  |
| 16     | 3.0 Kelola Dokumen dan Laporan Harian     | Manajer/ Pemilik                          | Laporan harian                                      |
| 17     | Manajer/ Pemilik                          | 4.0 Kelola Pengetahuan Operasional        | SOP dan panduan                                     |
| 18     | Admin Sistem                              | 4.0 Kelola Pengetahuan Operasional        | Artikel pengetahuan                                 |
| 19     | 4.0 Kelola Pengetahuan Operasional        | Staf Dapur/ Barista                       | Resep dan SOP                                       |
| 20     | 4.0 Kelola Pengetahuan Operasional        | Kasir                                     | SOP dan panduan                                     |
| 21     | 5.0 Sajikan Informasi Manajerial          | Manajer/ Pemilik                          | Dashboard indikator manajerial                      |
| 22     | Admin Sistem                              | 6.0 Kelola Data Master dan Pengguna       | Data pengguna dan data master                       |
| 23     | Manajer/ Pemilik                          | 6.0 Kelola Data Master dan Pengguna       | Harga, ambang stok, dan resep                       |
| 24     | Staf Gudang dan Pembelian                 | 6.0 Kelola Data Master dan Pengguna       | Data bahan dan pemasok                              |
| 25     | 6.0 Kelola Data Master dan Pengguna       | Admin Sistem                              | Konfirmasi dan hak akses                            |
| 26     | 3.0 Kelola Dokumen dan Laporan Harian     | 4.0 Kelola Pengetahuan Operasional        | Kendala berulang (F7)                               |
| 27     | 5.0 Sajikan Informasi Manajerial          | 2.0 Kelola Pembelian dan Penerimaan Bahan | Daftar stok menipis (F6, opsional)                  |
| 28     | 1.0 Kelola Transaksi Penjualan            | D2 Data Master (dua arah)                 | Baca produk, harga, resep; ubah stok bahan (F1, F3) |
| 29     | 1.0 Kelola Transaksi Penjualan            | D3 Transaksi Penjualan (dua arah)         | Simpan dan baca transaksi, rincian, log status      |
| 30     | 1.0 Kelola Transaksi Penjualan            | D4 Mutasi Stok                            | Catat mutasi stok penjualan dan pembatalan (F3)     |
| 31     | 2.0 Kelola Pembelian dan Penerimaan Bahan | D5 Dokumen Pembelian (dua arah)           | Simpan dan baca dokumen pembelian                   |
| 32     | 2.0 Kelola Pembelian dan Penerimaan Bahan | D2 Data Master (dua arah)                 | Baca bahan dan pemasok; tambah stok (F4)            |
| 33     | 2.0 Kelola Pembelian dan Penerimaan Bahan | D4 Mutasi Stok                            | Catat mutasi stok penerimaan (F3)                   |
| 34     | D3 Transaksi Penjualan                    | 3.0 Kelola Dokumen dan Laporan Harian     | Data transaksi untuk nota dan order slip (F2)       |
| 35     | 3.0 Kelola Dokumen dan Laporan Harian     | D6 Laporan Harian (dua arah)              | Simpan dan baca laporan harian dan kendala          |
| 36     | D5 Dokumen Pembelian                      | 3.0 Kelola Dokumen dan Laporan Harian     | Pembelian diterima untuk ringkasan harian           |
| 37     | 4.0 Kelola Pengetahuan Operasional        | D7 Artikel Pengetahuan (dua arah)         | Simpan dan baca artikel pengetahuan                 |
| 38     | D3 Transaksi Penjualan                    | 5.0 Sajikan Informasi Manajerial          | Data penjualan (F5)                                 |
| 39     | D2 Data Master                            | 5.0 Sajikan Informasi Manajerial          | Data stok dan ambang minimum (F5)                   |
| 40     | D5 Dokumen Pembelian                      | 5.0 Sajikan Informasi Manajerial          | Data pembelian (F5)                                 |
| 41     | 6.0 Kelola Data Master dan Pengguna       | D1 Pengguna (dua arah)                    | Simpan dan baca pengguna dan peran                  |
| 42     | 6.0 Kelola Data Master dan Pengguna       | D2 Data Master (dua arah)                 | Simpan dan baca data master                         |

## Alur Data Antar Sistem

> Delapan aliran integrasi F1 sampai F8 (bagian B.9) tampak pada DFD level 1 sebagai kombinasi beberapa aliran. Tabel 23 menunjukkan padanannya sehingga setiap aliran integrasi dapat ditelusuri pada diagram.
>
> **Tabel .** Padanan aliran integrasi dengan DFD level 1

| **Kode** | **Dari menuju**         | **Aliran DFD level 1 (nomor)** | **Penjelasan**                                                                                                 |
|----------|-------------------------|--------------------------------|----------------------------------------------------------------------------------------------------------------|
| F1       | KMS menuju TPS          | 23, 42, 28                     | Resep dipelihara pada proses 6.0, tersimpan di D2, lalu dibaca proses 1.0 untuk menghitung pengurangan stok.   |
| F2       | TPS menuju OAS          | 29, 34, 11, 12                 | Transaksi di D3 dibaca proses 3.0 untuk menghasilkan nota (ke pelanggan) dan order slip (ke dapur).            |
| F3       | Di dalam TPS            | 28, 30, 32, 33                 | Penjualan, pembatalan, dan penerimaan mengubah stok bahan di D2 dan meninggalkan jejak pada D4.                |
| F4       | OAS menuju TPS          | 31, 32, 33, 10                 | Dokumen pembelian di D5 yang diterima menaikkan stok di D2, mencatat mutasi di D4, dan menyimpan harga aktual. |
| F5       | TPS dan OAS menuju MIS  | 38, 39, 40, 21                 | Proses 5.0 membaca D3, D2, dan D5, lalu menyajikan dashboard kepada manajer.                                   |
| F6       | MIS menuju OAS lalu TPS | 27, 6                          | Daftar stok menipis dikirim ke proses 2.0 sebagai isian awal dokumen pembelian (opsi).                         |
| F7       | OAS menuju KMS          | 35, 26, 37                     | Kendala pada laporan harian (D6) yang berulang dikirim ke proses 4.0 dan disimpan sebagai artikel (D7).        |
| F8       | KMS menuju pengguna     | 19, 20, 17, 18                 | Resep, SOP, dan panduan dari proses 4.0 disajikan kepada dapur dan kasir; manajer dan admin yang menulisnya.   |

> Seluruh aliran memakai kunci yang sama pada basis data. Contohnya, F2 memakai nomor transaksi sehingga nota, order slip, dan riwayat transaksi menunjuk satu baris yang sama; F4 memakai nomor dokumen pembelian sehingga mutasi stok penerimaan dapat ditelusuri ke dokumennya. Konsekuensi rancangan ini diuraikan pada bagian F.

# DESKRIPSI PERAN PENGGUNA (MINGGU KE-13)

> Sistem memiliki lima peran pengguna. Peran yang lazim disebut dalam perkuliahan (operator, staf, manajer, administrator) terpetakan ke kelima peran tersebut (Tabel 24).
>
> **Tabel .** Peran pengguna sistem

| **Peran**                     | **Jenis peran**           | **Tugas utama di sistem**                                                                                  |
|-------------------------------|---------------------------|------------------------------------------------------------------------------------------------------------|
| **Kasir**                     | Operator                  | Input penjualan, cetak nota, batalkan transaksi, buat laporan harian.                                      |
| **Staf Dapur/Barista**        | Operator (akses terbatas) | Melihat order slip, mengubah status pesanan, membaca resep dan SOP.                                        |
| **Staf Gudang dan Pembelian** | Staf                      | Mengelola bahan dan pemasok, membuat dokumen pembelian, mencatat penerimaan barang.                        |
| **Manajer/Pemilik**           | Manajer                   | Menyetujui pembelian, meninjau laporan harian, membaca dashboard, mengelola harga, resep, dan ambang stok. |
| **Admin Sistem**              | Administrator             | Mengelola pengguna, peran, data master, dan konten KMS.                                                    |

> Pembagian hak akses pada Tabel 25 dirancang agar data berpindah antarperan: kasir menghasilkan transaksi yang dipakai dapur, staf gudang mengajukan pembelian yang disetujui manajer, dan manajer membaca hasil semuanya pada dashboard. Keterangan: T = tulis (buat atau ubah), B = baca, S = setujui atau tinjau, tanda hubung = tidak ada akses.
>
> **Tabel .** Matriks hak akses pengguna

| **Fitur**                          | **Admin** | **Manajer** | **Kasir** | **Staf Gudang** | **Staf Dapur** |
|------------------------------------|-----------|-------------|-----------|-----------------|----------------|
| Kelola pengguna dan peran          | T         | \-          | \-        | \-              | \-             |
| Master produk, kategori, dan harga | T         | T           | B         | B               | B              |
| Master bahan baku dan ambang stok  | T         | T           | \-        | T               | B              |
| Master pemasok                     | T         | B           | \-        | T               | \-             |
| Resep                              | T         | T           | B         | B               | B              |
| Input penjualan                    | \-        | B           | T         | \-              | \-             |
| Ubah status pesanan                | \-        | \-          | T         | \-              | T              |
| Batalkan transaksi (alasan wajib)  | \-        | T           | T         | \-              | \-             |
| Riwayat transaksi                  | B         | B           | B         | \-              | \-             |
| Nota dan order slip                | \-        | B           | T         | \-              | B              |
| Dokumen pembelian: buat dan ubah   | \-        | B           | \-        | T               | \-             |
| Dokumen pembelian: persetujuan     | \-        | S           | \-        | \-              | \-             |
| Penerimaan barang                  | \-        | B           | \-        | T               | \-             |
| Stok dan riwayat perubahan stok    | B         | B           | B         | B               | \-             |
| Laporan harian: buat dan kirim     | \-        | B           | T         | \-              | \-             |
| Laporan harian: tinjau             | \-        | S           | \-        | \-              | \-             |
| KMS: baca                          | B         | B           | B         | B               | B              |
| KMS: kelola SOP dan panduan        | T         | T           | \-        | \-              | \-             |
| Dashboard MIS                      | B         | B           | \-        | \-              | \-             |

> *Pada aplikasi yang dibangun, hak akses ditegakkan untuk fitur TPS (data master, penjualan, pembelian, stok, dan riwayat). Baris OAS, KMS, dan dashboard MIS berlaku pada rancangan dan ikut ditegakkan bila fiturnya dikerjakan.*

# DESAIN AWAL TAMPILAN INPUT TPS DAN DASHBOARD MIS (MINGGU KE-14)

> Antarmuka dirancang dari tiga hal yang ditetapkan pada bagian lain dokumen ini: kebutuhan fungsional (bagian B.7), proses pada DFD (bagian C.3), dan atribut pada kamus data (bagian F.2). Setiap elemen layar diberi nomor penanda yang menunjuk ke tabel penjelasnya, dan setiap tabel menyebut tabel basis data serta kebutuhan yang dilayaninya.
>
> Gambar pada bagian ini adalah **sketsa tata letak (wireframe)** yang dibuat kelompok untuk menetapkan isi dan susunan layar. Desain Figma yang sudah jadi, dengan warna, huruf, dan komponen final, dibuat mengikuti sketsa ini dan disajikan pada bagian E.4. Teks dalam tanda kurung siku, seperti \[nama produk\], menunjukkan isi yang berasal dari data dan belum diisi nilai.

## Antarmuka Input dan Pembaruan Transaksi TPS

> Kasir memakai tiga layar TPS: form input penjualan, daftar transaksi, serta detail transaksi untuk pembaruan. Pada ketiganya menu samping hanya memuat fitur yang diizinkan bagi peran yang masuk (bagian D).

### Form Input Penjualan

> Form pada Gambar 7 adalah layar utama kasir. Pesanan disusun pada satu halaman: kasir memilih jenis layanan dan metode bayar, menambahkan produk dari daftar di kiri, dan memeriksa rincian pesanan di kanan sebelum menyimpan. Tabel 26 menjelaskan setiap elemen bernomor.
>
> **Gambar .** Sketsa tata letak form input penjualan
>
> <img src="media/1a88af8d3b7d93154202a7e7afeb37759f14d438.png" title="Sketsa tata letak form input penjualan" style="width:5.41667in;height:3.90625in" alt="Sketsa form input penjualan dengan pilihan jenis layanan, metode bayar, daftar produk, rincian pesanan, total otomatis, tombol simpan, dan area pesan galat; elemen diberi nomor 1 sampai 10." />
>
> **Tabel .** Elemen form input penjualan

| **No** | **Elemen**                        | **Fungsi dan aturan**                                                                                                                                                                      | **Data (tabel.kolom)**                                       | **Kebutuhan** |
|--------|-----------------------------------|--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|--------------------------------------------------------------|---------------|
| 1      | Identitas pengguna dan Keluar     | Menampilkan peran dan nama pengguna yang sedang masuk; Keluar mengakhiri sesi.                                                                                                             | pengguna.nama, pengguna.peran                                | KF01          |
| 2      | Judul halaman dan menu samping    | Menu hanya memuat fitur yang diizinkan bagi peran kasir.                                                                                                                                   | pengguna.peran                                               | KF02          |
| 3      | Jenis layanan                     | Pilihan Makan di tempat atau Bawa pulang. Wajib dipilih.                                                                                                                                   | transaksi\_​penjualan.​jenis\_​layanan                          | KF07          |
| 4      | Metode bayar                      | Pilihan Tunai, QRIS, atau Transfer. Wajib dipilih; hanya dicatat sebagai metode.                                                                                                           | transaksi\_​penjualan.​metode\_​bayar                           | KF07          |
| 5      | Kolom cari produk                 | Menyaring daftar produk menurut nama atau kategori.                                                                                                                                        | produk.​nama\_​produk, kategori\_​produk.​nama\_​kategori         | KF07          |
| 6      | Daftar produk                     | Setiap kartu menampilkan nama, harga, dan keterangan stok (tersedia, hampir habis, habis) yang dihitung dari stok bahan menurut resep; tombol Tambah memasukkan produk ke rincian pesanan. | produk.​harga\_​jual, resep_bahan, bahan\_​baku.​stok\_​saat\_​ini | KF07, KF09    |
| 7      | Rincian pesanan                   | Daftar item dengan pengubah jumlah dan tombol hapus. Jumlah berupa bilangan bulat minimal 1.                                                                                               | detail\_​penjualan.​jumlah                                     | KF07          |
| 8      | Total                             | Hanya tampil, tidak dapat diketik. Dihitung dari jumlah dikali harga satuan seluruh item; pada penyimpanan, harga satuan diambil dari data master.                                         | produk.​harga\_​jual                                           | KF08          |
| 9      | Tombol Batal dan Simpan Transaksi | Batal mengosongkan form. Simpan menjalankan validasi, lalu menyimpan transaksi dengan status Diproses dan nomor otomatis.                                                                  | transaksi\_​penjualan                                         | KF10, KF11    |
| 10     | Area pesan galat                  | Muncul bila validasi gagal dan menyebut penyebabnya, misalnya bahan yang kurang dan jumlahnya. Tidak ada data yang tersimpan saat galat.                                                   | bahan\_​baku.​stok\_​saat\_​ini                                  | KF09          |

> *Kolom catatan pesanan (opsional) berada di bawah total dan disimpan pada transaksi_penjualan.catatan.*
>
> Validasi dijalankan oleh sistem pada saat Simpan dan bukan hanya oleh tampilan:

- Pesanan memuat sedikitnya satu item dengan jumlah bilangan bulat minimal 1.

- Jenis layanan dan metode bayar telah dipilih.

- Kebutuhan bahan dihitung dari **seluruh** item sekaligus. Dua produk yang memakai bahan yang sama (misalnya susu) dijumlahkan sebelum dibandingkan dengan stok.

- Bila ada bahan yang kurang, seluruh transaksi ditolak; sistem tidak menjual sebagian pesanan.

- Kasir pencatat diambil dari pengguna yang masuk, bukan dari isian form.

### Daftar Transaksi

> Daftar pada Gambar 8 memberi kasir akses cepat ke transaksi yang sudah dibuat. Kasir hanya melihat transaksi yang ia catat, sedangkan manajer dan admin melihat seluruhnya. Tabel 27 menjelaskan elemennya.
>
> **Gambar .** Sketsa tata letak daftar transaksi
>
> <img src="media/05f3672ea934d28fe2296b90bddd54f1717fdb9a.png" title="Sketsa tata letak daftar transaksi" style="width:5.41667in;height:3.375in" alt="Sketsa daftar transaksi dengan filter tanggal, status, kasir, dan nomor, tabel transaksi dengan lencana status, tautan Detail, dan penomoran halaman; elemen diberi nomor 1 sampai 7." />
>
> **Tabel .** Elemen daftar transaksi

| **No** | **Elemen**                    | **Fungsi dan aturan**                                                                                       | **Data (tabel.kolom)**                                                    | **Kebutuhan** |
|--------|-------------------------------|-------------------------------------------------------------------------------------------------------------|---------------------------------------------------------------------------|---------------|
| 1      | Identitas pengguna dan Keluar | Sama dengan form input penjualan.                                                                           | pengguna                                                                  | KF01          |
| 2      | Filter                        | Menyaring menurut rentang tanggal, status, kasir, dan nomor transaksi; tombol Terapkan memuat ulang daftar. | transaksi\_​penjualan.​waktu\_​transaksi, status, id_kasir, nomor\_​transaksi | KF12          |
| 3      | Tabel transaksi               | Satu baris per transaksi: nomor, waktu, kasir, layanan, total, status, dan aksi. Urutan terbaru di atas.    | transaksi\_​penjualan, detail\_​penjualan, pengguna                         | KF12          |
| 4      | Lencana status                | Menampilkan Diproses, Selesai, atau Dibatalkan.                                                             | transaksi\_​penjualan.​status                                               | KF12, KF13    |
| 5      | Tautan Detail                 | Membuka layar detail transaksi.                                                                             | transaksi\_​penjualan.​id\_​transaksi                                        | KF13          |
| 6      | Tombol Transaksi Baru         | Membuka form input penjualan.                                                                               | \-                                                                        | KF07          |
| 7      | Penomoran halaman             | Menampilkan jumlah data dan berpindah halaman.                                                              | \-                                                                        | KF12          |

> *Total pada tabel dihitung dari rincian item, bukan dibaca dari kolom tersimpan.*

### Detail Transaksi

> Layar detail pada Gambar 9 memperlihatkan satu transaksi secara utuh: informasi umum, rincian item, total, dan riwayat perubahan status. Tombol pembaruan berada pada layar yang sama dan dijelaskan pada bagian E.1.d. Elemen 1 sampai 5 dijelaskan pada Tabel 28.
>
> **Gambar .** Sketsa tata letak detail transaksi dan pembaruan
>
> <img src="media/1943c97e023b4718577be2a29d91a4afdcd314b0.png" title="Sketsa tata letak detail transaksi dan pembaruan" style="width:5.41667in;height:4.20833in" alt="Sketsa detail transaksi dengan lencana status, informasi transaksi, rincian item, total, riwayat status, tombol pembaruan, dan jendela konfirmasi pembatalan; elemen diberi nomor 1 sampai 9." />
>
> **Tabel .** Elemen detail transaksi (elemen 1 sampai 5)

| **No** | **Elemen**          | **Fungsi dan aturan**                                                                                                              | **Data (tabel.kolom)**                 | **Kebutuhan** |
|--------|---------------------|------------------------------------------------------------------------------------------------------------------------------------|----------------------------------------|---------------|
| 1      | Lencana status      | Status terkini transaksi; menentukan tombol yang tampil.                                                                           | transaksi\_​penjualan.​status            | KF13          |
| 2      | Informasi transaksi | Waktu, kasir, jenis layanan, dan metode bayar.                                                                                     | transaksi\_​penjualan, pengguna         | KF13          |
| 3      | Rincian item        | Produk, jumlah, harga satuan saat transaksi, dan subtotal. Harga satuan tidak berubah walau harga di data master berubah kemudian. | detail\_​penjualan, produk.​nama\_​produk | KF13          |
| 4      | Total               | Jumlah subtotal seluruh item.                                                                                                      | detail\_​penjualan                      | KF08, KF13    |
| 5      | Riwayat status      | Garis waktu perubahan status beserta pengguna, waktu, dan alasan pembatalan bila ada.                                              | log\_​status\_​transaksi                 | KF13, KNF03   |

### Pembaruan Transaksi

> Pembaruan dibatasi oleh status transaksi agar data yang sudah final tidak berubah diam-diam. Tabel 29 merangkum aksi yang tersedia pada setiap status; tombolnya adalah elemen 6 sampai 9 pada Gambar 9.
>
> **Tabel .** Aturan pembaruan transaksi menurut status

| **Status** | **Aksi (elemen)**                 | **Peran**         | **Akibat pada status**                                               | **Akibat pada stok**                                      | **Kebutuhan** |
|------------|-----------------------------------|-------------------|----------------------------------------------------------------------|-----------------------------------------------------------|---------------|
| Diproses   | Ubah metode bayar dan catatan (6) | Kasir             | Tetap Diproses                                                       | Tidak berubah                                             | KF15          |
| Diproses   | Tandai Selesai (7)                | Kasir, Staf Dapur | Menjadi Selesai; tercatat pada log status                            | Tidak berubah                                             | KF14          |
| Diproses   | Batalkan Transaksi (8 dan 9)      | Kasir, Manajer    | Menjadi Dibatalkan; alasan wajib diisi dan tersimpan pada log status | Stok bahan dikembalikan; mutasi jenis pembatalan tercatat | KF16          |
| Selesai    | Tidak ada                         | \-                | Final                                                                | Tidak berubah                                             | KF14          |
| Dibatalkan | Tidak ada                         | \-                | Final                                                                | Sudah dikembalikan                                        | KF16          |

> *Perubahan item pesanan tidak disediakan. Bila pesanan keliru, kasir membatalkan transaksi dengan alasan lalu menginput ulang; cara ini menjaga agar riwayat stok tetap bersih dan mudah ditelusuri.*
>
> **Tabel .** Elemen pembaruan pada detail transaksi (elemen 6 sampai 9)

| **No** | **Elemen**                    | **Fungsi dan aturan**                                                                                                                                                           | **Data (tabel.kolom)**                                                      |
|--------|-------------------------------|---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|-----------------------------------------------------------------------------|
| 6      | Tombol Ubah bayar dan catatan | Membuka isian untuk mengganti metode bayar dan catatan. Hanya tampil pada status Diproses.                                                                                      | transaksi\_​penjualan.​metode\_​bayar, catatan                                 |
| 7      | Tombol Tandai Selesai         | Mengubah status menjadi Selesai dan menulis satu baris log status.                                                                                                              | transaksi\_​penjualan.​status, log\_​status\_​transaksi                         |
| 8      | Tombol Batalkan Transaksi     | Membuka jendela konfirmasi pembatalan.                                                                                                                                          | \-                                                                          |
| 9      | Jendela konfirmasi pembatalan | Kolom alasan wajib diisi; tombol Konfirmasi menolak alasan kosong. Bila dikonfirmasi: status menjadi Dibatalkan, stok dikembalikan menurut resep, dan log status memuat alasan. | log\_​status\_​transaksi.​keterangan, mutasi_stok, bahan\_​baku.​stok\_​saat\_​ini |

## Antarmuka Dashboard MIS

> Dashboard menjawab pertanyaan manajer pada pandangan pertama: bagaimana penjualan hari ini, apakah pendapatan naik, produk apa yang laku, bahan apa yang harus dibeli, dan berapa belanja yang menunggu keputusan. Susunan layar mengikuti urutan pertanyaan itu dari atas ke bawah: ringkasan hari ini, tren, lalu tiga panel pendukung keputusan (Gambar 10). Dashboard hanya dirancang pada tahap ini dan dikerjakan pada Tahap 2.
>
> **Gambar .** Sketsa tata letak dashboard manajemen
>
> <img src="media/ca0ae5d8824f873d993922a9410909ab571ab202.png" title="Sketsa tata letak dashboard manajemen" style="width:5.65625in;height:4.39583in" alt="Sketsa dashboard dengan filter periode, dua kotak ringkasan penjualan dan pendapatan hari ini, grafik tren pendapatan, panel produk terlaris, stok menipis, dan ringkasan pembelian; elemen diberi nomor 1 sampai 7." />
>
> **Tabel .** Elemen dashboard dan indikator yang ditampilkan

| **No** | **Elemen**             | **Isi dan fungsi**                                                                | **Indikator** | **Kebutuhan** |
|--------|------------------------|-----------------------------------------------------------------------------------|---------------|---------------|
| 1      | Pilihan periode        | Menentukan rentang tren dan produk terlaris; bawaan 30 hari terakhir.             | LM2, LM3      | KF27          |
| 2      | Penjualan hari ini     | Jumlah transaksi hari berjalan yang tidak dibatalkan.                             | LM1           | KF25          |
| 3      | Pendapatan hari ini    | Jumlah nilai transaksi hari berjalan yang tidak dibatalkan.                       | LM1           | KF25          |
| 4      | Tren pendapatan harian | Grafik garis pendapatan per hari pada periode terpilih.                           | LM2           | KF25          |
| 5      | Produk terlaris        | Daftar produk menurut jumlah terjual tertinggi pada periode terpilih.             | LM3           | KF25          |
| 6      | Stok menipis           | Bahan yang stoknya di bawah ambang minimum, dengan stok dan ambang masing-masing. | LM4           | KF25, KF26    |
| 7      | Ringkasan pembelian    | Jumlah dokumen pembelian per status dan nilai belanja yang sudah diterima.        | LM5           | KF25          |

> Setiap indikator dihitung langsung dari tabel basis data dan tidak disimpan sebagai angka ringkasan. Dengan cara ini dashboard selalu sama dengan data transaksi, dan angkanya dapat diperiksa ulang dengan menghitung manual dari daftar transaksi (Tabel 32).
>
> **Tabel .** Definisi dan keterlacakan indikator dashboard

| **Kode** | **Indikator**                     | **Cara menghitung**                                                                                                                                         | **Tabel sumber**                                | **Aliran** |
|----------|-----------------------------------|-------------------------------------------------------------------------------------------------------------------------------------------------------------|-------------------------------------------------|------------|
| LM1      | Penjualan dan pendapatan hari ini | Jumlah transaksi pada tanggal hari ini dengan status bukan Dibatalkan; pendapatan adalah jumlah (jumlah × harga satuan) seluruh rincian transaksi tersebut. | transaksi\_​penjualan, detail\_​penjualan         | F5         |
| LM2      | Tren pendapatan harian            | Pendapatan seperti LM1, dikelompokkan per tanggal pada periode terpilih.                                                                                    | transaksi\_​penjualan, detail\_​penjualan         | F5         |
| LM3      | Produk terlaris                   | Jumlah (jumlah) per produk pada periode terpilih untuk transaksi bukan Dibatalkan, diurutkan dari terbesar.                                                 | detail\_​penjualan, produk, transaksi\_​penjualan | F5         |
| LM4      | Stok menipis                      | Bahan dengan stok_saat_ini kurang dari ambang\_​minimum.​                                                                                                     | bahan_baku                                      | F5, F6     |
| LM5      | Ringkasan pembelian               | Jumlah dokumen per status (Diajukan, Disetujui, Diterima) pada periode; nilai belanja diterima adalah jumlah (jumlah\_​diterima × harga_aktual).             | dokumen\_​pembelian, detail\_​pembelian           | F5         |

> *Transaksi berstatus Dibatalkan tidak dihitung pada LM1 sampai LM3 karena pesanannya tidak jadi dilayani dan stoknya sudah dikembalikan.*

## Integrasi Antarmuka, Data, dan Proses

> Tabel 33 menghubungkan setiap layar atau aksi dengan proses pada DFD level 1 (bagian C.3.b), tabel yang dibaca atau ditulis, aliran integrasi, dan kebutuhan fungsionalnya. Tabel ini dipakai untuk memeriksa bahwa tidak ada layar yang berdiri sendiri: setiap aksi di layar berujung pada perubahan atau pembacaan data yang sama dengan yang dipakai sistem lain.
>
> **Tabel .** Keterkaitan layar, proses, data, dan aliran integrasi

| **Layar atau aksi**                 | **Proses** | **Tabel yang dibaca (B) dan ditulis (T)**                                                                                        | **Aliran** | **Kebutuhan**    |
|-------------------------------------|------------|----------------------------------------------------------------------------------------------------------------------------------|------------|------------------|
| Form input penjualan: Simpan        | 1.0        | B: produk, resep_bahan, bahan_baku. T: transaksi\_​penjualan, detail\_​penjualan, log\_​status\_​transaksi, mutasi_stok, bahan_baku. | F1, F3     | KF07 sampai KF11 |
| Daftar transaksi                    | 1.0        | B: transaksi\_​penjualan, detail\_​penjualan, pengguna.                                                                            | \-         | KF12             |
| Detail transaksi                    | 1.0        | B: transaksi\_​penjualan, detail\_​penjualan, log\_​status\_​transaksi.​                                                              | F2         | KF13             |
| Ubah bayar dan catatan              | 1.0        | T: transaksi\_​penjualan.​                                                                                                         | \-         | KF15             |
| Tandai Selesai                      | 1.0        | T: transaksi\_​penjualan.​status, log\_​status\_​transaksi.​                                                                          | \-         | KF14             |
| Batalkan Transaksi                  | 1.0        | T: transaksi\_​penjualan.​status, log\_​status\_​transaksi, mutasi_stok, bahan_baku.                                                 | F3         | KF16             |
| Pembelian: buat, setujui, terima    | 2.0        | T: dokumen\_​pembelian, detail\_​pembelian, mutasi_stok, bahan_baku. B: bahan_baku, pemasok.                                       | F3, F4     | KF18 sampai KF20 |
| Cetak nota dan order slip (Tahap 2) | 3.0        | B: transaksi\_​penjualan, detail\_​penjualan.​                                                                                      | F2         | KF21             |
| Menu Panduan (KMS)                  | 4.0        | B: artikel\_​pengetahuan.​                                                                                                         | F8         | KF23, KF24       |
| Dashboard LM1 sampai LM3            | 5.0        | B: transaksi\_​penjualan, detail\_​penjualan, produk.                                                                              | F5         | KF25             |
| Dashboard LM4 (stok menipis)        | 5.0        | B: bahan_baku. Opsi F6: mengisi awal dokumen pembelian.                                                                          | F5, F6     | KF25, KF26       |
| Dashboard LM5                       | 5.0        | B: dokumen\_​pembelian, detail\_​pembelian.​                                                                                        | F5         | KF25             |

> Sebagai contoh, layar yang sama pada skenario SK-1 dilalui dalam urutan berikut: kasir menyimpan pesanan pada form input (proses 1.0, F1 dan F3), pesanan muncul di daftar transaksi, dapur menerima order slip (F2, Tahap 2), kasir menandai Selesai pada layar detail, dan pendapatan hari ini pada dashboard bertambah (proses 5.0, F5). Setiap langkah memakai nomor transaksi yang sama.

## Dokumentasi Desain Figma

> Desain Figma disusun mengikuti sketsa pada bagian E.1 dan E.2. Isi dan urutan elemen pada setiap layar sama dengan sketsanya, sehingga nomor elemen pada Tabel 26 sampai Tabel 31 berlaku juga untuk desain ini. Satu tambahan dibanding sketsa adalah kolom metode bayar pada daftar transaksi (FG-2). Tabel 34 memetakan setiap frame ke sketsa acuannya, dan tangkapan layarnya disajikan pada Gambar 11 sampai Gambar 14. Selain keempat frame tersebut, file Figma memuat halaman masuk dan layar pendukung untuk peran lain (order slip dapur, data master dan resep, stok dan kartu mutasi, serta pembelian dan penerimaan bahan).
>
> **Tabel .** Daftar frame Figma yang didokumentasikan

| **Frame** | **Isi**                        | **Acuan sketsa**             | **Tempat tangkapan layar** |
|-----------|--------------------------------|------------------------------|----------------------------|
| FG-1      | Form input penjualan           | Gambar 7, Tabel 26           | Gambar 11                  |
| FG-2      | Daftar transaksi               | Gambar 8, Tabel 27           | Gambar 12                  |
| FG-3      | Detail dan pembaruan transaksi | Gambar 9, Tabel 28, Tabel 30 | Gambar 13                  |
| FG-4      | Dashboard manajemen            | Gambar 10, Tabel 31          | Gambar 14                  |

> Tautan desain Figma: [<u>https://www.figma.com/design/60Uv54a0QXPj69fsU9PEiN/Untitled?node-id=0-1&t=hxOrr9bv9tdW0GDW-1</u>](https://www.figma.com/design/60Uv54a0QXPj69fsU9PEiN/Untitled?node-id=0-1&t=hxOrr9bv9tdW0GDW-1)
>
> **Gambar .** Tangkapan layar desain Figma frame FG-1 (form input penjualan)
>
> <img src="media/figma_fg1.png" title="Desain Figma FG-1" style="width:5.71in;height:3.58058in" alt="Desain Figma FG-1: form input penjualan dengan jenis layanan, metode bayar, daftar produk, rincian pesanan, total, pesan galat, serta tombol Batal dan Simpan Transaksi." />
>
> **Gambar .** Tangkapan layar desain Figma frame FG-2 (daftar transaksi)
>
> <img src="media/figma_fg2.png" title="Desain Figma FG-2" style="width:5.71in;height:3.56875in" alt="Desain Figma FG-2: daftar transaksi dengan filter tanggal, status, kasir, dan nomor, tabel transaksi berlencana status, tautan Detail, dan penomoran halaman." />
>
> **Gambar .** Tangkapan layar desain Figma frame FG-3 (detail dan pembaruan transaksi)
>
> <img src="media/figma_fg3.png" title="Desain Figma FG-3" style="width:5.71in;height:3.56875in" alt="Desain Figma FG-3: detail transaksi dengan informasi transaksi, rincian item, total, riwayat status, tombol pembaruan, dan jendela konfirmasi pembatalan." />
>
> **Gambar .** Tangkapan layar desain Figma frame FG-4 (dashboard manajemen)
>
> <img src="media/figma_fg4.png" title="Desain Figma FG-4" style="width:5.71in;height:3.56875in" alt="Desain Figma FG-4: dashboard manajemen dengan penjualan dan pendapatan hari ini, tren pendapatan 30 hari, produk terlaris, stok menipis, dan ringkasan pembelian." />

# RANCANGAN BASIS DATA DAN RELASI (MINGGU KE-14)

> Basis data dirancang relasional dengan lima belas tabel yang melayani keempat sistem. MIS tidak memiliki tabel sendiri; seluruh indikatornya dihitung dengan kueri atas tabel TPS, OAS, dan KMS agar tidak ada salinan data yang dapat tidak sinkron.

## Entitas dan Fungsinya

> **Tabel .** Daftar entitas basis data

| **Entitas (tabel)**    | **Sistem** | **Fungsi**                                                                                                             | **Kebutuhan sumber**          |
|------------------------|------------|------------------------------------------------------------------------------------------------------------------------|-------------------------------|
| pengguna               | Umum       | Akun dan peran untuk login dan pembatasan akses; juga dirujuk sebagai pelaku pada transaksi, log, mutasi, dan dokumen. | TR7, KF01, KF02               |
| kategori\_​produk       | TPS        | Pengelompokan menu.                                                                                                    | TR7                           |
| produk                 | TPS        | Daftar menu dan harga jual saat ini.                                                                                   | TR1, TR7                      |
| pemasok                | TPS        | Data pemasok bahan baku.                                                                                               | TR5, TR7                      |
| bahan_baku             | TPS        | Bahan, satuan, saldo stok berjalan, dan ambang minimum.                                                                | TR4, TR7, LM4                 |
| resep_bahan            | TPS/KMS    | Takaran bahan untuk satu porsi produk (resep terstruktur).                                                             | PN1, TR4                      |
| transaksi\_​penjualan   | TPS        | Kepala transaksi: nomor, waktu, kasir, jenis layanan, metode bayar, status.                                            | TR1 sampai TR3, LM1, LM2, LM7 |
| detail\_​penjualan      | TPS        | Rincian item: produk, jumlah, dan harga satuan saat transaksi.                                                         | TR1, LM3                      |
| log\_​status\_​transaksi | TPS        | Riwayat perubahan status dan alasan pembatalan.                                                                        | TR2, TR3                      |
| mutasi_stok            | TPS        | Riwayat setiap perubahan stok bahan (kartu stok).                                                                      | TR4, DP4                      |
| dokumen\_​pembelian     | OAS/TPS    | Kepala dokumen pembelian beserta alur persetujuan dan penerimaan.                                                      | TR5, TR6, DP3, LM5            |
| detail\_​pembelian      | OAS/TPS    | Rincian bahan, jumlah, perkiraan harga, dan harga aktual.                                                              | TR5, TR6, PN6                 |
| laporan_harian         | OAS        | Laporan penutupan harian, satu per tanggal.                                                                            | DP5, LM6                      |
| kendala_harian         | OAS/KMS    | Catatan kendala pada laporan harian dan tautannya ke panduan.                                                          | DP5, PN5                      |
| artikel\_​pengetahuan   | KMS        | Resep (langkah), SOP pelayanan, SOP pengolahan, dan panduan masalah.                                                   | PN1 sampai PN5                |

## Atribut dan Kamus Data

> Tabel 36 merinci seluruh atribut pada lima belas tabel. Kolom Kunci memakai PK untuk kunci utama, FK untuk kunci asing, dan UQ untuk atribut yang nilainya harus unik. Atribut turunan tidak disimpan: subtotal dan total transaksi dihitung dari jumlah dan harga satuan setiap kali dibutuhkan.
>
> **Tabel .** Kamus data

| **Atribut**                                   | **Tipe data**   | **Kunci** | **Keterangan**                                               |
|-----------------------------------------------|-----------------|-----------|--------------------------------------------------------------|
| **pengguna (Umum (hak akses))**               |                 |           |                                                              |
| id_pengguna                                   | BIGINT UNSIGNED | PK        | Identitas unik pengguna                                      |
| nama                                          | VARCHAR(100)    | \-        | Nama lengkap pengguna                                        |
| email                                         | VARCHAR(100)    | UQ        | Surel untuk masuk ke sistem                                  |
| password                                      | VARCHAR(255)    | \-        | Kata sandi dalam bentuk hash                                 |
| peran                                         | ENUM            | \-        | admin, manajer, kasir, staf_gudang, staf_dapur               |
| aktif                                         | TINYINT(1)      | \-        | Status akun: 1 aktif, 0 nonaktif                             |
| **kategori\_​produk (TPS (data master))**      |                 |           |                                                              |
| id_kategori                                   | BIGINT UNSIGNED | PK        | Identitas unik kategori                                      |
| nama_kategori                                 | VARCHAR(50)     | UQ        | Kopi, Non-Kopi, Makanan Ringan, Makanan Berat                |
| **produk (TPS (data master))**                |                 |           |                                                              |
| id_produk                                     | BIGINT UNSIGNED | PK        | Identitas unik produk                                        |
| id_kategori                                   | BIGINT UNSIGNED | FK        | Kategori produk (kategori\_​produk)                           |
| kode_produk                                   | VARCHAR(10)     | UQ        | Kode produk, misalnya P01                                    |
| nama_produk                                   | VARCHAR(100)    | \-        | Nama produk pada menu                                        |
| harga_jual                                    | DECIMAL(12,2)   | \-        | Harga jual saat ini                                          |
| aktif                                         | TINYINT(1)      | \-        | Produk tampil di form penjualan bila 1                       |
| **pemasok (TPS (data master))**               |                 |           |                                                              |
| id_pemasok                                    | BIGINT UNSIGNED | PK        | Identitas unik pemasok                                       |
| nama_pemasok                                  | VARCHAR(100)    | \-        | Nama pemasok                                                 |
| kontak                                        | VARCHAR(50)     | \-        | Nomor telepon atau pesan singkat pemasok                     |
| **bahan_baku (TPS (data master, stok))**      |                 |           |                                                              |
| id_bahan                                      | BIGINT UNSIGNED | PK        | Identitas unik bahan baku                                    |
| id\_​pemasok\_​utama                            | BIGINT UNSIGNED | FK        | Pemasok utama bahan (boleh kosong)                           |
| kode_bahan                                    | VARCHAR(10)     | UQ        | Kode bahan, misalnya B01                                     |
| nama_bahan                                    | VARCHAR(100)    | \-        | Nama bahan baku                                              |
| satuan                                        | ENUM            | \-        | g, ml, atau pcs                                              |
| stok_saat_ini                                 | DECIMAL(12,2)   | \-        | Saldo stok berjalan, selalu diperbarui bersama mutasi stok   |
| ambang_minimum                                | DECIMAL(12,2)   | \-        | Batas stok menipis                                           |
| **resep_bahan (TPS/KMS (resep terstruktur))** |                 |           |                                                              |
| id_produk                                     | BIGINT UNSIGNED | PK, FK    | Produk yang memakai bahan (produk)                           |
| id_bahan                                      | BIGINT UNSIGNED | PK, FK    | Bahan yang dipakai (bahan_baku)                              |
| jumlah_takaran                                | DECIMAL(12,2)   | \-        | Takaran bahan untuk satu porsi produk                        |
| **transaksi\_​penjualan (TPS)**                |                 |           |                                                              |
| id_transaksi                                  | BIGINT UNSIGNED | PK        | Identitas unik transaksi                                     |
| nomor\_​transaksi                              | VARCHAR(20)     | UQ        | Nomor transaksi yang tercetak pada nota                      |
| waktu\_​transaksi                              | DATETIME        | \-        | Waktu transaksi disimpan                                     |
| id_kasir                                      | BIGINT UNSIGNED | FK        | Kasir yang mencatat (pengguna)                               |
| jenis_layanan                                 | ENUM            | \-        | makan\_​di\_​tempat atau bawa_pulang                           |
| metode_bayar                                  | ENUM            | \-        | tunai, qris, atau transfer                                   |
| status                                        | ENUM            | \-        | diproses, selesai, atau dibatalkan                           |
| catatan                                       | VARCHAR(255)    | \-        | Catatan pesanan (boleh kosong)                               |
| **detail\_​penjualan (TPS)**                   |                 |           |                                                              |
| id_detail                                     | BIGINT UNSIGNED | PK        | Identitas unik rincian item                                  |
| id_transaksi                                  | BIGINT UNSIGNED | FK        | Transaksi induk (transaksi\_​penjualan)                       |
| id_produk                                     | BIGINT UNSIGNED | FK        | Produk yang dibeli (produk)                                  |
| jumlah                                        | INT UNSIGNED    | \-        | Jumlah porsi, minimal 1                                      |
| harga_satuan                                  | DECIMAL(12,2)   | \-        | Harga jual saat transaksi (salinan historis)                 |
| **log\_​status\_​transaksi (TPS)**              |                 |           |                                                              |
| id_log                                        | BIGINT UNSIGNED | PK        | Identitas unik catatan perubahan                             |
| id_transaksi                                  | BIGINT UNSIGNED | FK        | Transaksi yang berubah (transaksi\_​penjualan)                |
| id_pengguna                                   | BIGINT UNSIGNED | FK        | Pengguna yang mengubah (pengguna)                            |
| status_lama                                   | ENUM            | \-        | Status sebelum perubahan; kosong pada pencatatan awal        |
| status_baru                                   | ENUM            | \-        | Status sesudah perubahan                                     |
| keterangan                                    | VARCHAR(255)    | \-        | Alasan pembatalan; wajib bila status_baru dibatalkan         |
| waktu\_​perubahan                              | DATETIME        | \-        | Waktu perubahan status                                       |
| **mutasi_stok (TPS (stok))**                  |                 |           |                                                              |
| id_mutasi                                     | BIGINT UNSIGNED | PK        | Identitas unik mutasi                                        |
| id_bahan                                      | BIGINT UNSIGNED | FK        | Bahan yang berubah stoknya (bahan_baku)                      |
| jenis                                         | ENUM            | \-        | penjualan, pembatalan, penerimaan, atau koreksi              |
| jumlah                                        | DECIMAL(12,2)   | \-        | Perubahan stok: positif menambah, negatif mengurangi         |
| stok_sesudah                                  | DECIMAL(12,2)   | \-        | Saldo stok sesudah mutasi                                    |
| id_transaksi                                  | BIGINT UNSIGNED | FK        | Transaksi asal; kosong bila bukan penjualan atau pembatalan  |
| id_dokumen                                    | BIGINT UNSIGNED | FK        | Dokumen pembelian asal; kosong bila bukan penerimaan         |
| id_pengguna                                   | BIGINT UNSIGNED | FK        | Pengguna yang memicu mutasi (pengguna)                       |
| waktu                                         | DATETIME        | \-        | Waktu mutasi dicatat                                         |
| keterangan                                    | VARCHAR(255)    | \-        | Alasan untuk jenis koreksi                                   |
| **dokumen\_​pembelian (OAS/TPS)**              |                 |           |                                                              |
| id_dokumen                                    | BIGINT UNSIGNED | PK        | Identitas unik dokumen pembelian                             |
| nomor_dokumen                                 | VARCHAR(20)     | UQ        | Nomor dokumen, misalnya PB-20261127-01                       |
| id_pemasok                                    | BIGINT UNSIGNED | FK        | Pemasok tujuan (pemasok)                                     |
| id_pembuat                                    | BIGINT UNSIGNED | FK        | Staf gudang pembuat (pengguna)                               |
| tanggal_ajuan                                 | DATE            | \-        | Tanggal dokumen diajukan                                     |
| status                                        | ENUM            | \-        | diajukan, disetujui, ditolak, atau diterima                  |
| id_penyetuju                                  | BIGINT UNSIGNED | FK        | Manajer yang memutuskan (pengguna); boleh kosong             |
| tanggal\_​keputusan                            | DATE            | \-        | Tanggal keputusan; boleh kosong                              |
| catatan\_​keputusan                            | VARCHAR(255)    | \-        | Catatan persetujuan atau penolakan                           |
| id_penerima                                   | BIGINT UNSIGNED | FK        | Staf gudang penerima barang (pengguna); boleh kosong         |
| tanggal_terima                                | DATE            | \-        | Tanggal barang diterima; boleh kosong                        |
| **detail\_​pembelian (OAS/TPS)**               |                 |           |                                                              |
| id\_​detail\_​pembelian                         | BIGINT UNSIGNED | PK        | Identitas unik rincian pembelian                             |
| id_dokumen                                    | BIGINT UNSIGNED | FK        | Dokumen induk (dokumen\_​pembelian)                           |
| id_bahan                                      | BIGINT UNSIGNED | FK        | Bahan yang dibeli (bahan_baku)                               |
| jumlah\_​diajukan                              | DECIMAL(12,2)   | \-        | Jumlah yang diminta                                          |
| perkiraan\_​harga                              | DECIMAL(12,2)   | \-        | Perkiraan harga per satuan                                   |
| jumlah\_​diterima                              | DECIMAL(12,2)   | \-        | Jumlah aktual diterima; boleh kosong                         |
| harga_aktual                                  | DECIMAL(12,2)   | \-        | Harga beli aktual per satuan; boleh kosong                   |
| **laporan_harian (OAS)**                      |                 |           |                                                              |
| id_laporan                                    | BIGINT UNSIGNED | PK        | Identitas unik laporan harian                                |
| tanggal                                       | DATE            | UQ        | Tanggal operasional; satu laporan per hari                   |
| id_pembuat                                    | BIGINT UNSIGNED | FK        | Kasir pembuat laporan (pengguna)                             |
| status                                        | ENUM            | \-        | draf, dikirim, atau ditinjau                                 |
| id_peninjau                                   | BIGINT UNSIGNED | FK        | Manajer peninjau (pengguna); boleh kosong                    |
| tindak_lanjut                                 | TEXT            | \-        | Catatan tindak lanjut manajer; boleh kosong                  |
| **kendala_harian (OAS/KMS)**                  |                 |           |                                                              |
| id_kendala                                    | BIGINT UNSIGNED | PK        | Identitas unik catatan kendala                               |
| id_laporan                                    | BIGINT UNSIGNED | FK        | Laporan harian induk (laporan\_​harian)                       |
| uraian                                        | TEXT            | \-        | Uraian kendala yang terjadi                                  |
| id_artikel                                    | BIGINT UNSIGNED | FK        | Panduan terkait (artikel\_​pengetahuan); boleh kosong         |
| **artikel\_​pengetahuan (KMS)**                |                 |           |                                                              |
| id_artikel                                    | BIGINT UNSIGNED | PK        | Identitas unik artikel                                       |
| jenis                                         | ENUM            | \-        | resep, sop_pelayanan, sop\_​pengolahan, atau panduan\_​masalah |
| judul                                         | VARCHAR(150)    | \-        | Judul artikel                                                |
| isi                                           | TEXT            | \-        | Isi artikel: langkah, prosedur, atau panduan                 |
| id_produk                                     | BIGINT UNSIGNED | FK        | Produk terkait untuk jenis resep (produk); boleh kosong      |
| diperbarui\_​pada                              | DATETIME        | \-        | Waktu pembaruan terakhir                                     |

## Entity Relationship Diagram (ERD)

> ERD pada Gambar 15 memakai notasi kaki gagak (*crow's foot*). Setiap garis diberi nomor yang merujuk ke Tabel 37. Setiap kotak memuat tipe data, nama atribut, dan jenis kunci: PK untuk kunci utama, FK untuk kunci asing, dan UK untuk atribut unik (ditulis UQ pada Tabel 36). Beberapa kunci asing ke pengguna dari tabel yang sama digambar sebagai satu garis bernomor tunggal.
>
> **Gambar .** ERD basis data Kedai Rasa Kita
>
> <img src="media/38b112a21b13bfb91b689329baab039d59f7ed18.png" title="ERD basis data Kedai Rasa Kita" style="width:7.09176in;height:5.7in" alt="ERD lima belas tabel dengan dua puluh satu relasi antara pengguna, data master, transaksi penjualan, stok, pembelian, laporan harian, dan pengetahuan." />

## Relasi Antartabel

> Dua puluh satu relasi pada Tabel 37 menjaga agar data dapat ditelusuri lintas sistem. Kardinalitas ditulis dari sisi induk ke sisi anak; misalnya 1 : 0..N berarti satu baris induk dapat memiliki nol sampai banyak baris anak.
>
> **Tabel .** Relasi antartabel

| **No** | **Induk**            | **Anak**               | **Kardinalitas** | **Kunci asing**                       | **Fungsi**                                                  |
|--------|----------------------|------------------------|------------------|---------------------------------------|-------------------------------------------------------------|
| 1      | kategori\_​produk     | produk                 | 1 : 0..N         | id_kategori                           | Mengelompokkan produk menurut kategori menu                 |
| 2      | produk               | resep_bahan            | 1 : 0..N         | id_produk                             | Menyimpan takaran bahan untuk tiap produk                   |
| 3      | bahan_baku           | resep_bahan            | 1 : 0..N         | id_bahan                              | Menentukan bahan mana yang dikurangi saat produk terjual    |
| 4      | pemasok              | bahan_baku             | 0..1 : 0..N      | id\_​pemasok\_​utama                    | Menunjukkan pemasok utama untuk tiap bahan                  |
| 5      | pemasok              | dokumen\_​pembelian     | 1 : 0..N         | id_pemasok                            | Menunjuk pemasok tujuan dokumen pembelian                   |
| 6      | dokumen\_​pembelian   | detail\_​pembelian      | 1 : 1..N         | id_dokumen                            | Memuat daftar bahan pada satu dokumen pembelian             |
| 7      | bahan_baku           | detail\_​pembelian      | 1 : 0..N         | id_bahan                              | Menunjuk bahan yang dibeli                                  |
| 8      | pengguna             | transaksi\_​penjualan   | 1 : 0..N         | id_kasir                              | Mencatat kasir yang menyimpan transaksi                     |
| 9      | transaksi\_​penjualan | detail\_​penjualan      | 1 : 1..N         | id_transaksi                          | Memuat item yang dipesan pada satu transaksi                |
| 10     | produk               | detail\_​penjualan      | 1 : 0..N         | id_produk                             | Menunjuk produk yang dijual pada item                       |
| 11     | transaksi\_​penjualan | log\_​status\_​transaksi | 1 : 1..N         | id_transaksi                          | Menyimpan riwayat perubahan status dan alasan pembatalan    |
| 12     | pengguna             | log\_​status\_​transaksi | 1 : 0..N         | id_pengguna                           | Mencatat pengguna yang mengubah status                      |
| 13     | bahan_baku           | mutasi_stok            | 1 : 0..N         | id_bahan                              | Menyimpan riwayat perubahan stok tiap bahan                 |
| 14     | transaksi\_​penjualan | mutasi_stok            | 0..1 : 0..N      | id_transaksi                          | Menautkan mutasi penjualan dan pembatalan ke transaksinya   |
| 15     | dokumen\_​pembelian   | mutasi_stok            | 0..1 : 0..N      | id_dokumen                            | Menautkan mutasi penerimaan ke dokumen pembeliannya         |
| 16     | pengguna             | mutasi_stok            | 1 : 0..N         | id_pengguna                           | Mencatat pengguna yang memicu mutasi                        |
| 17     | pengguna             | dokumen\_​pembelian     | 1 : 0..N         | id_pembuat, id_penyetuju, id_penerima | Mencatat pembuat, penyetuju, dan penerima dokumen pembelian |
| 18     | pengguna             | laporan_harian         | 1 : 0..N         | id_pembuat, id_peninjau               | Mencatat kasir pembuat dan manajer peninjau laporan         |
| 19     | laporan_harian       | kendala_harian         | 1 : 0..N         | id_laporan                            | Memuat catatan kendala pada satu laporan harian             |
| 20     | artikel\_​pengetahuan | kendala_harian         | 0..1 : 0..N      | id_artikel                            | Menautkan kendala ke panduan yang relevan                   |
| 21     | produk               | artikel\_​pengetahuan   | 0..1 : 0..N      | id_produk                             | Menautkan artikel resep ke produknya                        |

## Normalisasi

> Normalisasi dilakukan pada data nota penjualan sebagai contoh karena tabel penjualan memuat hampir semua jenis ketergantungan data. Kondisi awal (tidak normal) adalah satu baris nota yang memuat kelompok produk berulang. Contoh memakai transaksi simulasi **TRX-20261128-0001** yang dirinci pada bagian G.2.
>
> **Tabel .** Tahap normalisasi data penjualan

| **Tahap**  | **Masalah yang ditemukan**                                                                                                                                                                                              | **Tindakan**                                               | **Hasil**                                                                                |
|------------|-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|------------------------------------------------------------|------------------------------------------------------------------------------------------|
| UNF ke 1NF | Satu nota memuat kelompok berulang (produk, jumlah, harga) dalam satu baris; jumlah produk per nota tidak tetap.                                                                                                        | Memisahkan kelompok berulang menjadi baris tersendiri.     | Satu baris per item nota (Tabel 39).                                                     |
| 1NF ke 2NF | Kunci baris adalah gabungan nomor transaksi dan produk. Nama produk, kategori, dan harga hanya bergantung pada produk; tanggal, kasir, dan metode bayar hanya bergantung pada nomor transaksi (ketergantungan parsial). | Memecah menjadi tabel transaksi, produk, dan rincian item. | transaksi\_​penjualan, produk, detail\_​penjualan.​                                         |
| 2NF ke 3NF | Nama kasir bergantung pada kasir, bukan pada nomor transaksi; nama kategori bergantung pada kategori, bukan pada produk (ketergantungan transitif).                                                                     | Memisahkan pengguna dan kategori produk.                   | pengguna, kategori\_​produk.​                                                              |
| 3NF        | Tidak ada lagi atribut nonkunci yang bergantung pada atribut nonkunci lain.                                                                                                                                             | \-                                                         | Lima tabel: pengguna, kategori\_​produk, produk, transaksi\_​penjualan, detail\_​penjualan.​ |

> Tabel 39 memperlihatkan hasil 1NF pada transaksi contoh. Kolom kasir, nama kasir, nama produk, dan kategori berulang pada setiap baris; pengulangan inilah yang dihilangkan pada tahap 2NF dan 3NF.
>
> **Tabel .** Data nota TRX-20261128-0001 pada bentuk 1NF

| **No. transaksi** | **Tanggal** | **ID kasir** | **Nama kasir** | **Metode** | **Kode produk** | **Nama produk** | **Kategori**   | **Harga** | **Jml** |
|-------------------|-------------|--------------|----------------|------------|-----------------|-----------------|----------------|-----------|---------|
| TRX-20261128-0001 | 28 Nov 2026 | U2           | Kasir 1        | QRIS       | P04             | Es Kopi Susu    | Kopi           | 22.000    | 2       |
| TRX-20261128-0001 | 28 Nov 2026 | U2           | Kasir 1        | QRIS       | P03             | Cappuccino      | Kopi           | 24.000    | 1       |
| TRX-20261128-0001 | 28 Nov 2026 | U2           | Kasir 1        | QRIS       | P07             | Kentang Goreng  | Makanan Ringan | 15.000    | 1       |

> *Data simulasi. Pada bentuk 3NF kolom tanggal, ID kasir, dan metode bayar hanya disimpan sekali pada transaksi_penjualan, nama kasir hanya pada pengguna, serta nama produk dan kategori hanya pada produk dan kategori_produk.*
>
> Tiga keputusan rancangan sengaja menyimpang dari bentuk normal murni dan dikendalikan sebagai berikut:

- **harga_satuan pada detail_penjualan** adalah salinan harga jual saat transaksi. Nilainya sengaja disimpan agar perubahan harga di data master tidak mengubah nilai transaksi lama.

- **stok_saat_ini pada bahan_baku** adalah saldo berjalan yang sebenarnya dapat dihitung dari jumlah seluruh mutasi. Nilainya disimpan agar pemeriksaan stok saat penjualan cepat, dan dikendalikan dengan memperbaruinya bersama baris mutasi_stok dalam satu transaksi basis data; kolom stok_sesudah pada setiap mutasi memungkinkan saldo diaudit.

- **Total transaksi tidak disimpan.** Total dihitung dari jumlah dikali harga satuan sehingga tidak ada nilai ganda yang dapat berbeda.

## Keterkaitan Basis Data dengan Sistem

> Tabel 40 menunjukkan sistem yang menulis (T) dan membaca (B) setiap tabel. Tabel yang ditulis satu sistem dan dibaca sistem lain adalah titik integrasi: resep_bahan (F1), transaksi dan rincian (F2, F5), dokumen pembelian (F4, F5), serta kendala_harian (F7).
>
> **Tabel .** Keterkaitan tabel dengan sistem (T = tulis, B = baca)

| **Tabel**              | **TPS** | **OAS** | **KMS** | **MIS** |
|------------------------|---------|---------|---------|---------|
| pengguna               | T       | B       | B       | \-      |
| kategori\_​produk       | T       | \-      | \-      | \-      |
| produk                 | T       | B       | B       | B       |
| pemasok                | T       | B       | \-      | \-      |
| bahan_baku             | T       | B       | \-      | B       |
| resep_bahan            | B       | \-      | T       | \-      |
| transaksi\_​penjualan   | T       | B       | \-      | B       |
| detail\_​penjualan      | T       | B       | \-      | B       |
| log\_​status\_​transaksi | T       | B       | \-      | \-      |
| mutasi_stok            | T       | B       | \-      | \-      |
| dokumen\_​pembelian     | B       | T       | \-      | B       |
| detail\_​pembelian      | B       | T       | \-      | B       |
| laporan_harian         | \-      | T       | \-      | B       |
| kendala_harian         | \-      | T       | B       | B       |
| artikel\_​pengetahuan   | B       | B       | T       | \-      |

> *Menurut rancangan. Pada aplikasi, pembelian dibuat lewat menu TPS dan resep dikelola pada menu data master.*

# TPS: INPUT DAN PEMBARUAN TRANSAKSI (MINGGU KE-14)

> Simulasi memperlihatkan perilaku TPS pada dua skenario integrasi yang menyentuh TPS, yaitu SK-1 dan SK-2, dengan data contoh. SK-3 (kendala menjadi pengetahuan) hanya dirancang pada bagian C.4 dan tidak disimulasikan di sini. Angka pada tabel bagian G.2 sampai G.4 adalah **hasil hitung menurut aturan sistem yang dirancang**, memakai data master pada bagian H. Angka itu bukan keluaran aplikasi. Hasil aplikasi yang sebenarnya dicatat pada tabel pengujian dan tangkapan layar di bagian G.5, dan harus sama dengan angka di sini.

## Skenario dan Data Uji

> Seluruh simulasi memakai satu hari fiktif, **Sabtu, 28 November 2026** (tanggal simulasi), satu kedai, dan data master pada lampiran. Setiap skenario dijalankan dari data awal yang sama; hasil satu skenario tidak mewarisi skenario lain kecuali dinyatakan. Tabel 41 merangkum skenario dan tabel yang menyajikan hasilnya.
>
> **Tabel .** Skenario simulasi TPS

| **Kode** | **Skenario**                                                                   | **Data uji**                                                                                                                     | **Disajikan pada** |
|----------|--------------------------------------------------------------------------------|----------------------------------------------------------------------------------------------------------------------------------|--------------------|
| S1       | Penjualan berhasil dan penjualan yang ditolak karena stok kurang (bagian SK-1) | TRX-20261128-0001: 2× Es Kopi Susu, 1× Cappuccino, 1× Kentang Goreng. Penolakan: 2× Cappuccino saat susu 200 ml.                 | G.2                |
| S2       | Pembaruan status dan pembatalan (SK-1 lanjutan)                                | TRX-20261128-0001 ditandai Selesai; TRX-20261128-0002: 1× Nasi Goreng, 1× Es Teh Manis, diubah metode bayarnya, lalu dibatalkan. | G.3                |
| S3       | Stok menipis, pembelian, penerimaan (SK-2)                                     | Penjualan siang 20× Es Kopi Susu dan 8× Cappuccino; dokumen PB-20261128-01.​                                                      | G.4                |

## Simulasi Input Transaksi

> Kasir menerima pesanan berikut pada form input penjualan: jenis layanan Makan di tempat, metode bayar QRIS. Sistem mengambil harga dari data master dan menghitung total (Tabel 42).
>
> **Tabel .** Rincian pesanan TRX-20261128-0001

| **Kode** | **Produk**     | **Jumlah** | **Harga satuan** | **Subtotal** |
|----------|----------------|------------|------------------|--------------|
| P04      | Es Kopi Susu   | 2          | Rp22.000         | Rp44.000     |
| P03      | Cappuccino     | 1          | Rp24.000         | Rp24.000     |
| P07      | Kentang Goreng | 1          | Rp15.000         | Rp15.000     |
|          | **Total**      |            |                  | **Rp83.000** |

> Sebelum menyimpan, sistem menghitung kebutuhan bahan dari resep (bagian H) dan membandingkannya dengan stok. Karena seluruh bahan mencukupi, transaksi disimpan. Pada satu transaksi basis data, sistem menulis transaksi dengan status Diproses, rincian item, satu baris log status awal, satu baris mutasi stok jenis penjualan untuk setiap bahan, dan stok baru pada bahan_baku (Tabel 43).
>
> **Tabel .** Perhitungan bahan dan perubahan stok TRX-20261128-0001

| **Bahan**              | **Perhitungan resep** | **Mutasi** | **Stok sebelum** | **Stok sesudah** |
|------------------------|-----------------------|------------|------------------|------------------|
| B01 Biji kopi (g)      | 2 × 18 + 1 × 18       | -54        | 5.000            | 4.946            |
| B02 Susu cair (ml)     | 2 × 120 + 1 × 150     | -390       | 4.000            | 3.610            |
| B03 Gula pasir (g)     | 2 × 10                | -20        | 6.000            | 5.980            |
| B04 Es batu (g)        | 2 × 100               | -200       | 20.000           | 19.800           |
| B07 Kentang beku (g)   | 1 × 150               | -150       | 8.000            | 7.850            |
| B15 Minyak goreng (ml) | 1 × 50                | -50        | 10.000           | 9.950            |

> *Setiap baris tabel ini menjadi satu baris mutasi_stok berjenis penjualan dengan id_transaksi yang sama.*
>
> Transaksi mendapat nomor **TRX-20261128-0001** (format TRX, tanggal, urutan). Nomor ini menjadi kunci bagi nota, order slip, daftar transaksi, dan mutasi stok. Tabel 44 dan Tabel 45 memperlihatkan isi nota dan order slip yang dirancang untuk Tahap 2; keduanya dibangkitkan dari baris yang sama sehingga tidak mungkin berbeda dengan transaksi.
>
> **Tabel .** Rancangan isi nota (data simulasi, Tahap 2)

| **Produk**                                                                       | **Jml** | **Harga** | **Subtotal** |
|----------------------------------------------------------------------------------|---------|-----------|--------------|
| **Kedai Rasa Kita. No. TRX-20261128-0001**                                       |         |           |              |
| **Sabtu, 28 November 2026 (simulasi). Kasir: Kasir 1. Layanan: Makan di tempat** |         |           |              |
| Es Kopi Susu                                                                     | 2       | Rp22.000  | Rp44.000     |
| Cappuccino                                                                       | 1       | Rp24.000  | Rp24.000     |
| Kentang Goreng                                                                   | 1       | Rp15.000  | Rp15.000     |
| **Total**                                                                        |         |           | **Rp83.000** |
| **Metode bayar: QRIS**                                                           |         |           |              |

> **Tabel .** Rancangan isi order slip dapur (data simulasi, Tahap 2)

| **Jml**                                                         | **Item**       | **Catatan**                   |
|-----------------------------------------------------------------|----------------|-------------------------------|
| **ORDER SLIP. No. TRX-20261128-0001.​ Layanan: Makan di tempat** |                |                               |
| 2                                                               | Es Kopi Susu   | \[catatan pesanan, bila ada\] |
| 1                                                               | Cappuccino     | \[catatan pesanan, bila ada\] |
| 1                                                               | Kentang Goreng | \[catatan pesanan, bila ada\] |

> **Kasus penolakan.** Pada kondisi lain, stok susu cair tinggal 200 ml dan kasir menginput 2 × Cappuccino. Resep memerlukan 2 × 150 = 300 ml susu, kurang 100 ml. Sistem menolak seluruh transaksi dan menampilkan pesan galat yang menyebut bahan dan kekurangannya, misalnya "Stok Susu cair tidak cukup untuk Cappuccino: dibutuhkan 300 ml, tersedia 200 ml." Tidak ada transaksi, rincian, log, maupun mutasi yang tersimpan, dan stok tetap 200 ml.

## Simulasi Pembaruan Status dan Pembatalan

> Skenario S2 melanjutkan S1 dan memakai transaksi kedua, **TRX-20261128-0002** (Bawa pulang, metode bayar awal Tunai): 1 × Nasi Goreng dan 1 × Es Teh Manis, total Rp33.000. Tabel 46 mencatat urutan aksi beserta akibatnya pada status, stok, dan log.
>
> **Tabel .** Langkah simulasi pembaruan dan akibatnya

| **No** | **Transaksi**     | **Aksi**                                                                                                                                  | **Status**                  | **Akibat pada stok dan log**                                                                       |
|--------|-------------------|-------------------------------------------------------------------------------------------------------------------------------------------|-----------------------------|----------------------------------------------------------------------------------------------------|
| 1      | TRX-20261128-0001 | Dapur selesai menyiapkan; kasir menekan Tandai Selesai.                                                                                   | Diproses menjadi Selesai    | Stok tidak berubah. Log status bertambah satu baris (status lama Diproses, status baru Selesai).   |
| 2      | TRX-20261128-0002 | Kasir menyimpan pesanan baru.                                                                                                             | Awal menjadi Diproses       | Stok berkurang menurut resep (bahan pada tabel berikut). Log awal tercatat.                        |
| 3      | TRX-20261128-0002 | Pelanggan berganti cara bayar; kasir memakai Ubah bayar dan catatan: Tunai menjadi QRIS.                                                  | Tetap Diproses              | Metode bayar pada transaksi berubah. Stok dan log status tidak berubah karena status sama.         |
| 4      | TRX-20261128-0002 | Pelanggan membatalkan sebelum diolah. Kasir menekan Batalkan Transaksi dan mengisi alasan "Pelanggan membatalkan pesanan sebelum diolah". | Diproses menjadi Dibatalkan | Stok semua bahan dikembalikan; mutasi jenis pembatalan tercatat. Alasan tersimpan pada log status. |
| 5      | TRX-20261128-0002 | Kasir mencoba menandai Selesai atau mengubah metode bayar pada transaksi yang sudah dibatalkan.                                           | Dibatalkan                  | Ditolak: status final, tombol tidak tersedia. Tidak ada perubahan data.                            |
| 6      | TRX-20261128-0001 | Kasir mencoba membatalkan transaksi yang sudah Selesai.                                                                                   | Selesai                     | Ditolak: status final. Stok tidak berubah.                                                         |

> Pada langkah 2 stok berkurang, dan pada langkah 4 stok kembali ke nilai sebelum penjualan. Tabel 47 menunjukkan bahwa pembatalan mengembalikan setiap bahan tepat sebesar yang dikurangkan.
>
> **Tabel .** Perubahan stok TRX-20261128-0002 (penjualan lalu pembatalan)

| **Bahan**                 | **Stok sebelum (setelah S1)** | **Setelah penjualan** | **Mutasi pembatalan** | **Setelah pembatalan** |
|---------------------------|-------------------------------|-----------------------|-----------------------|------------------------|
| B03 Gula pasir (g)        | 5.980                         | 5.965                 | +15                   | 5.980                  |
| B04 Es batu (g)           | 19.800                        | 19.700                | +100                  | 19.800                 |
| B05 Teh celup (pcs)       | 100                           | 99                    | +1                    | 100                    |
| B11 Nasi putih matang (g) | 15.000                        | 14.800                | +200                  | 15.000                 |
| B13 Telur (pcs)           | 120                           | 119                   | +1                    | 120                    |
| B15 Minyak goreng (ml)    | 9.950                         | 9.930                 | +20                   | 9.950                  |
| B16 Kecap manis (ml)      | 3.000                         | 2.985                 | +15                   | 3.000                  |
| B17 Sayuran campur (g)    | 4.000                         | 3.970                 | +30                   | 4.000                  |

> *Stok sebelum penjualan sudah memperhitungkan pemakaian bahan oleh TRX-20261128-0001 pada skenario S1 (misalnya gula pasir, es batu, dan minyak goreng). Setelah pembatalan seluruh stok kembali ke nilai sebelum penjualan, dan transaksi berstatus Dibatalkan tidak dihitung pada pendapatan dashboard (LM1 sampai LM3).*

## Simulasi Pembelian dan Stok

> Skenario S3 dimulai dari stok awal pada lampiran. Pada siang hari terjual 20 × Es Kopi Susu dan 8 × Cappuccino dengan total Rp632.000. Karena sistem mengurangi stok pada setiap transaksi, pemakaian bahan menumpuk dan susu cair turun di bawah ambang minimum (Tabel 48).
>
> **Tabel .** Stok setelah penjualan siang

| **Bahan**          | **Stok awal** | **Terpakai** | **Stok akhir** | **Ambang min.** | **Status** |
|--------------------|---------------|--------------|----------------|-----------------|------------|
| B01 Biji kopi (g)  | 5.000         | 504          | 4.496          | 1.500           | Aman       |
| B02 Susu cair (ml) | 4.000         | 3.600        | 400            | 2.500           | Menipis    |
| B03 Gula pasir (g) | 6.000         | 200          | 5.800          | 2.000           | Aman       |
| B04 Es batu (g)    | 20.000        | 2.000        | 18.000         | 6.000           | Aman       |

> Pada dashboard, indikator LM4 menampilkan susu cair (400 ml, ambang 2.500 ml). Staf gudang membuat dokumen pembelian **PB-20261128-01** untuk Susu Segar Mandiri dengan rincian pada Tabel 49. Pada opsi F6, isian bahan dan jumlah dapat terisi otomatis dari daftar stok menipis.
>
> **Tabel .** Rincian dokumen pembelian PB-20261128-01

| **Bahan**          | **Jumlah diajukan** | **Perkiraan harga** | **Subtotal** | **Pemasok**        |
|--------------------|---------------------|---------------------|--------------|--------------------|
| B02 Susu cair (ml) | 12.000 ml           | Rp18 per ml         | Rp216.000    | Susu Segar Mandiri |

> *Perkiraan harga Rp18 per ml setara Rp18.000 per liter; ini asumsi simulasi, bukan harga pasar.*
>
> Dokumen kemudian melewati tahapan pada Tabel 50. Stok hanya berubah pada tahap terakhir, ketika barang benar-benar diterima.
>
> **Tabel .** Tahapan dokumen pembelian dan akibatnya pada stok susu cair

| **No** | **Aksi dan pelaku**                                                                                     | **Status dokumen** | **Stok susu (ml)** | **Catatan**                                                                                           |
|--------|---------------------------------------------------------------------------------------------------------|--------------------|--------------------|-------------------------------------------------------------------------------------------------------|
| 1      | Staf gudang membuat dan mengajukan dokumen.                                                             | Diajukan           | 400                | Dokumen muncul pada LM5 sebagai menunggu persetujuan.                                                 |
| 2      | Manajer menyetujui dokumen dan mengisi catatan keputusan.                                               | Disetujui          | 400                | Pada alternatif Ditolak, dokumen berhenti dan stok tidak pernah berubah.                              |
| 3      | Barang tiba; staf gudang mencatat penerimaan 12.000 ml dengan harga aktual sesuai faktur (Rp18 per ml). | Diterima           | 12.400             | Mutasi jenis penerimaan: +12.000; stok_sesudah 12.400. Harga aktual tersimpan pada detail\_​pembelian.​ |
| 4      | Staf gudang mencoba mencatat penerimaan sebelum dokumen disetujui.                                      | Diajukan           | 400                | Ditolak: hanya dokumen Disetujui yang dapat diterima.                                                 |

> Setelah langkah 3, stok susu cair menjadi 400 + 12.000 = 12.400 ml, di atas ambang 2.500 ml, sehingga susu tidak lagi muncul pada LM4. Nilai belanja Rp216.000 muncul pada LM5 sebagai pembelian diterima. Alur stok menipis, dokumen pembelian, dan stok naik pun tuntas (TJ6).

## Pengujian dan Dokumentasi Hasil

> Pengujian ditujukan pada aplikasi TPS yang dibangun kelompok. Tabel 51 memuat kasus uji beserta hasil yang diharapkan, yang diturunkan dari kebutuhan fungsional dan angka simulasi di atas. Kolom **Hasil aktual** dan **Status** sengaja dikosongkan dan diisi setelah setiap kasus dijalankan pada aplikasi; dokumen ini tidak menyatakan satu pun kasus telah lulus sebelum dijalankan.
>
> **Tabel .** Kasus uji TPS

| **Kode** | **Langkah (kebutuhan)**                                                                | **Hasil yang diharapkan**                                                                          | **Hasil aktual** | **Status** |
|----------|----------------------------------------------------------------------------------------|----------------------------------------------------------------------------------------------------|------------------|------------|
| UJ-01    | Masuk dengan akun tiap peran (KF01).                                                   | Akun sah masuk; akun atau kata sandi salah ditolak.                                                |                  |            |
| UJ-02    | Kasir mencoba membuka halaman data master (KF02).                                      | Akses ditolak; menu kasir tidak memuat data master.                                                |                  |            |
| UJ-03    | Admin menambah produk beserta resepnya (KF03 sampai KF06).                             | Produk muncul pada form penjualan dan stoknya dihitung dari resep.                                 |                  |            |
| UJ-04    | Input pesanan 2 × Es Kopi Susu, 1 × Cappuccino, 1 × Kentang Goreng (KF07, KF10, KF11). | Tersimpan berstatus Diproses; nomor berformat TRX-tanggal-urutan; stok sesuai Tabel 43.            |                  |            |
| UJ-05    | Ubah jumlah dan hapus item pada rincian (KF08).                                        | Subtotal dan total berubah otomatis; total tidak dapat diketik.                                    |                  |            |
| UJ-06    | Input 2 × Cappuccino saat susu 200 ml (KF09).                                          | Seluruh transaksi ditolak dengan pesan bahan kurang; tidak ada data tersimpan; stok tetap 200 ml.  |                  |            |
| UJ-07    | Simpan tanpa item atau tanpa metode bayar (KF07).                                      | Ditolak dengan pesan galat yang jelas.                                                             |                  |            |
| UJ-08    | Buka daftar transaksi dan terapkan filter tanggal, status, kasir (KF12).               | Daftar hanya memuat transaksi yang sesuai filter; kasir hanya melihat transaksinya.                |                  |            |
| UJ-09    | Buka detail transaksi (KF13).                                                          | Rincian item, total, dan riwayat status sesuai data.                                               |                  |            |
| UJ-10    | Tandai Selesai pada transaksi Diproses (KF14).                                         | Status menjadi Selesai; log status bertambah; stok tidak berubah.                                  |                  |            |
| UJ-11    | Ubah metode bayar dan catatan pada transaksi Diproses (KF15).                          | Perubahan tersimpan; status dan stok tidak berubah; aksi tidak tersedia setelah Selesai.           |                  |            |
| UJ-12    | Batalkan transaksi Diproses dengan alasan (KF16).                                      | Status Dibatalkan; stok kembali seperti Tabel 47; alasan tersimpan pada log.                       |                  |            |
| UJ-13    | Batalkan tanpa alasan; ubah transaksi yang sudah Selesai atau Dibatalkan (KF16).       | Pembatalan tanpa alasan ditolak; transaksi final tidak dapat diubah.                               |                  |            |
| UJ-14    | Buka riwayat stok bahan (KF17).                                                        | Setiap mutasi tampil dengan jenis, jumlah, stok sesudah, dan transaksi atau dokumen asalnya.       |                  |            |
| UJ-15    | Ajukan, setujui, lalu terima dokumen pembelian susu (KF18 sampai KF20).                | Status berurutan Diajukan, Disetujui, Diterima; stok naik sesuai Tabel 50; harga aktual tersimpan. |                  |            |
| UJ-16    | Catat penerimaan pada dokumen yang belum disetujui (KF20).                             | Ditolak; stok tidak berubah.                                                                       |                  |            |

> Tempat bukti pengujian berupa tangkapan layar aplikasi TPS disediakan pada Gambar 16 sampai Gambar 23. Setiap gambar menunjuk kasus uji yang dibuktikannya dan diisi setelah kasus tersebut dijalankan.
>
> **Gambar .** Tangkapan layar aplikasi TPS: Halaman masuk dan menu sesuai peran (UJ-01, UJ-02)

<table>
<colgroup>
<col style="width: 100%" />
</colgroup>
<tbody>
<tr class="odd">
<td><p><strong>[TEMPAT TANGKAPAN LAYAR]</strong></p>
<p>Tangkapan layar halaman masuk dan menu kasir.</p></td>
</tr>
</tbody>
</table>

> **Gambar .** Tangkapan layar aplikasi TPS: Form input penjualan terisi (UJ-04, UJ-05)

<table>
<colgroup>
<col style="width: 100%" />
</colgroup>
<tbody>
<tr class="odd">
<td><p><strong>[TEMPAT TANGKAPAN LAYAR]</strong></p>
<p>Tampilkan pesanan, total otomatis, dan tombol Simpan.</p></td>
</tr>
</tbody>
</table>

> **Gambar .** Tangkapan layar aplikasi TPS: Pesan galat stok tidak cukup (UJ-06)

<table>
<colgroup>
<col style="width: 100%" />
</colgroup>
<tbody>
<tr class="odd">
<td><p><strong>[TEMPAT TANGKAPAN LAYAR]</strong></p>
<p>Tampilkan pesan galat yang menyebut bahan dan kekurangannya.</p></td>
</tr>
</tbody>
</table>

> **Gambar .** Tangkapan layar aplikasi TPS: Daftar transaksi dengan filter (UJ-08)

<table>
<colgroup>
<col style="width: 100%" />
</colgroup>
<tbody>
<tr class="odd">
<td><p><strong>[TEMPAT TANGKAPAN LAYAR]</strong></p>
<p>Tampilkan daftar, filter, dan lencana status.</p></td>
</tr>
</tbody>
</table>

> **Gambar .** Tangkapan layar aplikasi TPS: Detail transaksi dan riwayat status (UJ-09, UJ-10, UJ-11)

<table>
<colgroup>
<col style="width: 100%" />
</colgroup>
<tbody>
<tr class="odd">
<td><p><strong>[TEMPAT TANGKAPAN LAYAR]</strong></p>
<p>Tampilkan rincian item, total, dan riwayat status.</p></td>
</tr>
</tbody>
</table>

> **Gambar .** Tangkapan layar aplikasi TPS: Pembatalan transaksi dengan alasan (UJ-12, UJ-13)

<table>
<colgroup>
<col style="width: 100%" />
</colgroup>
<tbody>
<tr class="odd">
<td><p><strong>[TEMPAT TANGKAPAN LAYAR]</strong></p>
<p>Tampilkan jendela alasan dan transaksi berstatus Dibatalkan.</p></td>
</tr>
</tbody>
</table>

> **Gambar .** Tangkapan layar aplikasi TPS: Riwayat stok bahan (UJ-14)

<table>
<colgroup>
<col style="width: 100%" />
</colgroup>
<tbody>
<tr class="odd">
<td><p><strong>[TEMPAT TANGKAPAN LAYAR]</strong></p>
<p>Tampilkan mutasi penjualan dan pembatalan pada satu bahan.</p></td>
</tr>
</tbody>
</table>

> **Gambar .** Tangkapan layar aplikasi TPS: Dokumen pembelian dan penerimaan (UJ-15, UJ-16)

<table>
<colgroup>
<col style="width: 100%" />
</colgroup>
<tbody>
<tr class="odd">
<td><p><strong>[TEMPAT TANGKAPAN LAYAR]</strong></p>
<p>Tampilkan dokumen, status, dan stok setelah penerimaan.</p></td>
</tr>
</tbody>
</table>

# LAMPIRAN

## Data Master Simulasi

> Seluruh data pada bagian ini **fiktif** dan dibuat sebagai asumsi perancangan. Data ini bukan hasil observasi di kedai nyata dan tidak menggambarkan usaha mana pun.

### Pengguna

> **Tabel .** Pengguna simulasi

| **Kode** | **Nama**      | **Peran**   |
|----------|---------------|-------------|
| U1       | Manajer Kedai | manajer     |
| U2       | Kasir 1       | kasir       |
| U3       | Kasir 2       | kasir       |
| U4       | Staf Dapur 1  | staf_dapur  |
| U5       | Staf Dapur 2  | staf_dapur  |
| U6       | Staf Gudang 1 | staf_gudang |
| U7       | Admin Sistem  | admin       |

### Kategori dan Produk

> **Tabel .** Produk simulasi

| **Kode** | **Produk**         | **Kategori**   | **Harga jual** |
|----------|--------------------|----------------|----------------|
| P01      | Espresso           | Kopi           | Rp15.000       |
| P02      | Americano          | Kopi           | Rp18.000       |
| P03      | Cappuccino         | Kopi           | Rp24.000       |
| P04      | Es Kopi Susu       | Kopi           | Rp22.000       |
| P05      | Es Teh Manis       | Non-Kopi       | Rp8.000        |
| P06      | Es Cokelat         | Non-Kopi       | Rp20.000       |
| P07      | Kentang Goreng     | Makanan Ringan | Rp15.000       |
| P08      | Roti Bakar Cokelat | Makanan Ringan | Rp16.000       |
| P09      | Pisang Goreng      | Makanan Ringan | Rp12.000       |
| P10      | Nasi Goreng        | Makanan Berat  | Rp25.000       |
| P11      | Mie Goreng         | Makanan Berat  | Rp23.000       |
| P12      | Ayam Goreng Tepung | Makanan Berat  | Rp27.000       |

### Pemasok

> **Tabel .** Pemasok simulasi

| **Kode** | **Nama pemasok**             | **Barang**                         | **Kontak**     |
|----------|------------------------------|------------------------------------|----------------|
| PS1      | Toko Kopi Sumber Rasa        | kopi dan gula                      | 08xx-xxxx-0001 |
| PS2      | Susu Segar Mandiri           | susu                               | 08xx-xxxx-0002 |
| PS3      | Grosir Sembako Makmur        | bahan kering dan minyak            | 08xx-xxxx-0003 |
| PS4      | Pasar Segar Jaya             | telur, ayam, sayuran, pisang, nasi | 08xx-xxxx-0004 |
| PS5      | Distributor Frozen Sejahtera | kentang beku                       | 08xx-xxxx-0005 |

> *Nama pemasok dan nomor kontak adalah contoh rekaan; nomor kontak sengaja tidak berbentuk nomor telepon sebenarnya.*

### Bahan Baku

> **Tabel .** Bahan baku simulasi

| **Kode** | **Bahan**         | **Satuan** | **Stok awal** | **Ambang min.** | **Pemasok utama**                |
|----------|-------------------|------------|---------------|-----------------|----------------------------------|
| B01      | Biji kopi         | g          | 5.000         | 1.500           | PS1 Toko Kopi Sumber Rasa        |
| B02      | Susu cair         | ml         | 4.000         | 2.500           | PS2 Susu Segar Mandiri           |
| B03      | Gula pasir        | g          | 6.000         | 2.000           | PS1 Toko Kopi Sumber Rasa        |
| B04      | Es batu           | g          | 20.000        | 6.000           | PS3 Grosir Sembako Makmur        |
| B05      | Teh celup         | pcs        | 100           | 30              | PS3 Grosir Sembako Makmur        |
| B06      | Bubuk cokelat     | g          | 3.000         | 800             | PS3 Grosir Sembako Makmur        |
| B07      | Kentang beku      | g          | 8.000         | 2.000           | PS5 Distributor Frozen Sejahtera |
| B08      | Roti tawar        | pcs        | 40            | 12              | PS3 Grosir Sembako Makmur        |
| B09      | Pisang            | pcs        | 40            | 12              | PS4 Pasar Segar Jaya             |
| B10      | Tepung terigu     | g          | 5.000         | 1.500           | PS3 Grosir Sembako Makmur        |
| B11      | Nasi putih matang | g          | 15.000        | 4.000           | PS4 Pasar Segar Jaya             |
| B12      | Mi telur          | g          | 6.000         | 1.500           | PS3 Grosir Sembako Makmur        |
| B13      | Telur             | pcs        | 120           | 40              | PS4 Pasar Segar Jaya             |
| B14      | Ayam fillet       | g          | 8.000         | 2.500           | PS4 Pasar Segar Jaya             |
| B15      | Minyak goreng     | ml         | 10.000        | 3.000           | PS3 Grosir Sembako Makmur        |
| B16      | Kecap manis       | ml         | 3.000         | 800             | PS3 Grosir Sembako Makmur        |
| B17      | Sayuran campur    | g          | 4.000         | 1.200           | PS4 Pasar Segar Jaya             |
| B18      | Margarin          | g          | 2.000         | 500             | PS3 Grosir Sembako Makmur        |

### Resep

> Takaran adalah banyaknya bahan untuk satu porsi produk dan menjadi dasar pengurangan stok pada setiap penjualan.
>
> **Tabel .** Resep produk simulasi

| **Kode** | **Produk**         | **Bahan dan takaran per porsi**                                                                   |
|----------|--------------------|---------------------------------------------------------------------------------------------------|
| P01      | Espresso           | Biji kopi 18 g                                                                                    |
| P02      | Americano          | Biji kopi 18 g                                                                                    |
| P03      | Cappuccino         | Biji kopi 18 g; Susu cair 150 ml                                                                  |
| P04      | Es Kopi Susu       | Biji kopi 18 g; Susu cair 120 ml; Gula pasir 10 g; Es batu 100 g                                  |
| P05      | Es Teh Manis       | Teh celup 1 pcs; Gula pasir 15 g; Es batu 100 g                                                   |
| P06      | Es Cokelat         | Bubuk cokelat 25 g; Susu cair 150 ml; Es batu 100 g                                               |
| P07      | Kentang Goreng     | Kentang beku 150 g; Minyak goreng 50 ml                                                           |
| P08      | Roti Bakar Cokelat | Roti tawar 2 pcs; Bubuk cokelat 20 g; Margarin 10 g                                               |
| P09      | Pisang Goreng      | Pisang 2 pcs; Tepung terigu 40 g; Minyak goreng 60 ml                                             |
| P10      | Nasi Goreng        | Nasi putih matang 200 g; Telur 1 pcs; Minyak goreng 20 ml; Kecap manis 15 ml; Sayuran campur 30 g |
| P11      | Mie Goreng         | Mi telur 150 g; Telur 1 pcs; Minyak goreng 20 ml; Kecap manis 15 ml; Sayuran campur 30 g          |
| P12      | Ayam Goreng Tepung | Ayam fillet 120 g; Tepung terigu 30 g; Minyak goreng 60 ml                                        |

## Asumsi dan Pernyataan Data

- Kedai Rasa Kita adalah kedai fiktif. Kelompok tidak melakukan observasi, wawancara, atau meminta izin kepada usaha mana pun; seluruh data adalah asumsi perancangan.

- Nama pengguna, nama pemasok, dan nomor kontak adalah rekaan. Harga jual, takaran resep, stok awal, dan ambang stok dipilih wajar untuk keperluan simulasi dan tidak mewakili data operasional.

- Tanggal simulasi adalah Sabtu, 28 November 2026. Stok awal disusun agar skenario memperlihatkan kondisi stok menipis (susu cair) dan penolakan karena stok kurang.

- Angka pada kebutuhan nonfungsional adalah target perancangan, bukan hasil pengukuran.

- Data uji aplikasi dibangkitkan dengan skrip seeder bernilai acak tetap sehingga dapat dibuat ulang dengan hasil identik (KNF07).

- Dokumen ini disusun dari penugasan perkuliahan dan rancangan kelompok serta tidak mengutip sumber eksternal, sehingga tidak memuat daftar pustaka.
