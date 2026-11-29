<?php

namespace App\Models;

use App\Enums\StatusTransaksi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogStatusTransaksi extends Model
{
    protected $table = 'log_status_transaksi';

    protected $primaryKey = 'id_log';

    public $timestamps = false;

    protected $fillable = [
        'id_transaksi',
        'id_pengguna',
        'status_lama',
        'status_baru',
        'keterangan',
        'waktu_perubahan',
    ];

    protected function casts(): array
    {
        return [
            'status_lama' => StatusTransaksi::class,
            'status_baru' => StatusTransaksi::class,
            'waktu_perubahan' => 'datetime',
        ];
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(TransaksiPenjualan::class, 'id_transaksi', 'id_transaksi');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function getRouteKeyName(): string
    {
        return 'id_log';
    }
}
