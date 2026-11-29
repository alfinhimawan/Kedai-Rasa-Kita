<?php

namespace App\Models;

use App\Enums\JenisMutasi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MutasiStok extends Model
{
    protected $table = 'mutasi_stok';

    protected $primaryKey = 'id_mutasi';

    public $timestamps = false;

    protected $fillable = [
        'id_bahan',
        'jenis',
        'jumlah',
        'stok_sesudah',
        'id_transaksi',
        'id_dokumen',
        'id_pengguna',
        'waktu',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'jenis' => JenisMutasi::class,
            'jumlah' => 'decimal:2',
            'stok_sesudah' => 'decimal:2',
            'waktu' => 'datetime',
        ];
    }

    public function bahan(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan', 'id_bahan');
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(TransaksiPenjualan::class, 'id_transaksi', 'id_transaksi');
    }

    public function dokumenPembelian(): BelongsTo
    {
        return $this->belongsTo(DokumenPembelian::class, 'id_dokumen', 'id_dokumen');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function getRouteKeyName(): string
    {
        return 'id_mutasi';
    }
}
