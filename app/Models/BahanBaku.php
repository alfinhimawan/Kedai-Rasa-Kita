<?php

namespace App\Models;

use App\Enums\Satuan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BahanBaku extends Model
{
    protected $table = 'bahan_baku';

    protected $primaryKey = 'id_bahan';

    public $timestamps = false;

    protected $fillable = [
        'id_pemasok_utama',
        'kode_bahan',
        'nama_bahan',
        'satuan',
        'stok_saat_ini',
        'ambang_minimum',
    ];

    protected function casts(): array
    {
        return [
            'satuan' => Satuan::class,
            'stok_saat_ini' => 'decimal:2',
            'ambang_minimum' => 'decimal:2',
        ];
    }

    public function pemasokUtama(): BelongsTo
    {
        return $this->belongsTo(Pemasok::class, 'id_pemasok_utama', 'id_pemasok');
    }

    public function resep(): HasMany
    {
        return $this->hasMany(ResepBahan::class, 'id_bahan', 'id_bahan');
    }

    public function produk(): BelongsToMany
    {
        return $this->belongsToMany(
            Produk::class,
            'resep_bahan',
            'id_bahan',
            'id_produk',
            'id_bahan',
            'id_produk'
        )->withPivot('jumlah_takaran');
    }

    public function detailPembelian(): HasMany
    {
        return $this->hasMany(DetailPembelian::class, 'id_bahan', 'id_bahan');
    }

    public function mutasiStok(): HasMany
    {
        return $this->hasMany(MutasiStok::class, 'id_bahan', 'id_bahan');
    }

    // AB-23: Status stok bahan Menipis bila stok_saat_ini < ambang_minimum
    public function apakahMenipis(): bool
    {
        return (float) $this->stok_saat_ini < (float) $this->ambang_minimum;
    }

    public function getRouteKeyName(): string
    {
        return 'id_bahan';
    }
}
