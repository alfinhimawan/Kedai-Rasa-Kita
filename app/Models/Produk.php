<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    protected $table = 'produk';

    protected $primaryKey = 'id_produk';

    public $timestamps = false;

    protected $fillable = [
        'id_kategori',
        'kode_produk',
        'nama_produk',
        'harga_jual',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'harga_jual' => 'decimal:2',
            'aktif' => 'boolean',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriProduk::class, 'id_kategori', 'id_kategori');
    }

    public function resep(): HasMany
    {
        return $this->hasMany(ResepBahan::class, 'id_produk', 'id_produk');
    }

    public function bahanBaku(): BelongsToMany
    {
        return $this->belongsToMany(
            BahanBaku::class,
            'resep_bahan',
            'id_produk',
            'id_bahan',
            'id_produk',
            'id_bahan'
        )->withPivot('jumlah_takaran');
    }

    public function detailPenjualan(): HasMany
    {
        return $this->hasMany(DetailPenjualan::class, 'id_produk', 'id_produk');
    }

    public function artikelPengetahuan(): HasMany
    {
        return $this->hasMany(ArtikelPengetahuan::class, 'id_produk', 'id_produk');
    }

    public function getRouteKeyName(): string
    {
        return 'id_produk';
    }
}
