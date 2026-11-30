<?php

namespace Tests\Feature;

use App\Enums\JenisMutasi;
use App\Enums\StatusPembelian;
use App\Models\BahanBaku;
use App\Models\DokumenPembelian;
use App\Models\KategoriProduk;
use App\Models\MutasiStok;
use App\Models\Pemasok;
use App\Models\Pengguna;
use App\Models\Produk;
use App\Models\TransaksiPenjualan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TahapDuaTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_uj03_dan_uj17_tambah_produk_beserta_resep_dan_validasi_master(): void
    {
        $admin = Pengguna::where('email', 'admin@kedairasakita.id')->firstOrFail();
        $kasir1 = Pengguna::where('email', 'kasir1@kedairasakita.id')->firstOrFail();
        $gudang1 = Pengguna::where('email', 'gudang1@kedairasakita.id')->firstOrFail();

        $idKategoriKopi = KategoriProduk::where('nama_kategori', 'Kopi')->value('id_kategori');
        $bahan = BahanBaku::pluck('id_bahan', 'kode_bahan');

        // UJ-17: Kasir dan Staf Gudang membuka /master/produk -> 403
        $this->actingAs($kasir1)->get('/master/produk')->assertForbidden();
        $this->actingAs($gudang1)->get('/master/produk')->assertForbidden();

        // UJ-17: Produk tanpa resep disimpan -> ditolak dengan pesan
        $this->actingAs($admin)
            ->from('/master/produk')
            ->post('/master/produk', [
                'kode_produk' => 'P13',
                'nama_produk' => 'Kopi Tanpa Resep',
                'id_kategori' => $idKategoriKopi,
                'harga_jual' => 20000,
                'aktif' => 1,
                'resep' => [],
            ])
            ->assertSessionHasErrors(['resep_bersih' => 'Produk wajib memiliki minimal 1 bahan resep.']);

        // UJ-17: Harga 0 disimpan -> ditolak dengan pesan
        $this->actingAs($admin)
            ->from('/master/produk')
            ->post('/master/produk', [
                'kode_produk' => 'P13',
                'nama_produk' => 'Kopi Gratis',
                'id_kategori' => $idKategoriKopi,
                'harga_jual' => 0,
                'aktif' => 1,
                'resep' => [
                    ['id_bahan' => $bahan['B01'], 'jumlah_takaran' => 18],
                ],
            ])
            ->assertSessionHasErrors(['harga_jual' => 'Harga jual harus lebih besar dari 0.']);

        // UJ-03: Admin menambah P13 Kopi Susu Panas, kategori Kopi, Rp20.000, resep B01 18 g, B02 150 ml, B03 10 g
        $resSimpan = $this->actingAs($admin)->post('/master/produk', [
            'kode_produk' => 'P13',
            'nama_produk' => 'Kopi Susu Panas',
            'id_kategori' => $idKategoriKopi,
            'harga_jual' => 20000,
            'aktif' => 1,
            'resep' => [
                ['id_bahan' => $bahan['B01'], 'jumlah_takaran' => 18],
                ['id_bahan' => $bahan['B02'], 'jumlah_takaran' => 150],
                ['id_bahan' => $bahan['B03'], 'jumlah_takaran' => 10],
            ],
        ]);

        $p13 = Produk::where('kode_produk', 'P13')->firstOrFail();
        $resSimpan->assertRedirect(route('master.produk.index', ['produk' => $p13->id_produk]));
        $this->assertSame(3, $p13->resep()->count());

        // Pastikan P13 muncul di form penjualan kasir
        $this->actingAs($kasir1)
            ->get('/transaksi/baru')
            ->assertOk()
            ->assertSee('Kopi Susu Panas');

        // Kasir menjual 1 porsi P13 -> stok B01 -18 (5000 -> 4982), B02 -150 (4000 -> 3850), B03 -10 (6000 -> 5990)
        $this->actingAs($kasir1)->post('/transaksi', [
            'jenis_layanan' => 'makan_di_tempat',
            'metode_bayar' => 'tunai',
            'items' => [
                ['id_produk' => $p13->id_produk, 'jumlah' => 1],
            ],
        ]);

        $this->assertSame('4982.00', BahanBaku::where('kode_bahan', 'B01')->value('stok_saat_ini'));
        $this->assertSame('3850.00', BahanBaku::where('kode_bahan', 'B02')->value('stok_saat_ini'));
        $this->assertSame('5990.00', BahanBaku::where('kode_bahan', 'B03')->value('stok_saat_ini'));
    }

    public function test_uj15_dan_uj16_siklus_pembelian_penerimaan_dan_penolakan(): void
    {
        $gudang1 = Pengguna::where('email', 'gudang1@kedairasakita.id')->firstOrFail();
        $manajer = Pengguna::where('email', 'manajer@kedairasakita.id')->firstOrFail();

        $pemasok = Pemasok::pluck('id_pemasok', 'nama_pemasok');
        $bahan = BahanBaku::pluck('id_bahan', 'kode_bahan');

        // UJ-15: Atur stok B02 menjadi 400 ml
        $this->artisan('stok:atur', [
            'kode_bahan' => 'B02',
            'jumlah' => 400,
            '--keterangan' => 'Kondisi uji UJ-15',
        ])->assertExitCode(0);

        // Staf Gudang 1 mengajukan PB-20261128-01: Susu Segar Mandiri, Susu cair 12.000 ml x Rp18 = Rp216.000
        $this->actingAs($gudang1)->post('/pembelian', [
            'id_pemasok' => $pemasok['Susu Segar Mandiri'],
            'items' => [
                [
                    'id_bahan' => $bahan['B02'],
                    'jumlah_diajukan' => 12000,
                    'perkiraan_harga' => 18,
                ],
            ],
        ]);

        $pb1 = DokumenPembelian::where('nomor_dokumen', 'PB-20261128-01')->firstOrFail();
        $this->assertSame(StatusPembelian::Diajukan, $pb1->status);
        $this->assertSame('400.00', BahanBaku::where('kode_bahan', 'B02')->value('stok_saat_ini'));

        // Manajer menyetujui PB-20261128-01 dengan catatan "Disetujui untuk stok akhir pekan"
        $this->actingAs($manajer)->patch(route('pembelian.setujui', $pb1), [
            'catatan_keputusan' => 'Disetujui untuk stok akhir pekan',
        ]);

        $pb1->refresh();
        $this->assertSame(StatusPembelian::Disetujui, $pb1->status);
        $this->assertSame('Disetujui untuk stok akhir pekan', $pb1->catatan_keputusan);

        // Staf Gudang 1 mencatat penerimaan 12.000 ml @ Rp18
        $detailPb1 = $pb1->detail()->firstOrFail();
        $this->actingAs($gudang1)->patch(route('pembelian.terima', $pb1), [
            'detail' => [
                $detailPb1->id_detail_pembelian => [
                    'jumlah_diterima' => 12000,
                    'harga_aktual' => 18,
                ],
            ],
        ]);

        $pb1->refresh();
        $detailPb1->refresh();
        $this->assertSame(StatusPembelian::Diterima, $pb1->status);
        $this->assertSame('12000.00', $detailPb1->jumlah_diterima);
        $this->assertSame('18.00', $detailPb1->harga_aktual);
        $this->assertSame('12400.00', BahanBaku::where('kode_bahan', 'B02')->value('stok_saat_ini'));

        $mutasiTerima = MutasiStok::where('id_dokumen', $pb1->id_dokumen)
            ->where('jenis', JenisMutasi::Penerimaan->value)
            ->firstOrFail();
        $this->assertSame('12000.00', $mutasiTerima->jumlah);
        $this->assertSame('12400.00', $mutasiTerima->stok_sesudah);

        // UJ-16: Staf Gudang mengajukan PB-20261128-02 (Pasar Segar Jaya, Telur 60 pcs x Rp2.000 = Rp120.000)
        $this->actingAs($gudang1)->post('/pembelian', [
            'id_pemasok' => $pemasok['Pasar Segar Jaya'],
            'items' => [
                [
                    'id_bahan' => $bahan['B13'],
                    'jumlah_diajukan' => 60,
                    'perkiraan_harga' => 2000,
                ],
            ],
        ]);

        $pb2 = DokumenPembelian::where('nomor_dokumen', 'PB-20261128-02')->firstOrFail();
        $this->assertSame(StatusPembelian::Diajukan, $pb2->status);

        // Mencoba mencatat penerimaan sebelum disetujui -> ditolak dengan pesan AB-38
        $this->actingAs($gudang1)
            ->from(route('pembelian.index', ['dokumen' => $pb2->id_dokumen]))
            ->patch(route('pembelian.terima', $pb2))
            ->assertSessionHas('galat', 'Penerimaan hanya dapat dicatat untuk dokumen berstatus Disetujui.');

        $this->assertSame('120.00', BahanBaku::where('kode_bahan', 'B13')->value('stok_saat_ini'));

        // Manajer menolak tanpa catatan -> ditolak
        $this->actingAs($manajer)
            ->from(route('pembelian.index', ['dokumen' => $pb2->id_dokumen]))
            ->patch(route('pembelian.tolak', $pb2), ['catatan_keputusan' => ''])
            ->assertSessionHasErrors(['catatan_keputusan' => 'Catatan penolakan wajib diisi.']);

        // Manajer menolak dengan catatan "Stok telur masih cukup" -> Ditolak (final)
        $this->actingAs($manajer)->patch(route('pembelian.tolak', $pb2), [
            'catatan_keputusan' => 'Stok telur masih cukup',
        ]);

        $pb2->refresh();
        $this->assertSame(StatusPembelian::Ditolak, $pb2->status);
        $this->assertSame('Stok telur masih cukup', $pb2->catatan_keputusan);
    }

    public function test_uj18_dan_uj19_nota_order_slip_resep_dan_dashboard_manajemen(): void
    {
        $admin = Pengguna::where('email', 'admin@kedairasakita.id')->firstOrFail();
        $manajer = Pengguna::where('email', 'manajer@kedairasakita.id')->firstOrFail();
        $kasir1 = Pengguna::where('email', 'kasir1@kedairasakita.id')->firstOrFail();
        $kasir2 = Pengguna::where('email', 'kasir2@kedairasakita.id')->firstOrFail();
        $dapur1 = Pengguna::where('email', 'dapur1@kedairasakita.id')->firstOrFail();
        $gudang1 = Pengguna::where('email', 'gudang1@kedairasakita.id')->firstOrFail();

        $produk = Produk::pluck('id_produk', 'kode_produk');
        $bahan = BahanBaku::pluck('id_bahan', 'kode_bahan');
        $pemasok = Pemasok::pluck('id_pemasok', 'nama_pemasok');
        $idKategoriKopi = KategoriProduk::where('nama_kategori', 'Kopi')->value('id_kategori');

        // Siapkan data Tahap 1:
        // TRX-0001 (Rp83.000, Selesai)
        $this->actingAs($kasir1)->post('/transaksi', [
            'jenis_layanan' => 'makan_di_tempat',
            'metode_bayar' => 'qris',
            'items' => [
                ['id_produk' => $produk['P04'], 'jumlah' => 2],
                ['id_produk' => $produk['P03'], 'jumlah' => 1],
                ['id_produk' => $produk['P07'], 'jumlah' => 1],
            ],
        ]);
        $trx1 = TransaksiPenjualan::where('nomor_transaksi', 'TRX-20261128-0001')->firstOrFail();
        $this->actingAs($kasir1)->patch(route('transaksi.selesai', $trx1));

        // TRX-0002 (Rp33.000, Dibatalkan)
        $this->actingAs($kasir1)->post('/transaksi', [
            'jenis_layanan' => 'bawa_pulang',
            'metode_bayar' => 'qris',
            'catatan' => 'Tidak pedas',
            'items' => [
                ['id_produk' => $produk['P10'], 'jumlah' => 1],
                ['id_produk' => $produk['P05'], 'jumlah' => 1],
            ],
        ]);
        $trx2 = TransaksiPenjualan::where('nomor_transaksi', 'TRX-20261128-0002')->firstOrFail();
        $this->actingAs($kasir1)->patch(route('transaksi.batal', $trx2), [
            'alasan' => 'Pelanggan membatalkan pesanan sebelum diolah',
        ]);

        // TRX-0003 (Rp15.000, Selesai)
        $this->actingAs($kasir1)->post('/transaksi', [
            'jenis_layanan' => 'makan_di_tempat',
            'metode_bayar' => 'tunai',
            'items' => [
                ['id_produk' => $produk['P01'], 'jumlah' => 1],
            ],
        ]);
        $trx3 = TransaksiPenjualan::where('nomor_transaksi', 'TRX-20261128-0003')->firstOrFail();
        $this->actingAs($kasir1)->patch(route('transaksi.selesai', $trx3));

        // TRX-0004 (Rp18.000, Selesai oleh Staf Dapur 1)
        $this->actingAs($kasir2)->post('/transaksi', [
            'jenis_layanan' => 'bawa_pulang',
            'metode_bayar' => 'tunai',
            'items' => [
                ['id_produk' => $produk['P02'], 'jumlah' => 1],
            ],
        ]);
        $trx4 = TransaksiPenjualan::where('nomor_transaksi', 'TRX-20261128-0004')->firstOrFail();
        $this->actingAs($dapur1)->patch(route('transaksi.selesai', $trx4));

        // UJ-03: Tambah P13 Kopi Susu Panas (Rp20.000) dan jual 1 porsi sebagai TRX-0005
        $this->actingAs($admin)->post('/master/produk', [
            'kode_produk' => 'P13',
            'nama_produk' => 'Kopi Susu Panas',
            'id_kategori' => $idKategoriKopi,
            'harga_jual' => 20000,
            'aktif' => 1,
            'resep' => [
                ['id_bahan' => $bahan['B01'], 'jumlah_takaran' => 18],
                ['id_bahan' => $bahan['B02'], 'jumlah_takaran' => 150],
                ['id_bahan' => $bahan['B03'], 'jumlah_takaran' => 10],
            ],
        ]);
        $p13 = Produk::where('kode_produk', 'P13')->firstOrFail();
        $this->actingAs($kasir1)->post('/transaksi', [
            'jenis_layanan' => 'makan_di_tempat',
            'metode_bayar' => 'tunai',
            'items' => [
                ['id_produk' => $p13->id_produk, 'jumlah' => 1],
            ],
        ]);

        // UJ-15 & UJ-16: Pembelian PB-01 (Diterima Rp216.000) dan PB-02 (Ditolak Rp120.000)
        $this->actingAs($gudang1)->post('/pembelian', [
            'id_pemasok' => $pemasok['Susu Segar Mandiri'],
            'items' => [['id_bahan' => $bahan['B02'], 'jumlah_diajukan' => 12000, 'perkiraan_harga' => 18]],
        ]);
        $pb1 = DokumenPembelian::where('nomor_dokumen', 'PB-20261128-01')->firstOrFail();
        $this->actingAs($manajer)->patch(route('pembelian.setujui', $pb1), ['catatan_keputusan' => 'Disetujui untuk stok akhir pekan']);
        $this->actingAs($gudang1)->patch(route('pembelian.terima', $pb1));

        $this->actingAs($gudang1)->post('/pembelian', [
            'id_pemasok' => $pemasok['Pasar Segar Jaya'],
            'items' => [['id_bahan' => $bahan['B13'], 'jumlah_diajukan' => 60, 'perkiraan_harga' => 2000]],
        ]);
        $pb2 = DokumenPembelian::where('nomor_dokumen', 'PB-20261128-02')->firstOrFail();
        $this->actingAs($manajer)->patch(route('pembelian.tolak', $pb2), ['catatan_keputusan' => 'Stok telur masih cukup']);

        // UJ-18: Nota TRX-0001, Order Slip TRX-0001, Nota TRX-0002 (DIBATALKAN), Lihat Resep Es Kopi Susu
        $this->actingAs($kasir1)
            ->get(route('transaksi.nota', $trx1))
            ->assertOk()
            ->assertSee('TRX-20261128-0001')
            ->assertSee('Rp83.000');

        $this->actingAs($dapur1)
            ->get(route('transaksi.order-slip', $trx1))
            ->assertOk()
            ->assertSee('TRX-20261128-0001')
            ->assertSee('2× Es Kopi Susu')
            ->assertDontSee('Rp83.000');

        $this->actingAs($kasir1)
            ->get(route('transaksi.nota', $trx2))
            ->assertOk()
            ->assertSee('DIBATALKAN');

        $this->actingAs($dapur1)
            ->get(route('resep.show', $produk['P04']))
            ->assertOk()
            ->assertSee('Es Kopi Susu')
            ->assertSee('18 g')
            ->assertSee('120 ml')
            ->assertSee('10 g')
            ->assertSee('100 g');

        // UJ-19: Dashboard Manajemen periode Hari ini
        // LM1: 4 transaksi (TRX-0001, 0003, 0004, 0005), pendapatan Rp136.000 (TRX-0002 dibatalkan tidak dihitung)
        // LM5: Diajukan 0, Disetujui 0, Diterima 1, Total belanja diterima Rp216.000
        $resDashboard = $this->actingAs($manajer)->get('/dashboard?periode=hari_ini');
        $resDashboard->assertOk();
        $resDashboard->assertSee('4 transaksi');
        $resDashboard->assertSee('Rp136.000');
        $resDashboard->assertSee('Rp216.000');
    }
}
