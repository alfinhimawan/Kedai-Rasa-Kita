<?php

namespace App\Models;

use App\Enums\Peran;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengguna extends Authenticatable
{
    protected $table = 'pengguna';

    protected $primaryKey = 'id_pengguna';

    public $timestamps = false;

    protected $rememberTokenName = null;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'peran',
        'aktif',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'aktif' => 'boolean',
            'peran' => Peran::class,
        ];
    }

    public function transaksiPenjualan(): HasMany
    {
        return $this->hasMany(TransaksiPenjualan::class, 'id_kasir', 'id_pengguna');
    }

    public function logStatusTransaksi(): HasMany
    {
        return $this->hasMany(LogStatusTransaksi::class, 'id_pengguna', 'id_pengguna');
    }

    public function mutasiStok(): HasMany
    {
        return $this->hasMany(MutasiStok::class, 'id_pengguna', 'id_pengguna');
    }

    public function dokumenPembelianDibuat(): HasMany
    {
        return $this->hasMany(DokumenPembelian::class, 'id_pembuat', 'id_pengguna');
    }

    public function dokumenPembelianDisetujui(): HasMany
    {
        return $this->hasMany(DokumenPembelian::class, 'id_penyetuju', 'id_pengguna');
    }

    public function dokumenPembelianDiterima(): HasMany
    {
        return $this->hasMany(DokumenPembelian::class, 'id_penerima', 'id_pengguna');
    }

    public function laporanHarianDibuat(): HasMany
    {
        return $this->hasMany(LaporanHarian::class, 'id_pembuat', 'id_pengguna');
    }

    public function laporanHarianDitinjau(): HasMany
    {
        return $this->hasMany(LaporanHarian::class, 'id_peninjau', 'id_pengguna');
    }

    public function getRouteKeyName(): string
    {
        return 'id_pengguna';
    }
}
