<?php

namespace App\Models;

use App\Enums\JenisLayanan;
use App\Enums\MetodeBayar;
use App\Enums\StatusTransaksi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransaksiPenjualan extends Model
{
    protected $table = 'transaksi_penjualan';

    protected $primaryKey = 'id_transaksi';

    public $timestamps = false;

    protected $fillable = [
        'nomor_transaksi',
        'waktu_transaksi',
        'id_kasir',
        'jenis_layanan',
        'metode_bayar',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_transaksi' => 'datetime',
            'status' => StatusTransaksi::class,
            'jenis_layanan' => JenisLayanan::class,
            'metode_bayar' => MetodeBayar::class,
        ];
    }

    public function kasir(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_kasir', 'id_pengguna');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DetailPenjualan::class, 'id_transaksi', 'id_transaksi');
    }

    public function logStatus(): HasMany
    {
        return $this->hasMany(LogStatusTransaksi::class, 'id_transaksi', 'id_transaksi');
    }

    public function mutasiStok(): HasMany
    {
        return $this->hasMany(MutasiStok::class, 'id_transaksi', 'id_transaksi');
    }

    public function getRouteKeyName(): string
    {
        return 'id_transaksi';
    }
}
