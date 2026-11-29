<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pemasok extends Model
{
    protected $table = 'pemasok';

    protected $primaryKey = 'id_pemasok';

    public $timestamps = false;

    protected $fillable = [
        'nama_pemasok',
        'kontak',
    ];

    public function bahanBaku(): HasMany
    {
        return $this->hasMany(BahanBaku::class, 'id_pemasok_utama', 'id_pemasok');
    }

    public function dokumenPembelian(): HasMany
    {
        return $this->hasMany(DokumenPembelian::class, 'id_pemasok', 'id_pemasok');
    }

    public function getRouteKeyName(): string
    {
        return 'id_pemasok';
    }
}
