<?php

namespace App\Services;

use App\Enums\StatusLaporan;
use App\Models\ArtikelPengetahuan;
use App\Models\BahanBaku;
use App\Models\DokumenPembelian;
use App\Models\LaporanHarian;
use App\Models\Pengguna;
use App\Models\Produk;
use App\Models\TransaksiPenjualan;
use App\Support\Format;

class NotifikasiService
{
    public function __construct(
        private readonly StokService $stok
    ) {}

    /**
     * K-26: Susun chip indikator navbar dan daftar notifikasi sesuai peran pengguna yang sedang login.
     * Prinsip: setiap peran hanya melihat notifikasi yang relevan dan dapat ia tindak lanjuti sendiri.
     * Angka merah di lonceng hanya menghitung item berjenis 'tindakan' (bukan 'info').
     *
     * @return array{
     *     chip: array<int, array{label: string, url: string, ikon: string, warna: string}>,
     *     item: array<int, array{jenis: string, judul: string, keterangan: string, url: string, aksi: string, warna: string}>,
     *     jumlah_tindakan: int
     * }
     */
    public function untuk(Pengguna $pengguna): array
    {
        return match ($pengguna->peran->value) {
            'kasir' => $this->untukKasir($pengguna),
            'staf_dapur' => $this->untukStafDapur(),
            'staf_gudang' => $this->untukStafGudang($pengguna),
            'manajer' => $this->untukManajer(),
            'admin' => $this->untukAdmin(),
            default => ['chip' => [], 'item' => [], 'jumlah_tindakan' => 0],
        };
    }

    /**
     * Susun indeks pencarian cepat global (⌘K) di navbar sesuai hak akses peran pengguna.
     *
     * @return array<int, array{kategori: string, judul: string, keterangan: string, url: string, ikon: string}>
     */
    public function indeksPencarian(Pengguna $pengguna): array
    {
        $peran = $pengguna->peran->value;
        $hasil = [];

        // 1. Transaksi Penjualan (Kasir hanya miliknya; Manajer & Admin semua; Staf Dapur antrean aktif)
        if (in_array($peran, ['kasir', 'manajer', 'admin'], true)) {
            $daftarTrx = TransaksiPenjualan::with('kasir')
                ->when($peran === 'kasir', fn ($q) => $q->where('id_kasir', $pengguna->id_pengguna))
                ->orderByDesc('id_transaksi')
                ->limit(15)
                ->get();

            foreach ($daftarTrx as $trx) {
                $hasil[] = [
                    'kategori' => 'Transaksi',
                    'judul' => $trx->nomor_transaksi,
                    'keterangan' => $trx->status->label() . ' • ' . $trx->jenis_layanan->label() . ' • ' . Format::rupiah($trx->total_harga),
                    'url' => route('transaksi.show', $trx),
                    'ikon' => 'receipt-text',
                ];
            }
        } elseif ($peran === 'staf_dapur') {
            $antrean = TransaksiPenjualan::where('status', 'diproses')
                ->orderBy('waktu_transaksi')
                ->limit(15)
                ->get();

            foreach ($antrean as $trx) {
                $hasil[] = [
                    'kategori' => 'Antrean Dapur',
                    'judul' => $trx->nomor_transaksi,
                    'keterangan' => $trx->jenis_layanan->label() . ' • Diproses',
                    'url' => route('dapur.index'),
                    'ikon' => 'utensils',
                ];
            }
        }

        // 2. Produk & Resep (sesuai hak akses halaman peran)
        if (in_array($peran, ['kasir', 'staf_dapur', 'manajer', 'admin'], true)) {
            $daftarProduk = Produk::with('kategori')
                ->where('aktif', true)
                ->orderBy('kode_produk')
                ->get();

            foreach ($daftarProduk as $p) {
                $urlProduk = match ($peran) {
                    'kasir' => route('transaksi.create'),
                    'staf_dapur' => route('resep.show', $p->id_produk),
                    default => route('master.produk.index', ['produk' => $p->id_produk]),
                };

                $hasil[] = [
                    'kategori' => $peran === 'staf_dapur' ? 'Resep Produk' : 'Produk',
                    'judul' => "[{$p->kode_produk}] {$p->nama_produk}",
                    'keterangan' => ($p->kategori?->nama_kategori ?? 'Menu') . ' • ' . Format::rupiah($p->harga_jual),
                    'url' => $urlProduk,
                    'ikon' => 'coffee',
                ];
            }
        }

        // 3. Bahan Baku & Kartu Stok
        if (in_array($peran, ['kasir', 'staf_gudang', 'manajer', 'admin'], true)) {
            $daftarBahan = BahanBaku::orderBy('kode_bahan')->get();

            foreach ($daftarBahan as $b) {
                $statusBahan = $b->apakahMenipis() ? 'Menipis' : 'Aman';
                $hasil[] = [
                    'kategori' => 'Bahan Baku & Stok',
                    'judul' => "[{$b->kode_bahan}] {$b->nama_bahan}",
                    'keterangan' => 'Stok: ' . Format::jumlah($b->stok_saat_ini, $b->satuan) . " ({$statusBahan})",
                    'url' => route('stok.show', $b) . '#kartu-stok',
                    'ikon' => 'package',
                ];
            }
        }

        // 4. Dokumen Pembelian (Staf Gudang, Manajer, Admin)
        if (in_array($peran, ['staf_gudang', 'manajer', 'admin'], true)) {
            $daftarDok = DokumenPembelian::with('pemasok')
                ->orderByDesc('id_dokumen')
                ->limit(15)
                ->get();

            foreach ($daftarDok as $dok) {
                $hasil[] = [
                    'kategori' => 'Pembelian',
                    'judul' => $dok->nomor_dokumen,
                    'keterangan' => ($dok->pemasok?->nama_pemasok ?? '-') . ' • ' . $dok->status->label(),
                    'url' => route('pembelian.index', ['dokumen' => $dok->id_dokumen]),
                    'ikon' => 'shopping-cart',
                ];
            }
        }

        // 5. Panduan & Basis Pengetahuan (semua peran)
        $daftarPanduan = ArtikelPengetahuan::orderByDesc('diperbarui_pada')->limit(20)->get();
        foreach ($daftarPanduan as $artikel) {
            $hasil[] = [
                'kategori' => 'Panduan (' . $artikel->jenis->label() . ')',
                'judul' => $artikel->judul,
                'keterangan' => 'Diperbarui ' . Format::tanggalSingkat($artikel->diperbarui_pada),
                'url' => route('panduan.show', $artikel),
                'ikon' => 'book-open',
            ];
        }

        // 6. Laporan Harian (Kasir, Manajer, Admin)
        if (in_array($peran, ['kasir', 'manajer', 'admin'], true)) {
            $hariIni = now()->toDateString();
            $daftarLaporan = LaporanHarian::with('pembuat')
                ->when($peran === 'kasir', function ($q) use ($pengguna, $hariIni) {
                    $q->where(function ($sub) use ($pengguna, $hariIni) {
                        $sub->where('id_pembuat', $pengguna->id_pengguna)
                            ->orWhereDate('tanggal', $hariIni);
                    });
                })
                ->orderByDesc('tanggal')
                ->limit(10)
                ->get();

            foreach ($daftarLaporan as $lap) {
                $hasil[] = [
                    'kategori' => 'Laporan Harian',
                    'judul' => 'Laporan ' . Format::tanggalSingkat($lap->tanggal),
                    'keterangan' => $lap->status->label() . ' • Oleh ' . ($lap->pembuat?->nama ?? '-'),
                    'url' => route('laporan-harian.show', $lap),
                    'ikon' => 'file-text',
                ];
            }
        }

        return $hasil;
    }

    /**
     * Kasir:
     * - Tindakan: transaksi miliknya yang masih Diproses (buka detail -> Tandai Selesai).
     * - Info: produk aktif berstatus Habis menurut AB-24 (supaya tidak ditawarkan ke pelanggan).
     */
    private function untukKasir(Pengguna $kasir): array
    {
        $item = [];

        $transaksiDiproses = TransaksiPenjualan::where('id_kasir', $kasir->id_pengguna)
            ->where('status', 'diproses')
            ->orderBy('waktu_transaksi')
            ->orderBy('id_transaksi')
            ->get();

        foreach ($transaksiDiproses as $trx) {
            $item[] = [
                'jenis' => 'tindakan',
                'judul' => "Pesanan {$trx->nomor_transaksi} masih Diproses",
                'keterangan' => "{$trx->jenis_layanan->label()} • " . Format::rupiah($trx->total_harga),
                'url' => route('transaksi.show', $trx),
                'aksi' => 'Selesaikan',
                'warna' => 'peringatan',
            ];
        }

        /** @var \Illuminate\Support\Collection<int, Produk> $daftarProduk */
        $daftarProduk = Produk::with('resep.bahan')
            ->where('aktif', true)
            ->orderBy('kode_produk')
            ->get();

        $produkHabis = $daftarProduk->filter(
            fn (Produk $p) => $this->stok->ketersediaanProduk($p)['status'] === 'habis'
        );

        foreach ($produkHabis as $p) {
            $item[] = [
                'jenis' => 'info',
                'judul' => "Produk Habis: [{$p->kode_produk}] {$p->nama_produk}",
                'keterangan' => 'Stok bahan resep tidak mencukupi untuk 1 porsi',
                'url' => route('transaksi.create'),
                'aksi' => 'Menu',
                'warna' => 'bahaya',
            ];
        }

        $jmlDiproses = $transaksiDiproses->count();
        $jmlHabis = $produkHabis->count();

        $chip = [
            [
                'label' => "{$jmlDiproses} Pesanan Diproses",
                'url' => route('transaksi.index', ['status' => 'diproses']),
                'ikon' => 'clock',
                'warna' => $jmlDiproses > 0 ? 'peringatan' : 'netral',
            ],
            $jmlHabis > 0
                ? [
                    'label' => "{$jmlHabis} Produk Habis",
                    'url' => route('transaksi.create'),
                    'ikon' => 'alert-triangle',
                    'warna' => 'bahaya',
                ]
                : [
                    'label' => 'Semua Menu Tersedia',
                    'url' => route('transaksi.create'),
                    'ikon' => 'check-circle-2',
                    'warna' => 'sukses',
                ],
        ];

        return [
            'chip' => $chip,
            'item' => $item,
            'jumlah_tindakan' => $jmlDiproses,
        ];
    }

    /**
     * Staf Dapur:
     * - Tindakan: antrean pesanan Diproses dari semua kasir, yang terlama di atas.
     */
    private function untukStafDapur(): array
    {
        $item = [];

        $antrean = TransaksiPenjualan::with('kasir')
            ->where('status', 'diproses')
            ->orderBy('waktu_transaksi')
            ->orderBy('id_transaksi')
            ->get();

        foreach ($antrean as $trx) {
            $item[] = [
                'jenis' => 'tindakan',
                'judul' => "Antrean {$trx->nomor_transaksi}",
                'keterangan' => "{$trx->jenis_layanan->label()} • Kasir: " . ($trx->kasir?->nama ?? '-'),
                'url' => route('dapur.index'),
                'aksi' => 'Siapkan',
                'warna' => 'peringatan',
            ];
        }

        $jmlAntrean = $antrean->count();

        $chip = [
            $jmlAntrean > 0
                ? [
                    'label' => "{$jmlAntrean} Antrean Pesanan",
                    'url' => route('dapur.index'),
                    'ikon' => 'clock',
                    'warna' => 'peringatan',
                ]
                : [
                    'label' => 'Antrean Dapur Kosong',
                    'url' => route('dapur.index'),
                    'ikon' => 'check-circle-2',
                    'warna' => 'sukses',
                ],
        ];

        return [
            'chip' => $chip,
            'item' => $item,
            'jumlah_tindakan' => $jmlAntrean,
        ];
    }

    /**
     * Staf Gudang:
     * - Tindakan: Bahan Menipis (AB-23) & Dokumen Pembelian berstatus Disetujui yang belum diterima (AB-38).
     * - Info: Dokumen pembelian miliknya yang Ditolak hari ini beserta catatannya.
     */
    private function untukStafGudang(Pengguna $gudang): array
    {
        $item = [];

        $dokumenDisetujui = DokumenPembelian::with('pemasok')
            ->where('status', 'disetujui')
            ->orderBy('id_dokumen')
            ->get();

        foreach ($dokumenDisetujui as $dok) {
            $item[] = [
                'jenis' => 'tindakan',
                'judul' => "Siap Diterima: {$dok->nomor_dokumen}",
                'keterangan' => ($dok->pemasok?->nama_pemasok ?? '-') . ' • Disetujui manajer',
                'url' => route('pembelian.index', ['dokumen' => $dok->id_dokumen]),
                'aksi' => 'Catat Terima',
                'warna' => 'primer',
            ];
        }

        $bahanMenipis = BahanBaku::whereColumn('stok_saat_ini', '<', 'ambang_minimum')
            ->orderBy('kode_bahan')
            ->get();

        foreach ($bahanMenipis as $b) {
            $item[] = [
                'jenis' => 'tindakan',
                'judul' => "Bahan Menipis: [{$b->kode_bahan}] {$b->nama_bahan}",
                'keterangan' => 'Sisa ' . Format::jumlah($b->stok_saat_ini, $b->satuan) . ' (Min. ' . Format::jumlah($b->ambang_minimum, $b->satuan) . ')',
                'url' => route('stok.show', $b),
                'aksi' => 'Kartu Stok',
                'warna' => 'bahaya',
            ];
        }

        $dokumenDitolakHariIni = DokumenPembelian::with('pemasok')
            ->where('id_pembuat', $gudang->id_pengguna)
            ->where('status', 'ditolak')
            ->whereDate('tanggal_keputusan', now()->toDateString())
            ->orderByDesc('id_dokumen')
            ->get();

        foreach ($dokumenDitolakHariIni as $dokTolak) {
            $item[] = [
                'jenis' => 'info',
                'judul' => "Pengajuan {$dokTolak->nomor_dokumen} Ditolak",
                'keterangan' => 'Catatan: "' . ($dokTolak->catatan_keputusan ?: '-') . '"',
                'url' => route('pembelian.index', ['dokumen' => $dokTolak->id_dokumen]),
                'aksi' => 'Detail',
                'warna' => 'bahaya',
            ];
        }

        $jmlDisetujui = $dokumenDisetujui->count();
        $jmlMenipis = $bahanMenipis->count();

        $chip = [
            $jmlMenipis > 0
                ? [
                    'label' => "{$jmlMenipis} Bahan Menipis",
                    'url' => route('stok.index'),
                    'ikon' => 'alert-triangle',
                    'warna' => 'bahaya',
                ]
                : [
                    'label' => 'Stok Bahan Aman',
                    'url' => route('stok.index'),
                    'ikon' => 'check-circle-2',
                    'warna' => 'sukses',
                ],
            [
                'label' => "{$jmlDisetujui} Siap Diterima",
                'url' => route('pembelian.index', ['status' => 'disetujui']),
                'ikon' => 'package',
                'warna' => $jmlDisetujui > 0 ? 'primer' : 'netral',
            ],
        ];

        return [
            'chip' => $chip,
            'item' => $item,
            'jumlah_tindakan' => $jmlDisetujui + $jmlMenipis,
        ];
    }

    /**
     * Manajer:
     * - Tindakan: Dokumen Pembelian berstatus Diajukan (Setujui atau Tolak menurut AB-37).
     * - Info: Bahan Menipis (sama dengan LM4 di dashboard).
     */
    private function untukManajer(): array
    {
        $item = [];

        $dokumenDiajukan = DokumenPembelian::with(['pemasok', 'pembuat'])
            ->where('status', 'diajukan')
            ->orderBy('id_dokumen')
            ->get();

        foreach ($dokumenDiajukan as $dok) {
            $item[] = [
                'jenis' => 'tindakan',
                'judul' => "Menunggu Keputusan: {$dok->nomor_dokumen}",
                'keterangan' => ($dok->pemasok?->nama_pemasok ?? '-') . ' • Oleh ' . ($dok->pembuat?->nama ?? 'Staf Gudang'),
                'url' => route('pembelian.index', ['dokumen' => $dok->id_dokumen]),
                'aksi' => 'Setujui/Tolak',
                'warna' => 'primer',
            ];
        }

        $laporanDikirim = LaporanHarian::with('pembuat')
            ->where('status', StatusLaporan::Dikirim->value)
            ->orderByDesc('tanggal')
            ->get();

        foreach ($laporanDikirim as $lap) {
            $item[] = [
                'jenis' => 'tindakan',
                'judul' => 'Laporan Menunggu Tinjauan: ' . Format::tanggalSingkat($lap->tanggal),
                'keterangan' => 'Dibuat oleh ' . ($lap->pembuat?->nama ?? 'Kasir'),
                'url' => route('laporan-harian.show', $lap),
                'aksi' => 'Tinjau',
                'warna' => 'primer',
            ];
        }

        $bahanMenipis = BahanBaku::whereColumn('stok_saat_ini', '<', 'ambang_minimum')
            ->orderBy('kode_bahan')
            ->get();

        foreach ($bahanMenipis as $b) {
            $item[] = [
                'jenis' => 'info',
                'judul' => "Stok Menipis: [{$b->kode_bahan}] {$b->nama_bahan}",
                'keterangan' => 'Sisa ' . Format::jumlah($b->stok_saat_ini, $b->satuan) . ' (Min. ' . Format::jumlah($b->ambang_minimum, $b->satuan) . ')',
                'url' => route('stok.show', $b),
                'aksi' => 'Kartu Stok',
                'warna' => 'bahaya',
            ];
        }

        $jmlDiajukan = $dokumenDiajukan->count();
        $jmlLaporanDikirim = $laporanDikirim->count();
        $jmlMenipis = $bahanMenipis->count();

        $chip = [
            [
                'label' => "{$jmlDiajukan} Menunggu Persetujuan",
                'url' => route('pembelian.index', ['status' => 'diajukan']),
                'ikon' => 'shopping-cart',
                'warna' => $jmlDiajukan > 0 ? 'primer' : 'netral',
            ],
            $jmlMenipis > 0
                ? [
                    'label' => "{$jmlMenipis} Bahan Menipis",
                    'url' => route('stok.index'),
                    'ikon' => 'alert-triangle',
                    'warna' => 'bahaya',
                ]
                : [
                    'label' => 'Stok Bahan Aman',
                    'url' => route('stok.index'),
                    'ikon' => 'check-circle-2',
                    'warna' => 'sukses',
                ],
        ];

        return [
            'chip' => $chip,
            'item' => $item,
            'jumlah_tindakan' => $jmlDiajukan + $jmlLaporanDikirim,
        ];
    }

    /**
     * Admin Sistem:
     * - Info saja: Bahan Menipis (karena admin tidak memiliki tindakan operasional transaksi/persetujuan).
     */
    private function untukAdmin(): array
    {
        $item = [];

        $bahanMenipis = BahanBaku::whereColumn('stok_saat_ini', '<', 'ambang_minimum')
            ->orderBy('kode_bahan')
            ->get();

        foreach ($bahanMenipis as $b) {
            $item[] = [
                'jenis' => 'info',
                'judul' => "Stok Menipis: [{$b->kode_bahan}] {$b->nama_bahan}",
                'keterangan' => 'Sisa ' . Format::jumlah($b->stok_saat_ini, $b->satuan) . ' (Min. ' . Format::jumlah($b->ambang_minimum, $b->satuan) . ')',
                'url' => route('stok.show', $b),
                'aksi' => 'Lihat',
                'warna' => 'bahaya',
            ];
        }

        $jmlMenipis = $bahanMenipis->count();

        $chip = [
            $jmlMenipis > 0
                ? [
                    'label' => "{$jmlMenipis} Bahan Menipis",
                    'url' => route('stok.index'),
                    'ikon' => 'alert-triangle',
                    'warna' => 'bahaya',
                ]
                : [
                    'label' => 'Stok Bahan Aman',
                    'url' => route('stok.index'),
                    'ikon' => 'check-circle-2',
                    'warna' => 'sukses',
                ],
        ];

        return [
            'chip' => $chip,
            'item' => $item,
            'jumlah_tindakan' => 0,
        ];
    }
}
