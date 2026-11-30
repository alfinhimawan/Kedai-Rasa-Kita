<?php

namespace Tests\Feature;

use App\Enums\JenisMutasi;
use App\Enums\StatusTransaksi;
use App\Models\BahanBaku;
use App\Models\DetailPenjualan;
use App\Models\LogStatusTransaksi;
use App\Models\MutasiStok;
use App\Models\Pengguna;
use App\Models\Produk;
use App\Models\TransaksiPenjualan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TpsTahapSatuTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_uj01_dan_uj02_login_peran_dan_hak_akses(): void
    {
        // UJ-01: Login gagal (kata sandi salah) -> AB-27
        $resGagal = $this->from('/masuk')->post('/masuk', [
            'email' => 'kasir1@kedairasakita.id',
            'password' => 'salah123',
        ]);
        $resGagal->assertRedirect('/masuk');
        $resGagal->assertSessionHasErrors(['login' => 'Email atau kata sandi salah.']);

        // UJ-01: Login akun nonaktif -> AB-26
        $resNonaktif = $this->from('/masuk')->post('/masuk', [
            'email' => 'nonaktif@kedairasakita.id',
            'password' => 'rasakita123',
        ]);
        $resNonaktif->assertRedirect('/masuk');
        $resNonaktif->assertSessionHasErrors(['login' => 'Akun Anda nonaktif. Hubungi admin.']);

        // UJ-01: Login berhasil dan redirect sesuai peran -> AB-28
        $arahPeran = [
            'kasir1@kedairasakita.id' => '/transaksi/baru',
            'dapur1@kedairasakita.id' => '/dapur',
            'gudang1@kedairasakita.id' => '/stok',
            'manajer@kedairasakita.id' => '/dashboard',
            'admin@kedairasakita.id' => '/dashboard',
        ];

        foreach ($arahPeran as $email => $tujuan) {
            $res = $this->post('/masuk', [
                'email' => $email,
                'password' => 'rasakita123',
            ]);
            $res->assertRedirect($tujuan);
            $this->post('/keluar')->assertRedirect('/masuk');
        }

        // UJ-02: Hak akses lintas peran menghasilkan 403
        $kasir1 = Pengguna::where('email', 'kasir1@kedairasakita.id')->firstOrFail();
        $gudang1 = Pengguna::where('email', 'gudang1@kedairasakita.id')->firstOrFail();
        $dapur1 = Pengguna::where('email', 'dapur1@kedairasakita.id')->firstOrFail();
        $manajer = Pengguna::where('email', 'manajer@kedairasakita.id')->firstOrFail();

        $this->actingAs($kasir1)->get('/dapur')->assertForbidden();
        $this->actingAs($gudang1)->get('/transaksi')->assertForbidden();
        $this->actingAs($dapur1)->get('/stok')->assertForbidden();
        $this->actingAs($manajer)->get('/transaksi/baru')->assertForbidden();
    }

    public function test_uj04_input_penjualan_berhasil_dan_potong_stok_resep(): void
    {
        $kasir1 = Pengguna::where('email', 'kasir1@kedairasakita.id')->firstOrFail();
        $produk = Produk::pluck('id_produk', 'kode_produk');

        // UJ-04: Makan di tempat, QRIS, 2x Es Kopi Susu (P04), 1x Cappuccino (P03), 1x Kentang Goreng (P07)
        $response = $this->actingAs($kasir1)->post('/transaksi', [
            'jenis_layanan' => 'makan_di_tempat',
            'metode_bayar' => 'qris',
            'items' => [
                ['id_produk' => $produk['P04'], 'jumlah' => 2],
                ['id_produk' => $produk['P03'], 'jumlah' => 1],
                ['id_produk' => $produk['P07'], 'jumlah' => 1],
            ],
        ]);

        $trx = TransaksiPenjualan::firstOrFail();
        $response->assertRedirect(route('transaksi.show', $trx));

        $this->assertSame('TRX-20261128-0001', $trx->nomor_transaksi);
        $this->assertSame(StatusTransaksi::Diproses, $trx->status);
        $this->assertSame(3, DetailPenjualan::where('id_transaksi', $trx->id_transaksi)->count());

        $total = $trx->detail->sum(fn ($d) => $d->jumlah * (float) $d->harga_satuan);
        $this->assertEquals(83000.0, $total);

        $this->assertSame(1, LogStatusTransaksi::where('id_transaksi', $trx->id_transaksi)->count());
        $this->assertSame(6, MutasiStok::where('id_transaksi', $trx->id_transaksi)->where('jenis', JenisMutasi::Penjualan->value)->count());

        // Periksa angka stok persis sesuai tabel UJ-04
        $stokHarapan = [
            'B01' => '4946.00',
            'B02' => '3610.00',
            'B03' => '5980.00',
            'B04' => '19800.00',
            'B07' => '7850.00',
            'B15' => '9950.00',
        ];

        foreach ($stokHarapan as $kode => $saldo) {
            $this->assertSame($saldo, BahanBaku::where('kode_bahan', $kode)->value('stok_saat_ini'), "Saldo {$kode} tidak cocok.");
        }
    }

    public function test_uj06_dan_uj07_penolakan_stok_tidak_cukup_dan_validasi_isian(): void
    {
        $kasir1 = Pengguna::where('email', 'kasir1@kedairasakita.id')->firstOrFail();
        $produk = Produk::pluck('id_produk', 'kode_produk');

        // UJ-06: Atur stok B02 menjadi 200 ml lalu pesan 2x Cappuccino (butuh 300 ml)
        $this->artisan('stok:atur', [
            'kode_bahan' => 'B02',
            'jumlah' => 200,
            '--keterangan' => 'Kondisi uji UJ-06',
        ])->assertExitCode(0);

        $resStokKurang = $this->actingAs($kasir1)
            ->from('/transaksi/baru')
            ->post('/transaksi', [
                'jenis_layanan' => 'makan_di_tempat',
                'metode_bayar' => 'tunai',
                'items' => [
                    ['id_produk' => $produk['P03'], 'jumlah' => 2],
                ],
            ]);

        $resStokKurang->assertRedirect('/transaksi/baru');
        $resStokKurang->assertSessionHasErrors([
            'stok' => 'Stok Susu cair tidak cukup untuk pesanan ini: dibutuhkan 300 ml, tersedia 200 ml.',
        ]);

        $this->assertSame(0, TransaksiPenjualan::count());
        $this->assertSame('200.00', BahanBaku::where('kode_bahan', 'B02')->value('stok_saat_ini'));
        $this->assertSame(0, MutasiStok::where('jenis', JenisMutasi::Penjualan->value)->count());

        // UJ-07: Validasi isian kosong
        $this->actingAs($kasir1)
            ->from('/transaksi/baru')
            ->post('/transaksi', [
                'jenis_layanan' => 'makan_di_tempat',
                'metode_bayar' => 'tunai',
                'items' => [],
            ])
            ->assertSessionHasErrors(['items' => 'Pesanan belum berisi produk.']);

        $this->actingAs($kasir1)
            ->from('/transaksi/baru')
            ->post('/transaksi', [
                'jenis_layanan' => 'makan_di_tempat',
                'metode_bayar' => '',
                'items' => [['id_produk' => $produk['P01'], 'jumlah' => 1]],
            ])
            ->assertSessionHasErrors(['metode_bayar' => 'Pilih metode bayar.']);

        $this->actingAs($kasir1)
            ->from('/transaksi/baru')
            ->post('/transaksi', [
                'jenis_layanan' => '',
                'metode_bayar' => 'tunai',
                'items' => [['id_produk' => $produk['P01'], 'jumlah' => 1]],
            ])
            ->assertSessionHasErrors(['jenis_layanan' => 'Pilih jenis layanan.']);
    }

    public function test_uj10_uj11_uj12_dan_uj13_pembaruan_pembatalan_dan_penolakan(): void
    {
        $kasir1 = Pengguna::where('email', 'kasir1@kedairasakita.id')->firstOrFail();
        $produk = Produk::pluck('id_produk', 'kode_produk');

        // Buat TRX-20261128-0001 (UJ-04)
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

        // UJ-10: Tandai Selesai TRX-0001
        $this->actingAs($kasir1)
            ->patch(route('transaksi.selesai', $trx1))
            ->assertRedirect(route('transaksi.show', $trx1));

        $trx1->refresh();
        $this->assertSame(StatusTransaksi::Selesai, $trx1->status);
        $this->assertSame(2, LogStatusTransaksi::where('id_transaksi', $trx1->id_transaksi)->count());
        $this->assertSame('3610.00', BahanBaku::where('kode_bahan', 'B02')->value('stok_saat_ini'));

        // UJ-11: Buat TRX-20261128-0002 (Bawa pulang, Tunai, 1x Nasi Goreng P10, 1x Es Teh Manis P05, catatan "Tidak pedas")
        $this->actingAs($kasir1)->post('/transaksi', [
            'jenis_layanan' => 'bawa_pulang',
            'metode_bayar' => 'tunai',
            'catatan' => 'Tidak pedas',
            'items' => [
                ['id_produk' => $produk['P10'], 'jumlah' => 1],
                ['id_produk' => $produk['P05'], 'jumlah' => 1],
            ],
        ]);
        $trx2 = TransaksiPenjualan::where('nomor_transaksi', 'TRX-20261128-0002')->firstOrFail();

        $stokSetelahTrx2 = [
            'B03' => '5965.00',
            'B04' => '19700.00',
            'B05' => '99.00',
            'B11' => '14800.00',
            'B13' => '119.00',
            'B15' => '9930.00',
            'B16' => '2985.00',
            'B17' => '3970.00',
        ];
        foreach ($stokSetelahTrx2 as $kode => $saldo) {
            $this->assertSame($saldo, BahanBaku::where('kode_bahan', $kode)->value('stok_saat_ini'));
        }

        // UJ-11 langkah 2: Ubah metode bayar menjadi QRIS tanpa menambah log status
        $this->actingAs($kasir1)
            ->patch(route('transaksi.pembayaran', $trx2), [
                'metode_bayar' => 'qris',
                'catatan' => 'Tidak pedas',
            ])
            ->assertRedirect(route('transaksi.show', $trx2));

        $trx2->refresh();
        $this->assertSame('qris', $trx2->metode_bayar->value);
        $this->assertSame(StatusTransaksi::Diproses, $trx2->status);
        $this->assertSame(1, LogStatusTransaksi::where('id_transaksi', $trx2->id_transaksi)->count());

        // UJ-12: Batalkan TRX-0002 dengan alasan
        $alasan = 'Pelanggan membatalkan pesanan sebelum diolah';
        $this->actingAs($kasir1)
            ->patch(route('transaksi.batal', $trx2), [
                'alasan' => $alasan,
            ])
            ->assertRedirect(route('transaksi.show', $trx2));

        $trx2->refresh();
        $this->assertSame(StatusTransaksi::Dibatalkan, $trx2->status);
        $this->assertSame(2, LogStatusTransaksi::where('id_transaksi', $trx2->id_transaksi)->count());
        $this->assertSame($alasan, LogStatusTransaksi::where('id_transaksi', $trx2->id_transaksi)->orderByDesc('id_log')->value('keterangan'));
        $this->assertSame(8, MutasiStok::where('id_transaksi', $trx2->id_transaksi)->where('jenis', JenisMutasi::Pembatalan->value)->count());

        // Pastikan stok kembali persis seperti tabel UJ-12
        $stokSetelahBatal = [
            'B03' => '5980.00',
            'B04' => '19800.00',
            'B05' => '100.00',
            'B11' => '15000.00',
            'B13' => '120.00',
            'B15' => '9950.00',
            'B16' => '3000.00',
            'B17' => '4000.00',
        ];
        foreach ($stokSetelahBatal as $kode => $saldo) {
            $this->assertSame($saldo, BahanBaku::where('kode_bahan', $kode)->value('stok_saat_ini'), "Saldo {$kode} setelah batal tidak cocok.");
        }

        // UJ-13 langkah 1: Buat TRX-0003 (1x Espresso, Tunai, Makan di tempat), coba batalkan tanpa alasan
        $this->actingAs($kasir1)->post('/transaksi', [
            'jenis_layanan' => 'makan_di_tempat',
            'metode_bayar' => 'tunai',
            'items' => [
                ['id_produk' => $produk['P01'], 'jumlah' => 1],
            ],
        ]);
        $trx3 = TransaksiPenjualan::where('nomor_transaksi', 'TRX-20261128-0003')->firstOrFail();

        $this->actingAs($kasir1)
            ->from(route('transaksi.show', $trx3))
            ->patch(route('transaksi.batal', $trx3), ['alasan' => ''])
            ->assertSessionHasErrors(['alasan' => 'Alasan pembatalan wajib diisi.']);

        $trx3->refresh();
        $this->assertSame(StatusTransaksi::Diproses, $trx3->status);

        // Tandai selesai TRX-0003
        $this->actingAs($kasir1)->patch(route('transaksi.selesai', $trx3));
        $this->assertSame('4928.00', BahanBaku::where('kode_bahan', 'B01')->value('stok_saat_ini'));

        // UJ-13 langkah 2: Kirim PATCH selesai/batal ke TRX-0002 (Dibatalkan) dan batal ke TRX-0001 (Selesai)
        $this->actingAs($kasir1)
            ->from(route('transaksi.show', $trx2))
            ->patch(route('transaksi.selesai', $trx2))
            ->assertSessionHas('galat', 'Transaksi sudah Dibatalkan dan tidak dapat diubah.');

        $this->actingAs($kasir1)
            ->from(route('transaksi.show', $trx2))
            ->patch(route('transaksi.batal', $trx2), ['alasan' => 'Mencoba batalkan ulang'])
            ->assertSessionHas('galat', 'Transaksi sudah Dibatalkan dan tidak dapat diubah.');

        $this->actingAs($kasir1)
            ->from(route('transaksi.show', $trx1))
            ->patch(route('transaksi.batal', $trx1), ['alasan' => 'Mencoba batalkan transaksi selesai'])
            ->assertSessionHas('galat', 'Transaksi sudah Selesai dan tidak dapat diubah.');
    }
}
