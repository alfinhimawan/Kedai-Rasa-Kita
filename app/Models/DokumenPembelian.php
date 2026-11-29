<?php

namespace App\Models;

use App\Enums\StatusPembelian;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DokumenPembelian extends Model
{
    protected $table = 'dokumen_pembelian';

    protected $primaryKey = 'id_dokumen';

    public $timestamps = false;

    protected $fillable = [
        'nomor_dokumen',
        'id_pemasok',
        'id_pembuat',
        'tanggal_ajuan',
        'status',
        'id_penyetuju',
        'tanggal_keputusan',
        'catatan_keputusan',
        'id_penerima',
        'tanggal_terima',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_ajuan' => 'date',
            'status' => StatusPembelian::class,
            'tanggal_keputusan' => 'date',
            'tanggal_terima' => 'date',
        ];
    }

    public function pemasok(): BelongsTo
    {
        return $this->belongsTo(Pemasok::class, 'id_pemasok', 'id_pemasok');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pembuat', 'id_pengguna');
    }

    public function penyetuju(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_penyetuju', 'id_pengguna');
    }

    public function penerima(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_penerima', 'id_pengguna');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DetailPembelian::class, 'id_dokumen', 'id_dokumen');
    }

    public function mutasiStok(): HasMany
    {
        return $this->hasMany(MutasiStok::class, 'id_dokumen', 'id_dokumen');
    }

    public function getRouteKeyName(): string
    {
        return 'id_dokumen';
    }
}
