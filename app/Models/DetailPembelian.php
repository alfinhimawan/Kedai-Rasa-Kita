<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPembelian extends Model
{
    protected $table = 'detail_pembelian';

    protected $primaryKey = 'id_detail_pembelian';

    public $timestamps = false;

    protected $fillable = [
        'id_dokumen',
        'id_bahan',
        'jumlah_diajukan',
        'perkiraan_harga',
        'jumlah_diterima',
        'harga_aktual',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_diajukan' => 'decimal:2',
            'perkiraan_harga' => 'decimal:2',
            'jumlah_diterima' => 'decimal:2',
            'harga_aktual' => 'decimal:2',
        ];
    }

    public function dokumen(): BelongsTo
    {
        return $this->belongsTo(DokumenPembelian::class, 'id_dokumen', 'id_dokumen');
    }

    public function bahan(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan', 'id_bahan');
    }

    public function getRouteKeyName(): string
    {
        return 'id_detail_pembelian';
    }
}
