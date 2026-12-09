<?php

namespace App\Services;

use App\Enums\JenisMutasi;
use App\Enums\StatusPembelian;
use App\Models\BahanBaku;
use App\Models\DetailPembelian;
use App\Models\DokumenPembelian;
use App\Models\MutasiStok;
use App\Models\Pengguna;
use App\Support\Format;
use DomainException;
use Illuminate\Support\Facades\DB;

class PembelianService
{
    public function __construct(
        private readonly PenomoranPembelian $penomoran
    ) {}

    /**
     * Ambil riwayat harga aktual terakhir per bahan dari dokumen pembelian berstatus diterima,
     * urut tanggal_terima terbaru (satu entri terbaru per kombinasi bahan & pemasok).
     *
     * Format: [id_bahan => [['id_pemasok' => int, 'harga' => float, 'nomor' => string, 'tanggal' => string], ...]]
     *
     * @return array<int, array<int, array{id_pemasok: int, harga: float, nomor: string, tanggal: string}>>
     */
    public function hargaTerakhir(): array
    {
        $baris = DB::table('detail_pembelian as d')
            ->join('dokumen_pembelian as p', 'p.id_dokumen', '=', 'd.id_dokumen')
            ->where('p.status', StatusPembelian::Diterima->value)
            ->whereNotNull('d.harga_aktual')
            ->orderByDesc('p.tanggal_terima')
            ->orderByDesc('p.id_dokumen')
            ->orderByDesc('d.id_detail_pembelian')
            ->select([
                'd.id_bahan',
                'p.id_pemasok',
                'd.harga_aktual',
                'p.nomor_dokumen',
                'p.tanggal_terima',
            ])
            ->get();

        $peta = [];
        $sudahAda = [];

        foreach ($baris as $row) {
            $idBahan = (int) $row->id_bahan;
            $idPemasok = (int) $row->id_pemasok;
            $kunci = "{$idBahan}:{$idPemasok}";

            if (isset($sudahAda[$kunci])) {
                continue;
            }
            $sudahAda[$kunci] = true;

            $peta[$idBahan][] = [
                'id_pemasok' => $idPemasok,
                'harga' => (float) $row->harga_aktual,
                'nomor' => (string) $row->nomor_dokumen,
                'tanggal' => Format::tanggalSingkat($row->tanggal_terima),
            ];
        }

        return $peta;
    }

    /**
     * AB-35, AB-36: Ajukan dokumen pembelian baru berstatus diajukan tanpa mengubah stok.
     */
    public function ajukan(Pengguna $pembuat, array $data): DokumenPembelian
    {
        return DB::transaction(function () use ($pembuat, $data) {
            $items = $this->gabungBarisBahan($data['items'] ?? []);
            if (empty($items)) {
                throw new DomainException('Dokumen pembelian minimal berisi 1 bahan baku.');
            }

            $waktu = now();
            $nomorDokumen = $this->penomoran->berikutnya($waktu);

            $dokumen = DokumenPembelian::create([
                'nomor_dokumen' => $nomorDokumen,
                'id_pemasok' => (int) $data['id_pemasok'],
                'id_pembuat' => $pembuat->id_pengguna,
                'tanggal_ajuan' => $waktu->toDateString(),
                'status' => StatusPembelian::Diajukan,
                'id_penyetuju' => null,
                'tanggal_keputusan' => null,
                'catatan_keputusan' => null,
                'id_penerima' => null,
                'tanggal_terima' => null,
            ]);

            foreach ($items as $baris) {
                DetailPembelian::create([
                    'id_dokumen' => $dokumen->id_dokumen,
                    'id_bahan' => $baris['id_bahan'],
                    'jumlah_diajukan' => $baris['jumlah_diajukan'],
                    'perkiraan_harga' => $baris['perkiraan_harga'],
                    'jumlah_diterima' => null,
                    'harga_aktual' => null,
                ]);
            }

            return $dokumen;
        });
    }

    /**
     * AB-37: Setujui dokumen pembelian yang masih berstatus diajukan.
     */
    public function setujui(DokumenPembelian $dokumen, Pengguna $manajer, ?string $catatan = null): DokumenPembelian
    {
        return DB::transaction(function () use ($dokumen, $manajer, $catatan) {
            /** @var DokumenPembelian $dok */
            $dok = DokumenPembelian::where('id_dokumen', $dokumen->id_dokumen)
                ->lockForUpdate()
                ->firstOrFail();

            if ($dok->status !== StatusPembelian::Diajukan) {
                throw new DomainException("Dokumen sudah berstatus {$dok->status->label()} dan tidak dapat diubah.");
            }

            $catatanBersih = $catatan !== null ? trim($catatan) : null;
            if ($catatanBersih === '') {
                $catatanBersih = null;
            }

            $dok->update([
                'status' => StatusPembelian::Disetujui,
                'id_penyetuju' => $manajer->id_pengguna,
                'tanggal_keputusan' => now()->toDateString(),
                'catatan_keputusan' => $catatanBersih,
            ]);

            return $dok;
        });
    }

    /**
     * AB-37: Tolak dokumen pembelian yang masih berstatus diajukan (catatan wajib).
     */
    public function tolak(DokumenPembelian $dokumen, Pengguna $manajer, string $catatan): DokumenPembelian
    {
        return DB::transaction(function () use ($dokumen, $manajer, $catatan) {
            /** @var DokumenPembelian $dok */
            $dok = DokumenPembelian::where('id_dokumen', $dokumen->id_dokumen)
                ->lockForUpdate()
                ->firstOrFail();

            if ($dok->status !== StatusPembelian::Diajukan) {
                throw new DomainException("Dokumen sudah berstatus {$dok->status->label()} dan tidak dapat diubah.");
            }

            $catatanBersih = trim($catatan);
            if ($catatanBersih === '') {
                throw new DomainException('Catatan penolakan wajib diisi.');
            }

            $dok->update([
                'status' => StatusPembelian::Ditolak,
                'id_penyetuju' => $manajer->id_pengguna,
                'tanggal_keputusan' => now()->toDateString(),
                'catatan_keputusan' => $catatanBersih,
            ]);

            return $dok;
        });
    }

    /**
     * AB-38, AB-39, AB-40: Catat penerimaan barang untuk dokumen berstatus disetujui, tambah stok, dan tulis mutasi penerimaan.
     *
     * @param  array<int|string, array{jumlah_diterima?: mixed, harga_aktual?: mixed}>  $detailInput
     */
    public function terima(DokumenPembelian $dokumen, Pengguna $penerima, array $detailInput = []): DokumenPembelian
    {
        return DB::transaction(function () use ($dokumen, $penerima, $detailInput) {
            /** @var DokumenPembelian $dok */
            $dok = DokumenPembelian::where('id_dokumen', $dokumen->id_dokumen)
                ->lockForUpdate()
                ->firstOrFail();

            // AB-38: Terima hanya bila status disetujui
            if ($dok->status !== StatusPembelian::Disetujui) {
                throw new DomainException('Penerimaan hanya dapat dicatat untuk dokumen berstatus Disetujui.');
            }

            $daftarDetail = DetailPembelian::where('id_dokumen', $dok->id_dokumen)
                ->orderBy('id_detail_pembelian')
                ->get();

            $daftarIdBahan = $daftarDetail->pluck('id_bahan')->unique()->sort()->values()->all();

            /** @var \Illuminate\Support\Collection<int, BahanBaku> $bahanMap */
            $bahanMap = BahanBaku::whereIn('id_bahan', $daftarIdBahan)
                ->orderBy('id_bahan')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_bahan');

            $waktu = now();

            /** @var DetailPembelian $barisDetail */
            foreach ($daftarDetail as $barisDetail) {
                $inputBaris = $detailInput[$barisDetail->id_detail_pembelian]
                    ?? $detailInput[$barisDetail->id_bahan]
                    ?? [];

                $jumlahDiterima = isset($inputBaris['jumlah_diterima']) && $inputBaris['jumlah_diterima'] !== ''
                    ? (float) $inputBaris['jumlah_diterima']
                    : (float) $barisDetail->jumlah_diajukan;

                $hargaAktual = isset($inputBaris['harga_aktual']) && $inputBaris['harga_aktual'] !== ''
                    ? (float) $inputBaris['harga_aktual']
                    : (float) $barisDetail->perkiraan_harga;

                if ($jumlahDiterima <= 0) {
                    throw new DomainException('Jumlah diterima harus lebih besar dari 0.');
                }
                if ($hargaAktual < 0) {
                    throw new DomainException('Harga aktual tidak boleh negatif.');
                }

                $barisDetail->update([
                    'jumlah_diterima' => $jumlahDiterima,
                    'harga_aktual' => $hargaAktual,
                ]);

                /** @var BahanBaku $bahan */
                $bahan = $bahanMap->get($barisDetail->id_bahan);
                $saldoBaru = (float) $bahan->stok_saat_ini + $jumlahDiterima;

                $bahan->update([
                    'stok_saat_ini' => $saldoBaru,
                ]);

                MutasiStok::create([
                    'id_bahan' => $bahan->id_bahan,
                    'jenis' => JenisMutasi::Penerimaan,
                    'jumlah' => $jumlahDiterima,
                    'stok_sesudah' => $saldoBaru,
                    'id_transaksi' => null,
                    'id_dokumen' => $dok->id_dokumen,
                    'id_pengguna' => $penerima->id_pengguna,
                    'waktu' => $waktu,
                    'keterangan' => null,
                ]);
            }

            $dok->update([
                'status' => StatusPembelian::Diterima,
                'id_penerima' => $penerima->id_pengguna,
                'tanggal_terima' => $waktu->toDateString(),
            ]);

            return $dok;
        });
    }

    /**
     * @param  array<int, array{id_bahan?: mixed, jumlah_diajukan?: mixed, perkiraan_harga?: mixed}>  $items
     * @return array<int, array{id_bahan: int, jumlah_diajukan: float, perkiraan_harga: float}>
     */
    private function gabungBarisBahan(array $items): array
    {
        $gabungan = [];

        foreach ($items as $item) {
            $idBahan = (int) ($item['id_bahan'] ?? 0);
            $jumlah = (float) ($item['jumlah_diajukan'] ?? 0);
            $harga = (float) ($item['perkiraan_harga'] ?? -1);

            if ($idBahan > 0 && $jumlah > 0 && $harga >= 0) {
                if (! isset($gabungan[$idBahan])) {
                    $gabungan[$idBahan] = [
                        'id_bahan' => $idBahan,
                        'jumlah_diajukan' => $jumlah,
                        'perkiraan_harga' => $harga,
                    ];
                } else {
                    $gabungan[$idBahan]['jumlah_diajukan'] += $jumlah;
                    $gabungan[$idBahan]['perkiraan_harga'] = $harga;
                }
            }
        }

        return array_values($gabungan);
    }
}
